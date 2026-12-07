<?php
/**
 * Lightweight, privacy-friendly page-view tracking.
 *
 * - Only GET requests for normal HTML pages are counted.
 * - Admin and school areas are never tracked.
 * - Bots and command-line tools are ignored.
 * - No raw IP address is stored; only a salted hash.
 *
 * Tracking failures are swallowed so they can never break a page.
 */
if (function_exists('trackVisit')) {
    return;
}

function trackVisit(): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    if (PHP_SAPI === 'cli') {
        return;
    }
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
        return;
    }

    $uri = (string)($_SERVER['REQUEST_URI'] ?? '');
    $script = basename((string)($_SERVER['SCRIPT_NAME'] ?? ''));
    if ($uri === '' || $script === '') {
        return;
    }

    $skipScripts = [
        'combo_advisor.php', 'submit.php', 'sitemap.php', 'robots.php',
        'export.php', 'career-icon.php', 'create_admin.php', '404.php',
        'share.php', 'mobile.php',
    ];
    if (in_array($script, $skipScripts, true)) {
        return;
    }

    if (preg_match('#/(admin|school)/#i', $uri)) {
        return;
    }
    if (preg_match('#\.(css|js|png|jpe?g|gif|svg|ico|xml|txt|woff2?|ttf|map)$#i', $uri)) {
        return;
    }

    $ua = strtolower((string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
    if ($ua === '' || preg_match('/bot|crawl|spider|slurp|bingpreview|facebookexternalhit|python|curl|wget|headless|monitor|uptime|pingdom/', $ua)) {
        return;
    }

    $page = substr($script, 0, 120);
    $path = substr($uri, 0, 255);

    $career = null;
    if (!empty($_GET['slug']) && is_string($_GET['slug'])) {
        $career = substr($_GET['slug'], 0, 120);
    } elseif (!empty($_GET['name']) && is_string($_GET['name'])) {
        $career = substr($_GET['name'], 0, 120);
    }

    $query = null;
    if (!empty($_GET['q']) && is_string($_GET['q'])) {
        $q = trim($_GET['q']);
        $query = $q === '' ? null : substr($q, 0, 120);
    }

    $referrer = null;
    if (!empty($_SERVER['HTTP_REFERER'])) {
        $host = parse_url((string)$_SERVER['HTTP_REFERER'], PHP_URL_HOST);
        if ($host) {
            $referrer = substr($host, 0, 255);
        }
    }

    // Static pages load this file without the full config, so fall back to the
    // same environment defaults that config.php uses.
    $dbHost = defined('DB_HOST') ? DB_HOST : (getenv('DB_HOST') ?: 'localhost');
    $dbName = defined('DB_NAME') ? DB_NAME : (getenv('DB_NAME') ?: 'mycareerdream');
    $dbUser = defined('DB_USER') ? DB_USER : (getenv('DB_USER') ?: 'root');
    $dbPass = defined('DB_PASS') ? DB_PASS : (getenv('DB_PASS') ?: '');

    $ip = (string)($_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '');
    $ip = trim(explode(',', $ip)[0]);
    $ipHash = $ip !== ''
        ? hash('sha256', $ip . '|' . $dbName . '|' . $dbHost)
        : null;

    try {
        $conn = new PDO(
            'mysql:host=' . $dbHost . ';dbname=' . $dbName . ';charset=utf8mb4',
            $dbUser,
            $dbPass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $stmt = $conn->prepare(
            'INSERT INTO page_views (page, path, career, query, referrer, ip_hash) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$page, $path, $career, $query, $referrer, $ipHash]);
    } catch (Throwable $e) {
        // Never let analytics break the page.
    }
}
