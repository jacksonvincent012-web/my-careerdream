<?php
header('Content-Type: text/html; charset=utf-8');
require 'helper.php';
require_once __DIR__ . '/analytics.php';
trackVisit();

$schools = require __DIR__ . '/school_details.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Explore schools and faculties for communication, business, humanities, science, health, and graduate study in Kenya.">
    <title>Schools & Faculties | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=37">
    <link rel="stylesheet" href="showcase.css?v=8">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Schools and faculties for Kenyan learners</p>
    </header>

    <main class="guide-wrap">
        <section class="guide-hero school-hero">
            <p class="guide-eyebrow">Schools &amp; faculties</p>
            <h2>Find the school that fits your future.</h2>
            <p class="guide-summary">
                Explore academic pathways in media, business, humanities, science, health, and graduate study.
                Each school links to study areas and related careers.
            </p>

            <form class="guide-search school-search" onsubmit="var q=this.q.value.trim(); if(q){window.open('https://www.google.com/search?q='+encodeURIComponent(q+' Kenya school'),'blank');} return false;">
                <input type="search" name="q" placeholder="Search any Kenyan school (e.g. Mang'u High School)">
                <button type="submit">SEARCH</button>
            </form>

            <div class="school-hero-banner">
                <img src="images/pexels-amos-getanda-244415932-12497062.jpg" alt="Kenyan graduate wearing a cap and gown" width="1600" height="900">
            </div>

            <div class="guide-cta">
                <a class="guide-btn guide-btn-primary" href="careers.php">EXPLORE CAREER GUIDES</a>
                <a class="guide-btn guide-btn-outline" href="create.php">CREATE MY PROFILE</a>
            </div>
        </section>

        <section class="guide-section">
            <h2>Our schools</h2>
            <div class="guide-grid school-grid">
                <?php foreach ($schools as $slug => $s): ?>
                    <a class="guide-card school-card" href="school.php?slug=<?= e($slug) ?>">
                        <div class="school-card-img">
                            <img src="<?= e($s['photo']) ?>" alt="<?= e($s['photo_alt']) ?>" loading="lazy" width="800" height="500">
                        </div>
                        <h3><?= e($s['name']) ?></h3>
                        <p><?= e($s['description']) ?></p>
                        <span class="guide-badge"><?= e($s['tag']) ?></span>
                        <span class="guide-link">Explore school &rarr;</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <?php
        $highSchools = require __DIR__ . '/high_schools.php';
        $universities = require __DIR__ . '/universities.php';
        ?>

        <section class="guide-section">
            <h2>High schools</h2>
            <p class="guide-summary" style="max-width: 70ch; margin-bottom: 18px;">
                Explore selected Kenyan high schools. Visit each school's website or reference page for admissions,
                programmes, and contacts.
            </p>
            <div class="showcase-grid" style="gap: 24px;">
                <?php foreach ($highSchools as $s): ?>
                    <a class="showcase-card" href="<?= e($s['url']) ?>" target="_blank" rel="noopener noreferrer">
                        <div class="showcase-card-img">
                            <img src="<?= e($s['photo']) ?>" alt="<?= e($s['photo_alt']) ?>" loading="lazy" width="800" height="500">
                        </div>
                        <div class="showcase-card-body">
                            <h2><?= e($s['name']) ?></h2>
                            <div class="showcase-accent purple"></div>
                            <p class="showcase-desc"><?= e($s['description']) ?></p>
                            <div class="showcase-category">
                                <span><?= e($s['location']) ?></span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="guide-section">
            <h2>Universities &amp; colleges</h2>
            <p class="guide-summary" style="max-width: 70ch; margin-bottom: 18px;">
                Explore selected Kenyan universities and colleges. Visit each institution's website for
                programmes, admissions, and contacts.
            </p>
            <div class="showcase-grid" style="gap: 24px;">
                <?php foreach ($universities as $u): ?>
                    <a class="showcase-card" href="<?= e($u['url']) ?>" target="_blank" rel="noopener noreferrer">
                        <div class="showcase-card-img">
                            <img src="<?= e($u['photo']) ?>" alt="<?= e($u['photo_alt']) ?>" loading="lazy" width="800" height="500">
                        </div>
                        <div class="showcase-card-body">
                            <h2><?= e($u['name']) ?></h2>
                            <div class="showcase-accent teal"></div>
                            <p class="showcase-desc"><?= e($u['description']) ?></p>
                            <div class="showcase-category">
                                <span><?= e($u['location']) ?></span>
                            </div>
                        </div>
                    </a>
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

        backgrounds.forEach(src => {
            const img = new Image();
            img.src = src;
        });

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
