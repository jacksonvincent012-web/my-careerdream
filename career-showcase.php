<?php
header('Content-Type: text/html; charset=utf-8');
require 'db.php';
require 'helper.php';

// Only visitors with a career profile (or a valid share link / staff session) may open this page.
$shareSlug = trim((string) ($_GET['s'] ?? ''));
if (!hasCareerProfileAccess($pdo, $shareSlug)) {
    header('Location: ' . BASE_URL . '/create.php');
    exit;
}

$stmt = $pdo->query('SELECT * FROM careers ORDER BY career_name ASC');
$careers = $stmt->fetchAll();

$categoryByPathway = [
    'STEM' => 'Science &amp; Technology',
    'SOCIAL SCIENCES' => 'Social Sciences',
    'ARTS & SPORTS' => 'Arts &amp; Sports',
];

$iconsByPathway = [
    'STEM' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M9 9h6M9 12h6M9 15h4"/></svg>',
    'SOCIAL SCIENCES' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>',
    'ARTS & SPORTS' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/></svg>',
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Clean career cards for Kenyan learners.">
    <title>Career Cards | My Career Dream</title>
    <link rel="stylesheet" href="showcase.css?v=8">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body>
    <main class="showcase-wrap">
        <h1 class="showcase-heading">Career Cards</h1>
        <p class="showcase-sub">
            Explore every career guide in a clean, distraction-free card layout.
            Click any card to read the full guide.
        </p>

        <div class="showcase-grid">
            <?php foreach ($careers as $i => $c): ?>
                <?php
                $pathway = (string)($c['pathway'] ?? '');
                $accentCycle = ['purple', 'orange', 'teal'];
                $accent = $accentCycle[$i % 3];
                $category = $categoryByPathway[$pathway] ?? e($pathway);
                $icon = $iconsByPathway[$pathway] ?? '';
                $title = (string)$c['career_name'];
                if (substr($title, -1) !== 's') {
                    $title .= 's';
                }
                ?>
                <a class="showcase-card" href="career.php?slug=<?= e($c['slug']) ?>">
                    <div class="showcase-card-img">
                        <img src="<?= e(careerImage($c['slug'])) ?>" alt="<?= e($c['career_name']) ?> career photo" width="400" height="240">
                    </div>
                    <div class="showcase-card-body">
                        <h2><?= e($title) ?></h2>
                        <div class="showcase-accent <?= e($accent) ?>"></div>
                        <p class="showcase-desc"><?= e($c['summary']) ?></p>
                        <div class="showcase-category">
                            <?= $icon ?>
                            <span><?= $category ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </main>
</body>

</html>
