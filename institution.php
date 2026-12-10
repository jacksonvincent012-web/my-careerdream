<?php
header('Content-Type: text/html; charset=utf-8');
require 'helper.php';
require_once __DIR__ . '/analytics.php';
trackVisit();

$institutionSlug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
$institutions = json_decode((string) @file_get_contents(__DIR__ . '/institutions_data.json'), true) ?: [];
$institution = null;
foreach ($institutions as $inst) {
    if (($inst['slug'] ?? '') === $institutionSlug) {
        $institution = $inst;
        break;
    }
}

if (!$institution) {
    http_response_code(404);
    $institutionName = 'Institution';
} else {
    $institutionName = $institution['name'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Institution details, study areas and courses from the My Career Dream Kenyan study guide.">
    <title><?= e($institutionName) ?> | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=38">
    <link rel="stylesheet" href="showcase.css?v=12">
    <link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Schools and faculties for Kenyan learners</p>
    </header>

    <main class="guide-wrap">
        <?php if ($institution): ?>
            <section class="guide-section">
                <h2><?= e($institution['name']) ?></h2>
                <p class="guide-summary" style="max-width: 70ch;">
                    <?= e($institution['type']) ?> &middot; <?= e($institution['location']) ?> &middot;
                    <?php if (!empty($institution['source'])): ?>
                        <?php if (preg_match('#^https?://#i', $institution['source'])): ?>
                            Source: <a href="<?= e($institution['source']) ?>" target="_blank" rel="noopener noreferrer">official programme page</a>
                        <?php else: ?>
                            Source: <?= e($institution['source']) ?>
                        <?php endif; ?>
                    <?php endif; ?>
                </p>

                <div class="uni-how">
                    <strong>How to get in:</strong> KCSE mean grade and subject requirements come first. Public
                    universities and colleges are mostly placed through <strong>KUCCPS</strong>; private institutions
                    accept direct applications. Diploma and certificate routes are also available at technical
                    institutions.
                </div>

                <h3>Courses offered</h3>
                <?php if (!empty($institution['courses'])): ?>
                    <?php
                        $checkedRaw = $institution['courses_checked'] ?? '';
                        $checkedTs = $checkedRaw !== '' ? strtotime($checkedRaw) : false;
                        $checkedLabel = $checkedTs ? date('j F Y', $checkedTs) : '9 December 2026';
                    ?>
                    <p class="guide-summary" style="max-width: 80ch;">
                        Courses were listed from the institution's official website and checked on <?= e($checkedLabel) ?>.
                        They are indicative &mdash; always confirm with the institution.
                    </p>
                    <ol class="course-list">
                        <?php foreach ($institution['courses'] as $course): ?>
                            <li><?= e($course) ?></li>
                        <?php endforeach; ?>
                    </ol>
                <?php else: ?>
                    <p class="guide-summary">
                        The course list could not be verified from the official website yet, so visit the official
                        website for the current programmes: <a href="https://www.google.com/search?q=<?= rawurlencode($institution['name'] . ' Kenya official website') ?>">search for <?= e($institution['name']) ?></a>.
                    </p>
                <?php endif; ?>

                <div class="guide-cta" style="margin-top:20px;">
                    <?php if (!empty($institution['website'])): ?>
                        <a class="guide-btn guide-btn-primary" href="<?= e($institution['website']) ?>" target="_blank" rel="noopener noreferrer">Official website &rarr;</a>
                    <?php else: ?>
                        <a class="guide-btn guide-btn-primary" href="https://www.google.com/search?q=<?= rawurlencode($institution['name'] . ' Kenya official website') ?>">Find info &rarr;</a>
                    <?php endif; ?>
                    <a class="guide-btn guide-btn-outline" href="schools.php">Back to study pathways</a>
                </div>
            </section>
        <?php else: ?>
            <section class="guide-section">
                <h2>Institution not found</h2>
                <p class="guide-summary">We could not find that institution in the study list. Visit the
                    <a href="schools.php">study pathways page</a>.</p>
            </section>
        <?php endif; ?>
    </main>

    <footer class="guide-footer">My Future. My Choice. My Journey.</footer>
</body>

</html>
