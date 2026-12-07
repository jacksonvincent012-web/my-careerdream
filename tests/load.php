<?php
/**
 * Small HTTP load probe for the main public pages.
 *
 *   php tests/load.php [base-url] [requests] [concurrency]
 *
 * Example:
 *   php tests/load.php http://localhost/mycareerdream/ 100 10
 *
 * This is a smoke-level benchmark, not a replacement for k6, ab or a proper
 * load test on hosting that matches production. Do not point it at a live site
 * without permission.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    die('CLI only.');
}

$base = rtrim($argv[1] ?? 'http://localhost/mycareerdream/', '/') . '/';
$total = max(1, (int)($argv[2] ?? 60));
$concurrency = max(1, min(50, (int)($argv[3] ?? 6)));
$pages = ['index.php', 'careers.php', 'career.php?slug=doctor', 'combo_advisor.php'];

echo "Base: $base\nRequests per page: $total, concurrency: $concurrency\n\n";

function loadProbe(string $url, int $total, int $concurrency): array
{
    $mh = curl_multi_init();
    $handles = [];
    $done = 0;
    $failed = 0;
    $start = microtime(true);

    $add = function () use (&$handles, $mh, $url) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_USERAGENT => 'MyCareerDream load probe',
        ]);
        curl_multi_add_handle($mh, $ch);
        $handles[] = $ch;
    };

    for ($i = 0; $i < $concurrency; $i++) {
        $add();
    }
    $next = $concurrency;

    do {
        curl_multi_exec($mh, $running);
        curl_multi_select($mh, 0.2);
        while ($info = curl_multi_info_read($mh)) {
            $done++;
            $code = (int)curl_getinfo($info['handle'], CURLINFO_RESPONSE_CODE);
            if ($code < 200 || $code >= 400) {
                $failed++;
            }
            curl_multi_remove_handle($mh, $info['handle']);
            curl_close($info['handle']);
            if ($next < $total) {
                $add();
                $next++;
            }
        }
    } while ($running || $done < $total);

    $elapsed = max(0.001, microtime(true) - $start);
    curl_multi_close($mh);

    return [
        'done' => $done,
        'failed' => $failed,
        'seconds' => round($elapsed, 2),
        'rps' => round($done / $elapsed, 1),
    ];
}

foreach ($pages as $page) {
    $r = loadProbe($base . $page, $total, $concurrency);
    printf(
        "%-28s %4d requests in %5.2fs  =  %6.1f req/s  (failures: %d)\n",
        $page,
        $r['done'],
        $r['seconds'],
        $r['rps'],
        $r['failed']
    );
}
