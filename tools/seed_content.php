<?php
/**
 * Import the sample testimonials and scholarships into the database.
 *
 * Run once after installing (or after creating the tables):
 *   php tools/seed_content.php
 *
 * Safe to re-run: it only fills a table that is still empty.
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

$seeded = 0;

if ((int)$pdo->query('SELECT COUNT(*) FROM testimonials')->fetchColumn() === 0) {
    $items = require __DIR__ . '/../testimonials_data.php';
    $stmt = $pdo->prepare(
        'INSERT INTO testimonials (name, school, career, photo, photo_alt, quote, status, sort_order)
         VALUES (?, ?, ?, ?, ?, ?, \'published\', ?)'
    );
    foreach ($items as $i => $t) {
        $stmt->execute([
            $t['name'] ?? 'Learner',
            $t['school'] ?? '',
            $t['career'] ?? '',
            $t['photo'] ?? '',
            $t['photo_alt'] ?? '',
            $t['quote'] ?? '',
            ($i + 1) * 10,
        ]);
        $seeded++;
    }
    echo 'Testimonials seeded: ' . count($items) . "\n";
} else {
    echo "Testimonials table already has rows - skipped.\n";
}

if ((int)$pdo->query('SELECT COUNT(*) FROM scholarships')->fetchColumn() === 0) {
    $items = require __DIR__ . '/../scholarships_data.php';
    $stmt = $pdo->prepare(
        'INSERT INTO scholarships (name, provider, level, eligibility, deadline, url, image, status, sort_order)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, \'published\', ?)'
    );
    foreach ($items as $i => $s) {
        $stmt->execute([
            $s['name'] ?? 'Scholarship',
            $s['provider'] ?? '',
            $s['level'] ?? '',
            $s['eligibility'] ?? '',
            $s['deadline'] ?? '',
            $s['url'] ?? '',
            $s['image'] ?? '',
            ($i + 1) * 10,
        ]);
        $seeded++;
    }
    echo 'Scholarships seeded: ' . count($items) . "\n";
} else {
    echo "Scholarships table already has rows - skipped.\n";
}

echo $seeded > 0 ? "Done. $seeded rows imported.\n" : "Nothing to import.\n";
