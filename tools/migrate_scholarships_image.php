<?php
/**
 * Scholarship image migration for installations that already have a database.
 *
 *   php tools/migrate_scholarships_image.php
 *
 * Adds the optional image column used to show a picture on each scholarship card.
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
    $cols = $pdo->query("SHOW COLUMNS FROM scholarships")->fetchAll(PDO::FETCH_COLUMN);
    if (in_array('image', $cols, true)) {
        echo "scholarships.image column already exists.\n";
    } else {
        $pdo->exec('ALTER TABLE scholarships ADD COLUMN image VARCHAR(255) NULL AFTER url');
        echo "scholarships.image column added.\n";
    }
} catch (PDOException $e) {
    fwrite(STDERR, "Migration failed: " . $e->getMessage() . "\n");
    exit(1);
}
