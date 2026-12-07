<?php
require_once 'db.php';
require_once 'helper.php';
require_once __DIR__ . '/lib/phpqrcode/qrlib.php';

$q = $pdo->prepare('SELECT l.*, p.* FROM career_profiles p JOIN learners l USING(learner_id) WHERE p.profile_slug=? AND l.status="approved"');
$q->execute([$_GET['s'] ?? '']); $d = $q->fetch();
if (!$d) { http_response_code(404); die('Profile not found.'); }

$subsQ = $pdo->prepare('SELECT subject FROM learner_subjects WHERE learner_id=?');
$subsQ->execute([$d['learner_id']]);
$subs = $subsQ->fetchAll(PDO::FETCH_COLUMN);
$skQ = $pdo->prepare('SELECT skill FROM learner_skills WHERE learner_id=?');
$skQ->execute([$d['learner_id']]);
$skills = $skQ->fetchAll(PDO::FETCH_COLUMN);
$comboQ = $pdo->prepare('SELECT combo_code FROM learner_combinations WHERE learner_id=? ORDER BY id DESC LIMIT 1');
$comboQ->execute([$d['learner_id']]);
$comboCode = $comboQ->fetchColumn();
$schoolName = 'School not specified';
if (!empty($d['school_id'])) {
    $sq = $pdo->prepare('SELECT school_name FROM schools WHERE school_id=?');
    $sq->execute([$d['school_id']]);
    $schoolName = $sq->fetchColumn() ?: $schoolName;
} elseif (!empty($d['school_other'])) {
    $schoolName = $d['school_other'];
}

$bold = __DIR__ . '/assets/fonts/Poppins-Bold.ttf';
$reg  = __DIR__ . '/assets/fonts/Poppins-Regular.ttf';
$W = 1080; $H = 1350;
$im = imagecreatetruecolor($W, $H);
imageantialias($im, true);

$white = imagecolorallocate($im, 255, 255, 255);
$primary = imagecolorallocate($im, 30, 46, 138);
$paleBlue = imagecolorallocate($im, 239, 246, 255);
$ink   = imagecolorallocate($im, 28, 36, 48);
$grey  = imagecolorallocate($im, 100, 110, 120);
imagefill($im, 0, 0, $white);

function center_text($im, $size, $y, $col, $font, $text, $width) {
  $b = imagettfbbox($size, 0, $font, $text);
  imagettftext($im, $size, 0, intval(($width - ($b[2] - $b[0])) / 2), $y, $col, $font, $text);
}
function t_wrap($text, $size, $font, $maxw) {
  $lines = []; $cur = '';
  foreach (explode(' ', preg_replace('/\s+/', ' ', $text)) as $w) {
    $t = trim($cur . ' ' . $w);
    $b = imagettfbbox($size, 0, $font, $t);
    if (($b[2] - $b[0]) > $maxw && $cur !== '') { $lines[] = $cur; $cur = $w; } else $cur = $t;
  }
  if ($cur !== '') $lines[] = $cur;
  return $lines;
}

// Header
imagefilledrectangle($im, 0, 0, $W, 120, $primary);
center_text($im, 34, 76, $white, $bold, 'MY CAREER DREAM 2026', $W);

// Photo (only if public consent was given)
$cx = 540; $cy = 330; $r = 180;
imagefilledellipse($im, $cx, $cy, $r * 2 + 24, $r * 2 + 24, $primary);
$photoPath = ($d['public_consent'] && is_file(UPLOAD_DIR . $d['photo_file']))
  ? UPLOAD_DIR . $d['photo_file'] : __DIR__ . '/assets/img/avatar.png';
if (is_file($photoPath)) {
  $src = @imagecreatefromstring(file_get_contents($photoPath));
  if ($src) {
    $tmp = imagecreatetruecolor($r * 2, $r * 2);
    imagecopyresampled($tmp, $src, 0, 0, 0, 0, $r * 2, $r * 2, imagesx($src), imagesy($src));
    for ($x = 0; $x < $r * 2; $x++) for ($y = 0; $y < $r * 2; $y++) {
      if (($x - $r) ** 2 + ($y - $r) ** 2 <= $r * $r)
        imagesetpixel($im, $cx - $r + $x, $cy - $r + $y, imagecolorat($tmp, $x, $y));
    }
    imagedestroy($tmp); imagedestroy($src);
  }
}

// Name and grade
center_text($im, 40, 640, $ink, $bold, strtoupper($d['full_name']), $W);
center_text($im, 20, 690, $grey, $reg, $d['grade'] . ' - ' . $d['pathway'] . '  |  ' . $d['learner_code'], $W);

// Dream box (white/blue theme only)
imagefilledrectangle($im, 80, 725, 1000, 905, $paleBlue);
imagesetthickness($im, 3);
imagerectangle($im, 80, 725, 1000, 905, $primary);
imagesetthickness($im, 1);
center_text($im, 20, 772, $grey, $reg, 'DREAM CAREER', $W);
center_text($im, 52, 850, $primary, $bold, strtoupper($d['career_name']), $W);

// Reason - shrinks to fit so the whole sentence is shown, never cut mid-word
imagettftext($im, 22, 0, 90, 968, $primary, $bold, 'Why I chose this career');
$reason = '"' . piiDecrypt((string) ($d['career_reason'] ?? '')) . '"';
$budget = 126; // vertical space before the SUBJECTS line
$rSize  = 22;
$rLh    = 34;
$rLines = t_wrap($reason, $rSize, $reg, 900);
for ($s = 22; $s >= 14; $s--) {
    $lh    = (int)round($s * 1.55);
    $lines = t_wrap($reason, $s, $reg, 900);
    $rSize = $s; $rLh = $lh; $rLines = $lines;
    if (count($lines) * $lh <= $budget) break;
}
if (count($rLines) * $rLh > $budget) {
    $keep = max(1, (int)floor($budget / $rLh));
    $rLines = array_slice($rLines, 0, $keep);
    $last = rtrim($rLines[$keep - 1], '" ');
    $rLines[$keep - 1] = mb_substr($last, 0, max(0, mb_strlen($last) - 1)) . '...';
}
$y = 1015;
foreach ($rLines as $ln) { imagettftext($im, $rSize, 0, 90, $y, $ink, $reg, $ln); $y += $rLh; }

imagettftext($im, 16, 0, 90, 1150, $primary, $bold, 'SUBJECTS: ' . mb_strimwidth(implode(', ', $subs) ?: '-', 0, 105, '...'));
imagettftext($im, 16, 0, 90, 1174, $primary, $bold, 'STRENGTHS: ' . mb_strimwidth(implode(', ', $skills) ?: '-', 0, 105, '...'));

// Footer band with QR
imagefilledrectangle($im, 0, 1190, $W, $H, $primary);
$profileUrl = BASE_URL . '/profile.php?s=' . $d['profile_slug'];
$tmpFile = tempnam(sys_get_temp_dir(), 'qr');
QRcode::png($profileUrl, $tmpFile, QR_ECLEVEL_M, 6, 1);
$qr = imagecreatefrompng($tmpFile); @unlink($tmpFile);
imagefilledrectangle($im, 890, 1200, 1040, 1340, $white);
imagecopyresampled($im, $qr, 900, 1205, 0, 0, 130, 130, imagesx($qr), imagesy($qr));
imagedestroy($qr);

imagettftext($im, 20, 0, 60, 1245, $white, $bold, 'MY FUTURE - MY CHOICE - MY JOURNEY');
imagettftext($im, 22, 0, 60, 1295, $white, $bold, '0726542434');
imagettftext($im, 15, 0, 60, 1325, $white, $reg, mb_strimwidth($schoolName, 0, 38, '...') . '   |   ' . ($comboCode ?: 'No combination') . '   |   Scan to view my profile');

header('Content-Type: image/png');
if (!empty($_GET['dl'])) header('Content-Disposition: attachment; filename="career-dream-' . preg_replace('/[^a-z0-9-]/i', '', $d['profile_slug']) . '.png"');
header('Cache-Control: no-cache');
imagepng($im, null, 7);
imagedestroy($im);