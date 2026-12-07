<?php
/**
 * Router for PHP's built-in web server (used by the Docker/Render image).
 * Apache uses .htaccess instead; this file only runs under `php -S`.
 */
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$uri = '/' . ltrim($uri, '/');

// Dynamic text files that normally rely on Apache rewrites.
if ($uri === '/robots.txt') {
    require __DIR__ . '/robots.php';
    return true;
}
if ($uri === '/sitemap.xml') {
    require __DIR__ . '/sitemap.php';
    return true;
}

// Never serve generated cache, backups, tools, tests, storage, docs or dot-files.
if (preg_match('#(^|/)(cache|backups|tools|tests|storage|\.git)(/|$)#i', $uri)
    || preg_match('#\.(sql|log|env|key|md)$#i', $uri)
    || $uri === '/config.local.php') {
    http_response_code(404);
    require __DIR__ . '/404.php';
    return true;
}

// Real files (CSS, images, favicon, PHP pages) are served directly.
$target = __DIR__ . $uri;
if ($uri !== '/' && is_file($target)) {
    return false;
}

// Folder requests: use the folder's index.php if present.
if (is_dir($target) && is_file(rtrim($target, '/') . '/index.php')) {
    require rtrim($target, '/') . '/index.php';
    return true;
}

// Home page.
if ($uri === '/') {
    require __DIR__ . '/index.php';
    return true;
}

// Anything else is a branded 404.
http_response_code(404);
require __DIR__ . '/404.php';
return true;
