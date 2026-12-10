<?php
require_once __DIR__ . '/crypto.php';

class PhotoUploadException extends InvalidArgumentException {
}

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function csrfToken(){
  if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
  return $_SESSION['csrf'];
}
function csrfCheck($t){ return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$t); }

/**
 * Simple session-based rate limit. Returns false when the bucket is full.
 * Good enough to stop casual form spam without blocking real users.
 */
function throttle(string $bucket, int $max = 5, int $window = 600): bool {
    $now = time();
    $hits = $_SESSION['_throttle'][$bucket] ?? [];
    $hits = array_values(array_filter($hits, fn($t) => is_int($t) && $t > $now - $window));
    if (count($hits) >= $max) {
        $_SESSION['_throttle'][$bucket] = $hits;
        return false;
    }
    $hits[] = $now;
    $_SESSION['_throttle'][$bucket] = $hits;
    return true;
}

/* -------------------------------------------------------------------------
 * Passwords
 * ---------------------------------------------------------------------- */

/** Prefer Argon2id; fall back to bcrypt with a strong cost on old PHP builds. */
function passwordOptions(): array
{
    return defined('PASSWORD_ARGON2ID') ? [] : ['cost' => 12];
}

function passwordAlgorithm(): string
{
    return defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
}

function hashPassword(string $plain): string
{
    return password_hash($plain, passwordAlgorithm(), passwordOptions());
}

/**
 * Verify a password and report whether the stored hash should be upgraded
 * (for example bcrypt -> Argon2id, or a lower cost).
 */
function verifyPassword(string $plain, string $hash, ?bool &$needsRehash = null): bool
{
    $needsRehash = false;
    if ($hash === '' || !password_verify($plain, $hash)) {
        return false;
    }
    $needsRehash = password_needs_rehash($hash, passwordAlgorithm(), passwordOptions());
    return true;
}

/** A valid bcrypt hash used only to equalise login timing for unknown emails. */
const DUMMY_PASSWORD_HASH = '$2y$12$6AKGR.qqnfu/DCW8rgdJTOYTxuQY/bUf13Q1kAFPJ39JVOE1ZtT7W';

/** Human-readable password rule. Returns null when the password is acceptable. */
function passwordProblem(string $plain): ?string
{    if (strlen($plain) < 10) {
        return 'Use at least 10 characters.';
    }
    if (strlen($plain) > 200) {
        return 'Use 200 characters or fewer.';
    }
    if (!preg_match('/[A-Za-z]/', $plain) || !preg_match('/\d/', $plain)) {
        return 'Include at least one letter and one number.';
    }
    foreach (['password', '12345678', '87654321', 'qwerty', 'admin123', 'letmein', 'welcome', 'mycareerdream', 'changeme'] as $weak) {
        if (stripos($plain, $weak) !== false) {
            return 'That password is too easy to guess. Choose something less common.';
        }
    }
    return null;
}

/* -------------------------------------------------------------------------
 * Login throttling (per account and per IP, stored in MySQL)
 * ---------------------------------------------------------------------- */

function loginIpHash(): string
{
    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    return hash('sha256', $ip . '|' . (defined('DB_NAME') ? DB_NAME : 'mycareerdream'));
}

function loginIdentifier(string $email): string
{
    return hash('sha256', mb_strtolower(trim($email)));
}

/**
 * True when this account or this IP has failed too often recently.
 * Missing table or database trouble never blocks a legitimate login.
 */
function loginAttemptBlocked(PDO $pdo, string $bucket, string $email, int $maxPerAccount = 5, int $maxPerIp = 30, int $window = 900): bool
{
    try {
        $stmt = $pdo->prepare(
            'SELECT
                SUM(identifier = ?) AS account_hits,
                COUNT(*) AS ip_hits
             FROM login_attempts
             WHERE bucket = ? AND created_at > DATE_SUB(NOW(), INTERVAL ? SECOND) AND (identifier = ? OR ip_hash = ?)'
        );
        $identifier = loginIdentifier($email);
        $stmt->execute([$identifier, $bucket, $window, $identifier, loginIpHash()]);
        $row = $stmt->fetch() ?: [];
        return (int) ($row['account_hits'] ?? 0) >= $maxPerAccount
            || (int) ($row['ip_hits'] ?? 0) >= $maxPerIp;
    } catch (Throwable $e) {
        return false;
    }
}

function recordLoginFailure(PDO $pdo, string $bucket, string $email): void
{
    try {
        $pdo->prepare('INSERT INTO login_attempts (bucket, identifier, ip_hash) VALUES (?,?,?)')
            ->execute([$bucket, loginIdentifier($email), loginIpHash()]);
    } catch (Throwable $e) {
        // Never break login because the audit table is unavailable.
    }
}

function clearLoginFailures(PDO $pdo, string $bucket, string $email): void
{
    try {
        $pdo->prepare('DELETE FROM login_attempts WHERE bucket = ? AND identifier = ?')
            ->execute([$bucket, loginIdentifier($email)]);
    } catch (Throwable $e) {
        // Ignore.
    }
}

/** Create the login_attempts table on installations that predate it. */
function ensureLoginAttemptsTable(PDO $pdo): void
{
    try {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS login_attempts (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                bucket VARCHAR(32) NOT NULL,
                identifier CHAR(64) NOT NULL,
                ip_hash CHAR(64) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_login_identifier (bucket, identifier, created_at),
                INDEX idx_login_ip (bucket, ip_hash, created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
        );
    } catch (Throwable $e) {
        // Ignore; the login path handles a missing table gracefully.
    }
}

/** Create the password_resets table on installations that predate it. */
function ensurePasswordResetsTable(PDO $pdo): void
{
    try {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS password_resets (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                admin_id INT NOT NULL,
                token_hash CHAR(64) NOT NULL,
                expires_at DATETIME NOT NULL,
                used_at DATETIME NULL,
                ip_hash CHAR(64) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_pwreset_token (token_hash),
                INDEX idx_pwreset_admin (admin_id, created_at),
                CONSTRAINT fk_pwreset_user FOREIGN KEY (admin_id) REFERENCES admin_users(admin_id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
        );
    } catch (Throwable $e) {
        // Ignore; the reset pages handle a missing table gracefully.
    }
}

/** Address shown as the sender of password-reset mail (override with MAIL_FROM). */
function passwordResetMailFrom(): string
{
    $from = trim((string) (getenv('MAIL_FROM') ?: 'support@mycareerdream.co.ke'));
    $from = str_replace(["\r", "\n"], '', $from);
    return filter_var($from, FILTER_VALIDATE_EMAIL) ? $from : 'support@mycareerdream.co.ke';
}

/**
 * Email a password-reset link to an admin/school account. When outgoing mail
 * is not configured on this server (the local demo), the link is also written
 * to storage/password-reset-links.log, which the web server refuses to serve
 * (.htaccess blocks /storage and *.log), so only the server owner can read it.
 */
function sendPasswordResetEmail(array $account, string $url): bool
{
    $to = (string) ($account['email'] ?? '');
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    $name = trim((string) ($account['name'] ?? ''));
    $from = passwordResetMailFrom();
    $subject = 'Reset your My Career Dream password';
    $body = "Hello" . ($name !== '' ? " $name" : '') . ",\n\n"
        . "We received a request to reset the password for your My Career Dream account ($to).\n\n"
        . "Open this link within 60 minutes to choose a new password:\n$url\n\n"
        . "This link can be used once. If you did not ask for this, ignore this email - your password will not change.\n\n"
        . "My Career Dream\nsupport@mycareerdream.co.ke\n";
    $headers = "From: My Career Dream <$from>\r\n"
        . "Reply-To: $from\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\n"
        . "X-Mailer: My Career Dream";
    $sent = @mail($to, $subject, $body, $headers);
    if (!$sent) {
        $log = __DIR__ . '/storage/password-reset-links.log';
        @file_put_contents(
            $log,
            date('Y-m-d H:i:s') . ' | ' . $to . ' | ' . $url . "\n",
            FILE_APPEND | LOCK_EX
        );
    }
    return (bool) $sent;
}

function makeSlug($name, $pdo){
  $base = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $name), '-'));
  do {
    $slug = $base . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
    $s = $pdo->prepare('SELECT 1 FROM career_profiles WHERE profile_slug=?');
    $s->execute([$slug]);
  } while ($s->fetch());
  return $slug;
}

/**
 * True when the current visitor may open learner content such as the
 * subject combinations. Staff sessions (admin / school) always pass.
 * Other visitors need a valid public share link (?s=<profile_slug>).
 */
function hasCareerProfileAccess(PDO $pdo, string $shareSlug = ''): bool
{
    $user = $_SESSION['user'] ?? null;
    if ($user && in_array($user['role'] ?? '', ['admin', 'school'], true)) {
        return true;
    }
    $slug = trim($shareSlug);
    if ($slug === '') {
        return false;
    }
    $stmt = $pdo->prepare(
        'SELECT p.profile_slug AS profile_slug
         FROM career_profiles p
         JOIN learners l ON l.learner_id = p.learner_id
         WHERE p.profile_slug = ? AND l.status = "approved"
         LIMIT 1'
    );
    $stmt->execute([$slug]);
    return (bool) $stmt->fetch();
}

function guideLines($text): array
{
    $parts = preg_split('/\r\n|\r|\n/', (string)$text);
    return array_values(array_filter(array_map('trim', $parts), fn($v) => $v !== ''));
}

function guideChips($text): array
{
    $parts = explode(',', (string)$text);
    return array_values(array_filter(array_map('trim', $parts), fn($v) => $v !== ''));
}

/** Career-resembling picture for a career card. Falls back to a learner photo. */
function careerCardImage(string $careerName, ?string $slug = null): string
{
    if ($slug && is_file(__DIR__ . '/images/careers/' . $slug . '.jpg')) {
        return 'images/careers/' . $slug . '.jpg';
    }
    $name = mb_strtolower($careerName);
    $scenes = [
        'writer' => ['copywriter', 'writer', 'author', 'editor', 'journalist', 'reporter', 'blogger', 'poet', 'scriptwriter', 'playwright', 'content creator', 'publisher', 'librarian', 'translator', 'interpreter', 'teacher', 'lecturer', 'professor', 'trainer'],
        'computer' => ['software', 'developer', 'programmer', 'data', 'ict', 'computer', 'web', 'systems', 'network', 'cyber', 'game designer', 'database', 'analyst', 'technician'],
        'music' => ['music', 'musician', 'singer', 'composer', 'dancer', 'choreographer', 'artist', 'painter', 'designer', 'actor', 'film', 'theatre', 'creative', 'photographer', 'animator'],
        'farmer' => ['farmer', 'agricultur', 'agronomist', 'veterinary', 'horticulture', 'forestry', 'wildlife', 'environment', 'conservation', 'surveyor'],
        'pilot' => ['pilot', 'aviation', 'flight', 'aircrew', 'cabin'],
        'police' => ['police', 'security', 'firefighter', 'defence', 'military', 'prison'],
        'driver' => ['driver', 'transport', 'logistics', 'pilot', 'shipping', 'maritime'],
        'beauty' => ['beauty', 'hair', 'fashion', 'tailor', 'stylist', 'cosmetic'],
    ];
    $careerPhotos = [
        'doctor' => ['doctor', 'physician', 'surgeon', 'medical', 'clinical', 'nurse', 'pharmacist', 'dentist', 'therapist', 'nutritionist', 'dietitian'],
        'engineer' => ['engineer', 'architect', 'construction', 'civil', 'mechanical', 'electrical', 'structural', 'quantity surveyor', 'urban planner', 'site manager'],
        'teacher' => ['teacher', 'education', 'tutor', 'guidance', 'counselor', 'counsellor', 'trainer'],
        'accountant' => ['accountant', 'audit', 'bank', 'finance', 'economist', 'bookkeeper', 'tax'],
        'lawyer' => ['lawyer', 'legal', 'judge', 'advocate', 'attorney', 'paralegal'],
        'scientist' => ['scientist', 'research', 'chemistry', 'biology', 'physics', 'laboratory', 'lab', 'biochemist', 'microbiologist', 'geologist', 'meteorologist'],
        'chef' => ['chef', 'cook', 'baker', 'catering', 'hotel', 'restaurant', 'barista'],
        'athlete' => ['athlete', 'sports', 'coach', 'fitness', 'trainer', 'player', 'referee'],
        'entrepreneur' => ['entrepreneur', 'business', 'manager', 'marketing', 'sales', 'admin', 'secretary', 'office'],
        'electrician' => ['electrician', 'electricity', 'solar', 'plumber', 'mechanic', 'metal work', 'wood work', 'welding', 'carpenter'],
        'artist' => ['artist', 'painter', 'sculptor', 'illustrator', 'designer', 'graphic'],
        'journalist' => ['journalist', 'reporter', 'media', 'news', 'broadcast', 'presenter'],
        'architect' => ['architect', 'interior', 'urban', 'landscape'],
        'agricultural-officer' => ['agricultural', 'agriculture', 'farm', 'agronomist', 'extension'],
    ];
    $all = [];
    foreach ($scenes as $image => $keywords) { $all['images/career-scenes/' . $image . '.jpg'] = $keywords; }
    foreach ($careerPhotos as $image => $keywords) { $all['images/careers/' . $image . '.jpg'] = $keywords; }
    foreach ($all as $path => $keywords) {
        foreach ($keywords as $keyword) {
            if (mb_strpos($name, $keyword) !== false && is_file(__DIR__ . '/' . $path)) {
                return $path;
            }
        }
    }
    return studentImage($careerName);
}
/** Deterministic student/learner photo for career cards. */
function studentImage(string $seed): string
{
    static $photos = null;
    if ($photos === null) {
        $photos = [
            'images/pexels-nairobi-35839372.jpg',
            'images/pexels-kisii-35994427.jpg',
            'images/pexels-ladiwayne-18449719.jpg',
            'images/pexels-kishumundu-9223236.jpg',
            'images/pexels-kenya-scouts-18283970.jpg',
            'images/pexels-amos-getanda-244415932-12497062.jpg',
            'images/pexels-kakamega-soccer-12311770.jpg',
            'images/pexels-nairobi-athletics-9142229.jpg',
            'images/schools/alliance-high-school.jpg',
            'images/schools/kenya-high-school.jpg',
            'images/schools/mangu-high-school.png',
        ];
        foreach (glob(__DIR__ . '/images/students/student-*') as $file) {
            $photos[] = 'images/students/' . basename($file);
        }
    }
    return $photos[abs(crc32($seed)) % count($photos)];
}
function careerImage($slug): string
{
    $slug = (string)$slug;
    $path = 'images/careers/' . $slug . '.jpg';
    if (is_file(__DIR__ . '/' . $path)) {
        return $path;
    }
    return 'career-icon.php?slug=' . urlencode($slug);
}

function savePhoto($file){
  if (!is_array($file) || !isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
    throw new PhotoUploadException('Please upload a photo.');
  }
  if ($file['error'] !== UPLOAD_ERR_OK) {
    throw new PhotoUploadException('The photo could not be uploaded. Please try again.');
  }
  if (!is_uploaded_file($file['tmp_name'])) {
    throw new PhotoUploadException('Invalid upload.');
  }
  if ($file['size'] > MAX_PHOTO) {
    throw new PhotoUploadException('Photo must be under 5 MB.');
  }
  if ($file['size'] === 0) {
    throw new PhotoUploadException('The photo is empty. Please choose another file.');
  }

  $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
  if ($mime !== 'image/jpeg' && $mime !== 'image/png') {
    throw new PhotoUploadException('Only JPG or PNG allowed.');
  }

  // If the GD extension is unavailable, keep the original image instead of failing.
  if (!function_exists('imagecreatefromjpeg') || !function_exists('imagejpeg')) {
    $name = bin2hex(random_bytes(12)) . ($mime === 'image/png' ? '.png' : '.jpg');
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $name)) {
      throw new PhotoUploadException('Could not save photo.');
    }
    return $name;
  }

  $img = ($mime === 'image/jpeg')
    ? imagecreatefromjpeg($file['tmp_name'])
    : imagecreatefrompng($file['tmp_name']);

  if (!$img) {
    throw new PhotoUploadException('That image could not be read. Please upload a normal JPG or PNG photo.');
  }

  $w = imagesx($img); $h = imagesy($img); $side = min($w, $h);
  $out = imagecreatetruecolor(600, 600);
  imagecopyresampled($out, $img, 0, 0, intdiv($w-$side,2), intdiv($h-$side,2), 600, 600, $side, $side);
  $name = bin2hex(random_bytes(12)) . '.jpg';
  imagejpeg($out, UPLOAD_DIR . $name, 85);
  imagedestroy($img); imagedestroy($out);
  return $name;
}

function auditLog($pdo, $action, $entity = null, $entityId = null, $details = null) {
    $actor = $_SESSION['user']['name'] ?? 'Public user';
    $role = $_SESSION['user']['role'] ?? 'public';
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $stmt = $pdo->prepare('INSERT INTO audit_logs (actor, role, action, entity, entity_id, details, ip) VALUES (?,?,?,?,?,?,?)');
    $stmt->execute([$actor, $role, $action, $entity, $entityId, $details, $ip]);
}