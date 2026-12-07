<?php
/**
 * Add the query indexes used by the admin and school lists.
 *
 * Safe to run more than once: existing indexes are detected and skipped.
 *
 *   php tools/migrate_indexes.php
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

$wanted = [
    'learners' => [
        'idx_learners_status_created' => '(status, created_at)',
        'idx_learners_county' => '(county)',
        'idx_learners_grade' => '(grade)',
    ],
    'career_profiles' => [
        'idx_profiles_pathway' => '(pathway)',
        'idx_profiles_created' => '(created_at)',
        'idx_profiles_career' => '(career_name)',
        'idx_profiles_guidance' => '(wants_guidance)',
    ],
    'learner_combinations' => [
        'idx_combos_learner_id' => '(learner_id, id)',
    ],
    'audit_logs' => [
        'idx_audit_created' => '(created_at)',
        'idx_audit_action' => '(action)',
    ],
    'school_requests' => [
        'idx_requests_status_created' => '(status, created_at)',
    ],
    'schools' => [
        'idx_schools_name' => '(school_name)',
    ],
];

$added = 0;
$skipped = 0;

foreach ($wanted as $table => $indexes) {
    $check = $pdo->prepare(
        'SELECT COUNT(*) FROM information_schema.statistics
         WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ?'
    );

    foreach ($indexes as $name => $columns) {
        $check->execute([$table, $name]);
        if ((int)$check->fetchColumn() > 0) {
            echo "skip   $table.$name (already exists)\n";
            $skipped++;
            continue;
        }
        $pdo->exec("ALTER TABLE `$table` ADD INDEX `$name` $columns");
        echo "added  $table.$name\n";
        $added++;
    }
}

echo "\nDone. $added added, $skipped already present.\n";
