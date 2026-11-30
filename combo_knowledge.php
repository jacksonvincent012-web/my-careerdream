<?php
/**
 * Rich knowledge base for a single subject combination.
 * Combines: combination data, toolkit subject/track content, pathway guidance,
 * and the full career guides stored in the database.
 */
require_once __DIR__ . '/db.php';

function comboKnowledge(string $code): ?array
{
    global $pdo;
    $code = strtoupper(trim($code));
    if ($code === '') {
        return null;
    }

    $sets = [
        'STEM' => require __DIR__ . '/stem_combinations_data.php',
        'Social Sciences' => require __DIR__ . '/social_sciences_combinations_data.php',
        'Arts & Sports Science' => require __DIR__ . '/subject_combinations_data.php',
    ];

    $combo = null;
    foreach ($sets as $pathway => $set) {
        foreach ($set['combinations'] as $row) {
            if ($row['code'] === $code) {
                $combo = $row + ['pathway' => $pathway];
                break 2;
            }
        }
    }
    if (!$combo) {
        return null;
    }

    $aliases = [
        'wood work' => 'woodwork',
        'metal work' => 'metalwork',
        'marine and fisheries' => 'marine and fisheries technology',
        'building and construction' => 'building construction',
        'mandarine chinese' => 'mandarin chinese',
        'sign language skills' => 'sign language sl',
        'indigenous language' => 'indigenous languages',
        'sports' => 'sports science',
        'languages and literature' => 'language and literature',
    ];

    $norm = function (string $value) use ($aliases): string {
        $value = mb_strtolower($value);
        $value = str_replace('&', ' and ', $value);
        $value = preg_replace('/[^a-z0-9]+/', ' ', $value);
        $key = trim((string)$value);
        return $aliases[$key] ?? $key;
    };

    $toolkit = require __DIR__ . '/career_toolkit_data.php';
    $subjectCareers = [];
    $subjectContent = [];
    $trackCareers = [];
    $trackStudy = [];

    $addCareers = function (string $subjects, array $careers) use (&$subjectCareers, $norm): void {
        foreach (preg_split('/,|;/', $subjects) as $subject) {
            $key = $norm(trim($subject));
            if ($key === '') {
                continue;
            }
            foreach ($careers as $career) {
                $subjectCareers[$key][$career] = true;
            }
        }
    };

    foreach (['stemLinkage', 'socialLinkage', 'artsLinkage'] as $group) {
        foreach ($toolkit[$group] as $row) {
            $addCareers($row['subject'], $row['careers']);
            $subjectContent[$norm($row['subject'])] = $row['content'] ?? '';
        }
    }
    foreach ($toolkit['compulsory'] as $row) {
        $addCareers($row['subject'], $row['careers']);
        $subjectContent[$norm($row['subject'])] = $row['content'] ?? '';
    }
    foreach (['stemTracks', 'socialTracks', 'artsTracks'] as $group) {
        foreach ($toolkit[$group] as $row) {
            $addCareers($row['subjects'], $row['careers']);
            $trackCareers[$norm($row['track'])] = $row['careers'];
            $trackStudy[$norm($row['track'])] = $row['study'] ?? '';
        }
    }

    /* Full career guides from the database */
    $careerInfo = [];
    $guideMap = [];
    try {
        $stmt = $pdo->query('SELECT * FROM careers');
        foreach ($stmt as $row) {
            $key = mb_strtolower(trim($row['career_name']));
            $guideMap[$key] = $row['slug'];
            $careerInfo[$key] = [
                'name' => $row['career_name'],
                'slug' => $row['slug'],
                'pathway' => $row['pathway'],
                'summary' => $row['summary'] ?? '',
                'description' => $row['description'] ?? '',
                'required_subjects' => $row['required_subjects'] ?? '',
                'duties' => array_values(array_filter(array_map('trim', explode("\n", (string)($row['duties'] ?? ''))))),
                'skills' => array_values(array_filter(array_map('trim', explode("\n", (string)($row['skills'] ?? ''))))),
                'training' => array_values(array_filter(array_map('trim', explode("\n", (string)($row['training'] ?? ''))))),
                'institutions' => array_values(array_filter(array_map('trim', explode("\n", (string)($row['institutions'] ?? ''))))),
                'salary_range' => $row['salary_range'] ?? '',
                'demand' => $row['demand'] ?? '',
            ];
        }
    } catch (Throwable $e) {
        // The advisor still works from toolkit data if the DB is unavailable.
    }

    $subjects = array_values(array_filter(array_map('trim', explode(',', $combo['subjects']))));
    $perSubject = [];
    $allCareers = [];
    foreach ($subjects as $subject) {
        $key = $norm($subject);
        $careers = $subjectCareers[$key] ?? [];
        $perSubject[] = [
            'name' => $subject,
            'careers' => array_keys($careers),
            'content' => $subjectContent[$key] ?? '',
        ];
        foreach ($careers as $career => $_) {
            $allCareers[$career] = true;
        }
    }
    if (!$allCareers) {
        foreach ($trackCareers[$norm($combo['track'])] ?? [] as $career) {
            $allCareers[$career] = true;
        }
    }
    $careerNames = array_keys($allCareers);
    sort($careerNames, SORT_NATURAL | SORT_FLAG_CASE);

    $pathwayFocus = '';
    $pathwayCareers = '';
    foreach ($toolkit['pathways'] as $row) {
        if ($row['name'] === $combo['pathway']) {
            $pathwayFocus = $row['focus'] ?? '';
            $pathwayCareers = $row['careers'] ?? '';
            break;
        }
    }

    return [
        'code' => $combo['code'],
        'pathway' => $combo['pathway'],
        'track' => $combo['track'],
        'subjects' => $subjects,
        'perSubject' => $perSubject,
        'careers' => $careerNames,
        'careerInfo' => $careerInfo,
        'guideMap' => $guideMap,
        'trackStudy' => $trackStudy[$norm($combo['track'])] ?? '',
        'pathwayFocus' => $pathwayFocus,
        'pathwayCareers' => $pathwayCareers,
        'selectionRules' => $toolkit['selectionRules'] ?? [],
        'assessment' => $toolkit['assessment'] ?? [],
    ];
}
