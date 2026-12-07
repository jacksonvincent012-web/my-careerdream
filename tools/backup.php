<?php
/**
 * Database backup script.
 *
 * Usage (from a terminal):
 *   php tools/backup.php
 *
 * Writes a timestamped .sql file into /backups and keeps the newest 14.
 * Also deletes page-view counts older than 12 months.
 * Designed to be run by Windows Task Scheduler once a day.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    die('CLI only.');
}

require __DIR__ . '/../config.php';
require_once __DIR__ . '/../crypto.php';

// Analytics retention (see the privacy policy: page-view counts are kept 12 months).
try {
    $conn = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $conn->exec('DELETE FROM page_views WHERE created_at < DATE_SUB(NOW(), INTERVAL 12 MONTH)');
    try {
        $conn->exec('DELETE FROM login_attempts WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)');
    } catch (Throwable $ignored) {
        // Older installations may not have the table yet.
    }
} catch (Throwable $e) {
    fwrite(STDERR, "Page-view cleanup skipped: " . $e->getMessage() . "\n");
}

$backupDir = __DIR__ . '/../backups';
if (!is_dir($backupDir) && !mkdir($backupDir, 0775, true) && !is_dir($backupDir)) {
    fwrite(STDERR, "Could not create backups folder.\n");
    exit(1);
}

$candidates = [
    'C:/xampp/mysql/bin/mysqldump.exe',
    'C:/Program Files/MySQL/MySQL Server 8.0/bin/mysqldump.exe',
    'mysqldump',
];
$dump = null;
foreach ($candidates as $c) {
    if ($c === 'mysqldump' || is_file($c)) {
        $dump = $c;
        break;
    }
}
if (!$dump) {
    fwrite(STDERR, "mysqldump was not found.\n");
    exit(1);
}

$file = $backupDir . '/mycareerdream-' . date('Y-m-d-His') . '.sql';

$parts = [
    escapeshellarg($dump),
    '--single-transaction',
    '--skip-lock-tables',
    '--default-character-set=utf8mb4',
    '--host=' . escapeshellarg(DB_HOST),
    '--port=' . escapeshellarg(DB_PORT),
    '--user=' . escapeshellarg(DB_USER),
];
if (DB_PASS !== '') {
    $parts[] = escapeshellarg('--password=' . DB_PASS);
}
$parts[] = escapeshellarg(DB_NAME);

$cmd = implode(' ', $parts) . ' > ' . escapeshellarg($file) . ' 2>&1';
exec($cmd, $output, $code);

if ($code !== 0 || !is_file($file) || filesize($file) < 1024) {
    @unlink($file);
    fwrite(STDERR, "Backup failed (exit $code).\n" . implode("\n", $output) . "\n");
    exit(1);
}

// Encrypt the dump before it is stored so learner data is not readable in clear text.
$key = cryptoBackupKey();
if ($key) {
    $plain = (string) @file_get_contents($file);
    $enc = $plain !== false ? cryptoEncrypt($plain, $key) : null;
    if ($enc !== null) {
        $encFile = $file . '.enc';
        if (@file_put_contents($encFile, 'MCDB1' . $enc) !== false) {
            @chmod($encFile, 0600);
            @unlink($file);
            $file = $encFile;
            fwrite(STDOUT, "Backup encrypted (AES-256-GCM).\n");
        }
    }
}

// Keep the newest 14 backups.
$files = glob($backupDir . '/mycareerdream-*.sql*') ?: [];
usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a));
foreach (array_slice($files, 14) as $old) {
    @unlink($old);
}

echo 'Backup written: ' . basename($file) . ' (' . round(filesize($file) / 1024) . " KB)\n";

