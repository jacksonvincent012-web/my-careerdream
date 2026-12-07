<?php
/**
 * Cached career directory.
 *
 * Building the 199-career list used to require loading the whole toolkit and
 * generating text for every toolkit career on every page view. The result is
 * now stored as JSON and rebuilt only when the source files or the careers
 * table change, or after 24 hours.
 */
function careerCacheDir(): string
{
    $dir = __DIR__ . '/cache';
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }
    if (is_dir($dir) && is_writable($dir)) {
        return $dir;
    }

    // Fallback for read-only deployments (e.g. a container with a locked app folder).
    $tmp = rtrim(sys_get_temp_dir(), '/\\') . '/mycareerdream-cache';
    if (!is_dir($tmp)) {
        @mkdir($tmp, 0775, true);
    }
    return $tmp;
}

function careerDirectorySignature(PDO $pdo): string
{
    $parts = [];
    foreach (['career_toolkit_data.php', 'toolkit_guide.php', 'careers.php'] as $file) {
        $path = __DIR__ . '/' . $file;
        $parts[] = is_file($path) ? (string)filemtime($path) : '0';
    }

    $row = $pdo->query('SELECT COUNT(*) c, COALESCE(MAX(career_id), 0) m FROM careers')->fetch();
    $parts[] = (int)$row['c'] . ':' . (int)$row['m'];

    return sha1(implode('|', $parts));
}

/** The full, de-duplicated career list used by careers.php and sitemap.php. */
function careerDirectory(PDO $pdo, bool $force = false): array
{
    $file = careerCacheDir() . '/career-directory.json';
    $signature = careerDirectorySignature($pdo);

    if (!$force && is_file($file)) {
        $raw = @file_get_contents($file);
        $data = $raw !== false ? json_decode($raw, true) : null;
        if (is_array($data)
            && ($data['signature'] ?? '') === $signature
            && isset($data['created'], $data['careers'])
            && (int)$data['created'] > time() - 86400
            && is_array($data['careers'])) {
            return $data['careers'];
        }
    }

    $careers = careerDirectoryBuild($pdo);

    @file_put_contents(
        $file,
        json_encode(
            ['signature' => $signature, 'created' => time(), 'careers' => $careers],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        ),
        LOCK_EX
    );

    return $careers;
}

function careerDirectoryBuild(PDO $pdo): array
{
    $combined = [];
    $seen = [];

    foreach ($pdo->query('SELECT career_id, career_name, slug, pathway, summary, salary_range, demand FROM careers') as $career) {
        $combined[] = [
            'type' => 'guide',
            'career_id' => $career['career_id'],
            'career_name' => $career['career_name'],
            'slug' => $career['slug'],
            'pathway' => $career['pathway'] ?: 'General',
            'summary' => $career['summary'],
            'salary_range' => $career['salary_range'],
            'demand' => $career['demand'],
        ];
        $seen[mb_strtolower(trim($career['career_name']))] = true;
    }

    $toolkit = require __DIR__ . '/career_toolkit_data.php';
    require_once __DIR__ . '/toolkit_guide.php';

    $sources = [
        'stemLinkage' => 'STEM',
        'socialLinkage' => 'Social Sciences',
        'artsLinkage' => 'Arts & Sports Science',
        'compulsory' => 'Compulsory subjects',
        'stemTracks' => 'STEM',
        'socialTracks' => 'Social Sciences',
        'artsTracks' => 'Arts & Sports Science',
    ];
    $directory = [];
    foreach ($sources as $key => $source) {
        foreach ($toolkit[$key] as $row) {
            foreach ($row['careers'] as $careerName) {
                $name = trim((string)$careerName);
                if ($name !== '') {
                    $directory[$name][] = $source;
                }
            }
        }
    }
    ksort($directory, SORT_NATURAL | SORT_FLAG_CASE);

    foreach ($directory as $name => $pathways) {
        $key = mb_strtolower(trim($name));
        if (isset($seen[$key])) {
            continue;
        }
        $generated = toolkitGuide($name);
        $description = (string)($generated['description'] ?? '');
        $summary = $generated['summary'] ?? ('Explore the ' . $name . ' career: subjects, training and job outlook in Kenya.');
        $combined[] = [
            'type' => 'guide',
            'career_id' => null,
            'career_name' => $name,
            'slug' => null,
            'pathway' => $pathways[0] ?? 'Toolkit',
            'summary' => mb_substr($description !== '' ? $description : $summary, 0, 150)
                . (mb_strlen($description) > 150 ? '...' : ''),
            'salary_range' => $generated['salary_range'] ?? null,
            'demand' => $generated['demand'] ?? null,
        ];
        $seen[$key] = true;
    }

    usort($combined, fn($a, $b) => strcasecmp($a['career_name'], $b['career_name']));
    return $combined;
}
