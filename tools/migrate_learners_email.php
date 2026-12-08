<?php
/**
 * Learner email migration for installations that already have a database.
 *
 *   php tools/migrate_learners_email.php
 *
 * Adds the optional email column used to stop the same learner creating
 * more than one career profile.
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
    $cols = $pdo->query("SHOW COLUMNS FROM learners")->fetchAll(PDO::FETCH_COLUMN);
    if (in_array('email', $cols, true)) {
        echo "learners.email column already exists.\n";
    } else {
        $pdo->exec('ALTER TABLE learners ADD COLUMN email VARCHAR(120) NULL AFTER full_name');
        echo "learners.email column added.\n";
    }
} catch (PDOException $e) {
    fwrite(STDERR, "Migration failed: " . $e->getMessage() . "\n");
    exit(1);
}
