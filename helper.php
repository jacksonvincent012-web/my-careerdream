<?php
class PhotoUploadException extends InvalidArgumentException {
}

function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function csrfToken(){
  if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
  return $_SESSION['csrf'];
}
function csrfCheck($t){ return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$t); }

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
  if ($file['error'] !== UPLOAD_ERR_OK) {
    throw new PhotoUploadException('Please upload a photo.');
  }
  if ($file['size'] > MAX_PHOTO) {
    throw new PhotoUploadException('Photo must be under 5 MB.');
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