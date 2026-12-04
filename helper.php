<?php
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

function makeSlug($name, $pdo){
  $base = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $name), '-'));
  do {
    $slug = $base . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
    $s = $pdo->prepare('SELECT 1 FROM career_profiles WHERE profile_slug=?');
    $s->execute([$slug]);
  } while ($s->fetch());
  return $slug;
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