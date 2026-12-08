<?php
/**
 * Shared <head> block: favicon + social preview tags.
 *
 * Pages may set these before including this file:
 *   $ogTitle, $ogDescription, $ogUrl, $ogImage
 * If they are not set, sensible defaults are used.
 */
require_once __DIR__ . '/config.php';

if (!function_exists('e')) {
    function e($s)
    {
        return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    }
}

$ogTitle       = $ogTitle       ?? 'My Career Dream';
$ogDescription = $ogDescription ?? 'Discover careers, choose subject combinations and build a shareable career profile.';
$ogUrl         = $ogUrl         ?? (BASE_URL . '/' . basename($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
$ogImage       = $ogImage       ?? (BASE_URL . '/images/pexels-kisii-35994427.jpg');
?>
<link rel="icon" type="image/png" href="<?= e(BASE_URL . '/favicon.png') ?>">
<link rel="apple-touch-icon" href="<?= e(BASE_URL . '/favicon.png') ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="My Career Dream">
<meta property="og:title" content="<?= e($ogTitle) ?>">
<meta property="og:description" content="<?= e($ogDescription) ?>">
<meta property="og:url" content="<?= e($ogUrl) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($ogTitle) ?>">
<meta name="twitter:description" content="<?= e($ogDescription) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">
