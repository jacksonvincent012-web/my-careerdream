<?php
header('Content-Type: application/xml; charset=utf-8');
require 'db.php';
require 'helper.php';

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

// Every career in the site directory (database guides + guidance toolkit).
require_once __DIR__ . '/career_directory.php';
foreach (careerDirectory($pdo) as $career) {
    $loc = !empty($career['slug'])
        ? $base . '/career.php?slug=' . urlencode($career['slug'])
        : $base . '/career.php?name=' . urlencode($career['career_name']);
    $urls[] = ['loc' => $loc, 'priority' => !empty($career['slug']) ? '0.7' : '0.6'];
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
