<?php
header('Content-Type: application/xml; charset=utf-8');
require 'db.php';
require 'helper.php';
require_once 'toolkit_guide.php';

$base = rtrim(BASE_URL, '/');
$today = date('Y-m-d');

$static = [
    '' => '1.0',
    'careers.php' => '0.9',
    'subject-combinations.php' => '0.9',
    'career-toolkit.php' => '0.8',
    'quest.php' => '0.8',
    'quiz.php' => '0.7',
    'create.php' => '0.8',
    'schools.php' => '0.6',
    'scholarships.php' => '0.6',
    'help.php' => '0.7',
    'support.php' => '0.6',
    'privacy.php' => '0.3',
    'terms.php' => '0.3',
];

$urls = [];
foreach ($static as $path => $priority) {
    $urls[] = ['loc' => $base . '/' . $path, 'priority' => $priority];
}

// Careers stored in the database
$rows = $pdo->query('SELECT slug, career_name FROM careers ORDER BY career_name')->fetchAll();
foreach ($rows as $r) {
    if (!empty($r['slug'])) {
        $urls[] = ['loc' => $base . '/career.php?slug=' . urlencode($r['slug']), 'priority' => '0.7'];
    }
}

// Careers that only exist in the guidance toolkit
$toolkit = require __DIR__ . '/career_toolkit_data.php';
$sources = ['stemLinkage', 'socialLinkage', 'artsLinkage', 'compulsory', 'stemTracks', 'socialTracks', 'artsTracks'];
$seen = [];
foreach ($rows as $r) {
    $seen[mb_strtolower(trim($r['career_name']))] = true;
}
$names = [];
foreach ($sources as $key) {
    foreach (($toolkit[$key] ?? []) as $row) {
        foreach (($row['careers'] ?? []) as $careerName) {
            $name = trim($careerName);
            $k = mb_strtolower($name);
            if ($name === '' || isset($seen[$k])) {
                continue;
            }
            $seen[$k] = true;
            $names[] = $name;
        }
    }
}
sort($names, SORT_NATURAL | SORT_FLAG_CASE);
foreach ($names as $name) {
    $urls[] = ['loc' => $base . '/career.php?name=' . urlencode($name), 'priority' => '0.6'];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
    echo '    <lastmod>' . $today . "</lastmod>\n";
    echo '    <priority>' . $u['priority'] . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
