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

$careers = $pdo->query('SELECT career_id, career_name, slug, pathway, summary FROM careers ORDER BY pathway, career_name')->fetchAll();
$details = require __DIR__ . '/career_details.php';

$byPathway = [];
foreach ($careers as $c) {
    $byPathway[$c['pathway']][] = $c;
}

$relatedNames = [];
foreach ($careers as $c) {
    $relatedNames[$c['slug']] = $c['career_name'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Explore how careers connect across pathways.">
    <title>Career Pathway Map | My Career Dream</title>
    <link rel="stylesheet" href="style.css?v=38">
    <link rel="stylesheet" href="showcase.css?v=8">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Career pathway map</p>
    </header>

    <main class="guide-wrap">
        <section class="guide-hero guide-hero--bold">
            <p class="guide-eyebrow">Pathway map</p>
            <h2>See how careers connect.</h2>
            <p class="guide-summary">
                Explore careers grouped by pathway. Each career links to related careers so you can
                discover where one path can lead.
            </p>
        </section>

        <?php foreach ($byPathway as $pathway => $list): ?>
            <section class="guide-section">
                <h2><?= e($pathway) ?></h2>
                <div class="showcase-grid" style="gap: 20px;">
                    <?php foreach ($list as $c): ?>
                        <?php $related = $details[$c['slug']]['related'] ?? []; ?>
                        <article class="showcase-card">
                            <div class="showcase-card-img">
                                <img src="<?= e(careerImage($c['slug'])) ?>" alt="<?= e($c['career_name']) ?> career photo" loading="lazy" width="400" height="200">
                            </div>
                            <div class="showcase-card-body">
                                <h2 style="font-size: 1.2rem;"><?= e($c['career_name']) ?></h2>
                                <div class="showcase-accent <?= e(['purple', 'orange', 'teal'][array_search($pathway, array_keys($byPathway)) % 3]) ?>"></div>
                                <p class="showcase-desc"><?= e($c['summary']) ?></p>
                                <?php if ($related): ?>
                                    <div class="showcase-category" style="flex-wrap: wrap; gap: 6px;">
                                        <span style="font-weight: 700; color: var(--primary);">Related:</span>
                                        <?php foreach ($related as $r): ?>
                                            <?php if (isset($relatedNames[$r])): ?>
                                                <a href="career.php?slug=<?= e($r) ?>" style="color: #1a2f5a; font-size: 0.78rem; font-weight: 600; text-decoration: none; padding: 2px 8px; border-radius: 999px; background: #eff6ff; border: 1px solid #bfdbfe;"><?= e($relatedNames[$r]) ?></a>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </main>

    <footer class="guide-footer">My Future. My Choice. My Journey.</footer>

    <script>
        const backgrounds = [
            "images/pexels-kisii-35994427.jpg",
            "images/pexels-nairobi-athletics-9142229.jpg",
            "images/pexels-nairobi-35839372.jpg",
            "images/pexels-kishumundu-9223236.jpg",
            "images/pexels-kenya-scouts-18283970.jpg"
        ];
        backgrounds.forEach(src => { const img = new Image(); img.src = src; });
        let index = 0;
        function rotateBackground() {
            document.documentElement.style.setProperty('--bg-url', `url("${backgrounds[index]}")`);
            index = (index + 1) % backgrounds.length;
        }
        rotateBackground();
        setInterval(rotateBackground, 10000);
    </script>
</body>

</html>
