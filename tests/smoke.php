<?php
/**
 * Smoke test: loads the main pages and checks they respond without PHP errors.
 *
 * Run (with Apache and MySQL running):
 *   php tests/smoke.php
 *   php tests/smoke.php https://example.com/mycareerdream/
 */
$base = rtrim($argv[1] ?? 'http://localhost/mycareerdream/', '/') . '/';

$pages = [
    'index.php',
    'careers.php',
    'careers.php?page=2',
    'careers.php?q=doctor',
    'career.php?slug=accountant',
    'career.php?name=Diplomat',
    'subject-combinations.php',
    'combination.php?code=SS1006',
    'career-toolkit.php',
    'quest.php',
    'quiz.php',
    'create.php',
    'help.php',
    'support.php',
    'schools.php',
    'scholarships.php',
    'testimonials.php',
    'compare.php',
    'privacy.php',
    'terms.php',
    'robots.txt',
    'sitemap.xml',
];

$fail = 0;
$context = stream_context_create(['http' => ['ignore_errors' => true, 'timeout' => 25]]);

foreach ($pages as $page) {
    $url = $base . $page;
    $body = @file_get_contents($url, false, $context);
    $status = 0;
    if (isset($http_response_header[0]) && preg_match('#HTTP/\S+\s+(\d+)#', $http_response_header[0], $m)) {
        $status = (int)$m[1];
    }
    $problem = '';
    if ($body === false) {
        $problem = 'no response';
    } elseif ($status !== 200) {
        $problem = "HTTP $status";
    } elseif (preg_match('/Fatal error|Parse error|Uncaught (Error|Exception)/i', $body)) {
        $problem = 'PHP error in output';
    } elseif (preg_match('/<b>(Warning|Notice)<\/b>/i', $body)) {
        $problem = 'PHP warning in output';
    }

    if ($problem !== '') {
        $fail++;
        echo str_pad($page, 42) . " FAIL ($problem)\n";
    } else {
        echo str_pad($page, 42) . " ok\n";
    }
}

echo "\nPages checked: " . count($pages) . " | failures: $fail\n";
exit($fail === 0 ? 0 : 1);
