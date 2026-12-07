<?php
/**
 * Shared helpers for the career catalogue and admin overrides.
 *
 * The public guide pages combine three sources: rows in the careers table,
 * careers named in the guidance toolkit, and optional admin overrides in the
 * career_overrides table. These helpers keep that logic in one place.
 */

function careerKey(string $name): string
{
    $value = mb_strtolower(str_replace('&', ' and ', $name));
    $value = preg_replace('/[^a-z0-9]+/', ' ', $value);
    return trim((string)$value);
}

/** Every career the site knows about, de-duplicated and alphabetically sorted. */
function careerCatalog(PDO $pdo): array
{
    $items = [];

    foreach ($pdo->query('SELECT career_name, slug, pathway FROM careers ORDER BY career_name') as $row) {
        $key = careerKey((string)$row['career_name']);
        if ($key === '' || isset($items[$key])) {
            continue;
        }
        $items[$key] = [
            'name'    => (string)$row['career_name'],
            'slug'    => $row['slug'] ?: null,
            'pathway' => $row['pathway'] ?: 'General',
            'source'  => 'Full guide',
        ];
    }

    $toolkit = require __DIR__ . '/career_toolkit_data.php';
    $sources = [
        'stemLinkage' => 'STEM',
        'socialLinkage' => 'Social Sciences',
        'artsLinkage' => 'Arts & Sports Science',
        'compulsory' => 'Compulsory subjects',
        'stemTracks' => 'STEM',
        'socialTracks' => 'Social Sciences',
        'artsTracks' => 'Arts & Sports Science',
    ];
    foreach ($sources as $group => $pathway) {
        foreach ($toolkit[$group] as $row) {
            foreach ($row['careers'] as $rawName) {
                $name = trim((string)$rawName);
                $key = careerKey($name);
                if ($key === '' || isset($items[$key])) {
                    continue;
                }
                $items[$key] = [
                    'name'    => $name,
                    'slug'    => null,
                    'pathway' => $pathway,
                    'source'  => 'Toolkit',
                ];
            }
        }
    }

    ksort($items, SORT_NATURAL | SORT_FLAG_CASE);
    return array_values($items);
}

/** Fields an admin may override. */
function careerOverrideFields(): array
{
    return [
        'pathway', 'summary', 'description', 'required_subjects', 'duties',
        'skills', 'training', 'institutions', 'salary_range', 'demand',
    ];
}

function careerOverride(PDO $pdo, string $careerName): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM career_overrides WHERE career_name = ? LIMIT 1');
    $stmt->execute([$careerName]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/** Overlay the edited values on a career array, leaving generated text as fallback. */
function applyCareerOverride(array $career, array $override): array
{
    foreach (careerOverrideFields() as $field) {
        if (array_key_exists($field, $override) && $override[$field] !== null) {
            $career[$field] = $override[$field];
        }
    }
    if (!empty($override['image'])) {
        $career['image'] = $override['image'];
    }
    $career['_edited'] = true;
    $career['_updated_at'] = $override['updated_at'] ?? null;
    return $career;
}

/** Fetch the best available starting content for the admin edit form. */
function careerBaseContent(PDO $pdo, array $catalogItem): array
{
    $name = $catalogItem['name'];
    $career = [
        'career_name' => $name,
        'pathway' => $catalogItem['pathway'],
        'summary' => '',
        'description' => '',
        'required_subjects' => '',
        'duties' => '',
        'skills' => '',
        'training' => '',
        'institutions' => '',
        'salary_range' => '',
        'demand' => '',
        'image' => '',
    ];

    if (!empty($catalogItem['slug'])) {
        $stmt = $pdo->prepare('SELECT * FROM careers WHERE slug = ? LIMIT 1');
        $stmt->execute([$catalogItem['slug']]);
        if ($row = $stmt->fetch()) {
            $career = array_merge($career, array_intersect_key($row, $career));
        }
    }

    require_once __DIR__ . '/toolkit_guide.php';
    $generated = toolkitGuide($name);
    foreach ($generated as $field => $value) {
        if (strpos($field, '_') === 0) {
            continue;
        }
        if (isset($career[$field]) && trim((string)$career[$field]) === '') {
            $career[$field] = $value;
        }
    }

    if ($override = careerOverride($pdo, $name)) {
        $career = applyCareerOverride($career, $override);
    }

    return $career;
}
