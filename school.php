<?php
header('Content-Type: text/html; charset=utf-8');
require 'db.php';
require 'helper.php';

$schools = require __DIR__ . '/school_details.php';
$slug = trim((string)($_GET['slug'] ?? ''));
$school = $schools[$slug] ?? null;

if (!$school) {
    http_response_code(404);
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>School not found | My Career Dream</title>
        <link rel="stylesheet" href="style.css?v=34">
    <link rel="stylesheet" href="mobile.css?v=2">
    </head>

    <body class="create-page guide-page">
        <main class="guide-wrap">
            <section class="guide-hero">
                <p class="guide-eyebrow">Schools &amp; faculties</p>
                <h2>School not found</h2>
                <p>That school page does not exist or the link is wrong.</p>
                <div class="guide-cta">
                    <a class="guide-btn guide-btn-primary" href="schools.php">VIEW ALL SCHOOLS</a>
                    <a class="guide-btn guide-btn-outline" href="index.php">BACK TO HOME</a>
                </div>
            </section>
        </main>
    </body>

    </html>
    <?php
    exit;
}

$related = [];
if (!empty($school['related'])) {
    $in = implode(',', array_fill(0, count($school['related']), '?'));
    $rs = $pdo->prepare("SELECT * FROM careers WHERE slug IN ($in) ORDER BY career_name");
    $rs->execute($school['related']);
    $related = $rs->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="<?= e($school['description']) ?>">
    <title><?= e($school['name']) ?> | My Career Dream</title>
    <link rel="stylesheet" href="style.css?v=34">
</head>

<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Schools and faculties for Kenyan learners</p>
    </header>

    <main class="guide-wrap">
        <section class="guide-hero">
            <a class="guide-back" href="schools.php">&larr; All schools</a>
            <img class="guide-hero-img" src="<?= e($school['photo']) ?>" alt="<?= e($school['photo_alt']) ?>" width="1600" height="900">
            <span class="guide-badge"><?= e($school['tag']) ?></span>
            <h2><?= e($school['name']) ?></h2>
            <p class="guide-summary"><?= e($school['description']) ?></p>
        </section>

        <section class="guide-section">
            <h2>Study areas</h2>
            <div class="guide-chips">
                <?php foreach ($school['study_areas'] as $area): ?>
                    <span><?= e($area) ?></span>
                <?php endforeach; ?>
            </div>
        </section>

        <?php if ($related): ?>
            <section class="guide-section">
                <h2>Related careers</h2>
                <p>Click a career to see its image and full guide.</p>
                <div class="career-reveal-list">
                    <?php foreach ($related as $item): ?>
                        <?php
                        $duties = guideLines($item['duties'] ?? '');
                        $skills = guideLines($item['skills'] ?? '');
                        $training = guideLines($item['training'] ?? '');
                        $institutions = guideLines($item['institutions'] ?? '');
                        $subjects = guideChips($item['required_subjects'] ?? '');
                        ?>
                        <details class="career-reveal">
                            <summary class="career-reveal-btn">
                                <span class="career-reveal-name"><?= e($item['career_name']) ?></span>
                                <span class="career-reveal-path"><?= e($item['pathway']) ?></span>
                            </summary>
                            <div class="career-reveal-body">
                                <img class="career-reveal-img" src="<?= e(careerImage($item['slug'])) ?>" alt="<?= e($item['career_name']) ?> career photo" width="400" height="240">
                                <p class="career-reveal-summary"><?= e($item['summary']) ?></p>
                                <p><?= nl2br(e($item['description'])) ?></p>

                                <?php if ($duties): ?>
                                    <h3>What you will do</h3>
                                    <ul class="guide-list">
                                        <?php foreach ($duties as $d): ?>
                                            <li><?= e($d) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>

                                <?php if ($subjects): ?>
                                    <h3>Required subjects</h3>
                                    <div class="guide-chips">
                                        <?php foreach ($subjects as $s): ?>
                                            <span><?= e($s) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($skills): ?>
                                    <h3>Skills that matter</h3>
                                    <div class="guide-chips">
                                        <?php foreach ($skills as $s): ?>
                                            <span><?= e($s) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if ($training): ?>
                                    <h3>Training pathway</h3>
                                    <ul class="guide-list">
                                        <?php foreach ($training as $t): ?>
                                            <li><?= e($t) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>

                                <?php if ($institutions): ?>
                                    <h3>Where to study in Kenya</h3>
                                    <ul class="guide-list">
                                        <?php foreach ($institutions as $i): ?>
                                            <li><?= e($i) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>

                                <div class="guide-meta">
                                    <div>
                                        <b>Salary range</b>
                                        <span><?= e($item['salary_range']) ?></span>
                                    </div>
                                    <div>
                                        <b>Demand in Kenya</b>
                                        <span><?= e($item['demand']) ?></span>
                                    </div>
                                </div>

                                <div class="guide-cta">
                                    <a class="guide-btn guide-btn-primary" href="career.php?slug=<?= e($item['slug']) ?>">READ FULL GUIDE</a>
                                </div>
                            </div>
                        </details>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <section class="guide-section">
            <h2>Next step</h2>
            <p>Explore a related career, then create your career profile and generate your digital career card.</p>
            <div class="guide-cta">
                <a class="guide-btn guide-btn-primary" href="careers.php">EXPLORE CAREER GUIDES</a>
                <a class="guide-btn guide-btn-outline" href="create.php">CREATE MY PROFILE</a>
            </div>
        </section>

        <p class="guide-disclaimer">
            School descriptions are provided for guidance. Confirm programmes, entry requirements, and fees
            with the institution.
        </p>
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
