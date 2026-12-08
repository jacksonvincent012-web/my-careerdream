<?php
header('Content-Type: text/html; charset=utf-8');
require 'helper.php';
require_once __DIR__ . '/analytics.php';
require_once __DIR__ . '/content_store.php';
trackVisit();
$testimonials = loadPublished('testimonials');
if ($testimonials === null) {
    $testimonials = require __DIR__ . '/testimonials_data.php';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Learner testimonials from My Career Dream.">
    <title>Testimonials | My Career Dream</title>
    <link rel="stylesheet" href="style.css?v=37">
    <link rel="stylesheet" href="showcase.css?v=8">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Learner testimonials</p>
    </header>

    <main class="guide-wrap">
        <section class="guide-hero guide-hero--bold">
            <p class="guide-eyebrow">Testimonials</p>
            <h2>What learners are saying.</h2>
            <p class="guide-summary">
                Real stories from Kenyan learners who used the career guides to plan their future.
            </p>
            <p class="guide-note">
                These are personal stories shared by learners and schools. They are not official
                endorsements of any school, career or training provider. Schools and learners can ask for
                a story to be removed at any time through the admin area or our
                <a href="privacy.php">privacy contact</a>.
            </p>
        </section>

        <section class="guide-section">
            <div class="showcase-grid" style="gap: 24px;">
                <?php foreach ($testimonials as $t): ?>
                    <article class="showcase-card">
                        <div class="showcase-card-img">
                            <img src="<?= e($t['photo']) ?>" alt="<?= e($t['photo_alt']) ?>" loading="lazy" width="400" height="220">
                        </div>
                        <div class="showcase-card-body">
                            <h2><?= e($t['name']) ?></h2>
                            <div class="showcase-accent purple"></div>
                            <p class="showcase-desc">&ldquo;<?= e($t['quote']) ?>&rdquo;</p>
                            <div class="showcase-category">
                                <span><?= e($t['school']) ?> &middot; <?= e($t['career']) ?></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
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
