<?php
/**
 * Database backup script.
 *
 * Usage (from a terminal):
 *   php tools/backup.php
 *
 * Writes a timestamped .sql file into /backups and keeps the newest 14.
 * Designed to be run by Windows Task Scheduler once a day.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    die('CLI only.');
}

require __DIR__ . '/../config.php';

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

// Keep the newest 14 backups.
$files = glob($backupDir . '/mycareerdream-*.sql') ?: [];
usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a));
foreach (array_slice($files, 14) as $old) {
    @unlink($old);
}

echo 'Backup written: ' . basename($file) . ' (' . round(filesize($file) / 1024) . " KB)\n";
