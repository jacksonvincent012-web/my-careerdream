<?php
/**
 * Shared knowledge base for a single subject combination.
 * Used by the combination advisor chat endpoint.
 */
function comboKnowledge(string $code): ?array
{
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
    $trackCareers = [];

    $add = function (string $subjects, array $careers) use (&$subjectCareers, $norm): void {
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

    foreach (['stemLinkage', 'socialLinkage', 'artsLinkage', 'compulsory'] as $group) {
        foreach ($toolkit[$group] as $row) {
            $add($row['subject'], $row['careers']);
        }
    }
    foreach (['stemTracks', 'socialTracks', 'artsTracks'] as $group) {
        foreach ($toolkit[$group] as $row) {
            $add($row['subjects'], $row['careers']);
            $trackCareers[$norm($row['track'])] = $row['careers'];
        }
    }

    $subjects = array_values(array_filter(array_map('trim', explode(',', $combo['subjects']))));
    $perSubject = [];
    $allCareers = [];
    foreach ($subjects as $subject) {
        $careers = $subjectCareers[$norm($subject)] ?? [];
        $perSubject[] = ['name' => $subject, 'careers' => array_keys($careers)];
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

    return [
        'code' => $combo['code'],
        'pathway' => $combo['pathway'],
        'track' => $combo['track'],
        'subjects' => $subjects,
        'perSubject' => $perSubject,
        'careers' => $careerNames,
    ];
}
