<?php
/**
 * Decrypt a My Career Dream database backup.
 *
 * Usage:
 *   php tools/decrypt_backup.php backups/mycareerdream-2026-12-07-021500.sql.enc [out.sql]
 *
 * Without an output file the SQL is written to stdout (for `mysql ... < out.sql`).
 * Needs the same BACKUP_KEY / storage key that was used to encrypt the backup.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    die('CLI only.');
}

require __DIR__ . '/../config.php';
require_once __DIR__ . '/../crypto.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    die('CLI only.');
}

$in = (string) ($argv[1] ?? '');
if ($in === '') {
    fwrite(STDERR, "Usage: php tools/decrypt_backup.php <backup.sql.enc> [out.sql]\n");
    exit(1);
}

$key = cryptoBackupKey();
if ($key === null) {
    fwrite(STDERR, "Backup key is not configured. Set BACKUP_KEY or create storage/backup.key.\n");
    exit(1);
}

$payload = (string) @file_get_contents($in);
if ($payload === false || strpos($payload, 'MCDB1') !== 0) {
    fwrite(STDERR, "That file is not a My Career Dream backup.\n");
    exit(1);
}
$enc = substr($payload, 5);
$plain = cryptoDecrypt($enc, $key);
if ($plain === null) {
    fwrite(STDERR, "Backup decryption failed. Check the BACKUP_KEY / storage key.\n");
    exit(1);
}

if (isset($argv[2]) && $argv[2] !== '') {
    if (@file_put_contents((string) $argv[2], $plain) === false) {
        fwrite(STDERR, "Could not write the decrypted backup.\n");
        exit(1);
    }
    echo "Backup decrypted: " . basename((string) $argv[2]) . "\n";
} else {
    fwrite(STDOUT, $plain);
}
