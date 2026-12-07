<?php
/**
 * Rebuild the cached public career list.
 *
 * Run after deploying, or after bulk changes to the careers table or the
 * toolkit data files:
 *
 *   php tools/refresh_cache.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    die('CLI only.');
}

require __DIR__ . '/../config.php';
require_once __DIR__ . '/../career_directory.php';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    fwrite(STDERR, "Database connection failed: " . $e->getMessage() . "\n");
    exit(1);
}

$careers = careerDirectory($pdo, true);
$size = @filesize(careerCacheDir() . '/career-directory.json');

echo 'Career cache rebuilt: ' . count($careers) . " careers\n";
echo 'File: ' . careerCacheDir() . '/career-directory.json'
    . ($size ? ' (' . round($size / 1024) . " KB)\n" : "\n");
