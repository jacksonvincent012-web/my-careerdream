<?php
/**
 * Security table migrations for installations that already have a database.
 *
 *   php tools/migrate_security.php
 *
 * Adds the login throttling table (new installs get it from schema.sql already).
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    die('CLI only.');
}

require __DIR__ . '/../config.php';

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

try {
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS login_attempts (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            bucket VARCHAR(32) NOT NULL,
            identifier CHAR(64) NOT NULL,
            ip_hash CHAR(64) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_login_identifier (bucket, identifier, created_at),
            INDEX idx_login_ip (bucket, ip_hash, created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    );
} catch (PDOException $e) {
    fwrite(STDERR, "Could not create login_attempts: " . $e->getMessage() . "\n");
    exit(1);
}

echo "login_attempts table ready.\n";
