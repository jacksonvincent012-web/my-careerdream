<?php
header('Content-Type: text/html; charset=utf-8');
require 'helper.php';
require_once __DIR__ . '/analytics.php';
require_once __DIR__ . '/content_store.php';
trackVisit();
$scholarships = loadPublished('scholarships');
if ($scholarships === null) {
    $scholarships = require __DIR__ . '/scholarships_data.php';
}
$level = trim((string)($_GET['level'] ?? ''));
$filtered = $level === '' ? $scholarships : array_values(array_filter($scholarships, fn($s) => $s['level'] === $level));
$levels = array_values(array_unique(array_column($scholarships, 'level')));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Scholarships and bursaries for Kenyan learners.">
    <title>Scholarships | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=37">
    <link rel="stylesheet" href="showcase.css?v=8">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Scholarships &amp; bursaries</p>
    </header>

    <main class="guide-wrap">
        <section class="guide-hero guide-hero--bold">
            <p class="guide-eyebrow">Scholarships</p>
            <h2>Find funding for your studies.</h2>
            <p class="guide-summary">
                Explore scholarships and bursaries for Kenyan learners at primary, secondary, university,
                and postgraduate level.
            </p>
        </section>

        <section class="guide-section">
            <form method="get" action="scholarships.php" style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px;">
                <select name="level" style="padding: 10px 12px; border-radius: 8px; border: 1px solid #bfdbfe;">
                    <option value="">All levels</option>
                    <?php foreach ($levels as $l): ?>
                        <option value="<?= e($l) ?>" <?= $level === $l ? 'selected' : '' ?>><?= e($l) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="guide-btn guide-btn-primary" style="border: none; cursor: pointer;">FILTER</button>
                <?php if ($level !== ''): ?>
                    <a class="guide-btn guide-btn-outline" href="scholarships.php">Clear</a>
                <?php endif; ?>
            </form>

            <div class="showcase-grid" style="gap: 24px;">
                <?php foreach ($filtered as $s): ?>
                    <?php
                    $cardImage = trim((string)($s['image'] ?? '')) ?: 'images/pexels-kisii-35994427.jpg';
                    $cardVersion = '';
                    if (strpos($cardImage, 'http') !== 0 && is_file(__DIR__ . '/' . $cardImage)) {
                        $cardVersion = '?v=' . filemtime(__DIR__ . '/' . $cardImage);
                    }
                    ?>
                    <article class="showcase-card">
                        <div class="showcase-card-img">
                            <img src="<?= e($cardImage . $cardVersion) ?>" alt="<?= e($s['name']) ?>" loading="lazy" width="400" height="220">
                        </div>
                        <div class="showcase-card-body" style="padding: 24px 16px;">
                            <h2><?= e($s['name']) ?></h2>
                            <div class="showcase-accent purple"></div>
                            <p class="showcase-desc">
                                <b>Provider:</b> <?= e($s['provider']) ?><br>
                                <b>Level:</b> <?= e($s['level']) ?><br>
                                <b>Eligibility:</b> <?= e($s['eligibility']) ?><br>
                                <b>Deadline:</b> <?= e($s['deadline']) ?>
                            </p>
                            <div class="guide-cta" style="margin-top: 12px;">
                                <a class="guide-btn guide-btn-primary" href="<?= e($s['url']) ?>" target="_blank" rel="noopener noreferrer">VISIT SITE</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <?php if (!$filtered): ?>
                <p>No scholarships found for this level.</p>
            <?php endif; ?>

            <p style="margin-top: 20px; font-size: 0.85rem; color: #4b5563;">
                Card images come from each provider's official website and are used to help you recognise the programme.
                Always confirm eligibility, deadlines and application steps on the official site linked on every card.
            </p>
        </section>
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
