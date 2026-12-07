<?php
/**
 * Shared security bootstrap.
 *
 * Kept separate from config.php so the public pages, admin area, school
 * portal and CLI tools all get the same session, header and host rules.
 */

/** True for localhost, loopback, private LAN addresses and *.local names. */
function securityIsLocalHost(string $host): bool
{
    $host = strtolower(trim($host));
    $host = preg_replace('/:\d+$/', '', $host);
    $host = trim($host, '[]');

    if ($host === '') {
        return false;
    }
    if (in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
        return true;
    }
    if (preg_match('/^(10\.\d{1,3}\.\d{1,3}\.\d{1,3}|192\.168\.\d{1,3}\.\d{1,3}|172\.(1[6-9]|2\d|3[01])\.\d{1,3}\.\d{1,3})$/', $host)) {
        return true;
    }
    return str_ends_with($host, '.local') || str_ends_with($host, '.localhost');
}

/** True for loopback and RFC1918 addresses. */
function securityIsPrivateIp(string $ip): bool
{
    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        return false;
    }
    if (in_array($ip, ['127.0.0.1', '::1'], true)) {
        return true;
    }
    return (bool) preg_match('/^(10\.|192\.168\.|172\.(1[6-9]|2\d|3[01])\.)/', $ip);
}

/**
 * Reject junk in the Host header before it is used in links, redirects or
 * cookies. Falls back to localhost rather than trusting the raw value.
 */
function securitySafeHost(string $host): string
{
    $host = trim($host);
    if ($host === '' || strlen($host) > 253) {
        return 'localhost';
    }
    if (!preg_match('/^[A-Za-z0-9.\-]+(:\d{1,5})?$/', $host)) {
        return 'localhost';
    }
    return $host;
}

/**
 * Hide PHP errors on public deployments, show them on a local machine.
 * Override with APP_ENV=production or APP_ENV=local.
 */
function securityInitEnvironment(): void
{
    $env = getenv('APP_ENV');
    if ($env === false || trim((string) $env) === '') {
        $env = securityIsLocalHost((string) ($_SERVER['HTTP_HOST'] ?? '')) ? 'local' : 'production';
    }
    $env = strtolower(trim((string) $env));

    if ($env === 'local' || $env === 'development' || $env === 'dev') {
        ini_set('display_errors', '1');
        ini_set('display_startup_errors', '1');
    } else {
        ini_set('display_errors', '0');
        ini_set('display_startup_errors', '0');
        ini_set('log_errors', '1');
    }
    error_reporting(E_ALL);

    if (PHP_SAPI !== 'cli' && !headers_sent()) {
        header_remove('X-Powered-By');
    }
}

/**
 * Optional HTTPS redirect. Enable with FORCE_HTTPS=1 on the real host.
 * 308 keeps the method and body for form submissions.
 */
function securityMaybeForceHttps(bool $https, string $host): void
{
    if ($https || getenv('FORCE_HTTPS') !== '1' || securityIsLocalHost($host)) {
        return;
    }
    $uri = str_replace(["\r", "\n"], '', (string) ($_SERVER['REQUEST_URI'] ?? '/'));
    if ($uri === '' || $uri[0] !== '/') {
        $uri = '/';
    }
    header('Location: https://' . $host . $uri, true, 308);
    exit;
}

/** Start a hardened session and enforce idle/absolute timeouts. */
function securityStartSession(string $basePath, bool $https): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        securityCheckSession();
        return;
    }

    $cookiePath = $basePath !== '' ? rtrim($basePath, '/') . '/' : '/';

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.cookie_secure', $https ? '1' : '0');
    ini_set('session.gc_maxlifetime', '28800');
    ini_set('session.sid_length', '48');
    ini_set('session.sid_bits_per_character', '6');

    session_name('MCDSESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $cookiePath,
        'domain' => '',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
    securityCheckSession();
}

/**
 * Log out idle sessions (2 hours) and old sessions (12 hours), and rotate the
 * session id for signed-in users so a stolen id has a short useful life.
 */
function securityCheckSession(): void
{
    $now = time();
    $idle = 2 * 60 * 60;
    $absolute = 12 * 60 * 60;

    $created = (int) ($_SESSION['_created'] ?? 0);
    $last = (int) ($_SESSION['_last'] ?? 0);
    $expired = ($created > 0 && $now - $created > $absolute)
        || ($last > 0 && $now - $last > $idle);

    if ($expired) {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $created = $now;
    }

    if ($created <= 0) {
        $created = $now;
    }
    $_SESSION['_created'] = $created;
    $_SESSION['_last'] = $now;

    if (!empty($_SESSION['user']) && session_status() === PHP_SESSION_ACTIVE) {
        $rotated = (int) ($_SESSION['_regen'] ?? 0);
        if ($rotated <= 0 || $now - $rotated > 1800) {
            session_regenerate_id(true);
            $_SESSION['_regen'] = $now;
        }
    }
}

/** Security headers for both Apache and the PHP built-in server. */
function securitySendHeaders(bool $https): void
{
    if (PHP_SAPI === 'cli' || headers_sent()) {
        return;
    }

    header_remove('X-Powered-By');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    header('Cross-Origin-Opener-Policy: same-origin');
    header('X-Permitted-Cross-Domain-Policies: none');
    header("Content-Security-Policy: default-src 'self'; base-uri 'self'; object-src 'none'; frame-ancestors 'self'; form-action 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; font-src 'self' data:; connect-src 'self'");

    if ($https) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

/** Ask browsers not to cache pages that contain personal data. */
function securityNoStore(): void
{
    if (PHP_SAPI !== 'cli' && !headers_sent()) {
        header('Cache-Control: no-store, private');
    }
}
