<?php
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: 'mycareerdream');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';

/* Behind a tunnel / reverse proxy (Cloudflare, ngrok, ...) Apache sees plain
   HTTP. Trust the forwarded scheme so links and form actions stay on https -
   otherwise the http->https redirect would drop POST bodies. */
if ($protocol === 'http') {
    $forwarded = strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
    if ($forwarded === 'https') {
        $protocol = 'https';
    } elseif (str_contains((string)($_SERVER['HTTP_CF_VISITOR'] ?? ''), 'https')) {
        $protocol = 'https';
    }
}

$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

/* Work out the app folder so links work from root or a sub-folder (e.g. /mycareerdream). */
$script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$segments = explode('/', trim($script, '/'));
if (count($segments) === 1 && $segments[0] === '') {
    $segments = [];
}
$cut = max(0, count($segments) - 1);
foreach (['admin', 'school'] as $folder) {
    $pos = array_search($folder, $segments, true);
    if ($pos !== false) {
        $cut = $pos;
        break;
    }
}
$basePath = '/' . implode('/', array_slice($segments, 0, $cut));
if ($basePath === '/') {
    $basePath = '';
}
define('BASE_URL', $protocol . '://' . $host . $basePath);
define('UPLOAD_DIR', __DIR__ . '/uploads/photos/');
define('UPLOAD_URL', BASE_URL . '/uploads/photos/');
define('MAX_PHOTO', 5 * 1024 * 1024);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Security headers for hosts that do not read .htaccess (e.g. the Docker image). */
if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
}

/* Privacy-friendly page-view counting (never breaks a page if it fails). */
require_once __DIR__ . '/analytics.php';
trackVisit();