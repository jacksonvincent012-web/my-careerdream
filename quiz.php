<?php
header('Content-Type: text/html; charset=utf-8');
require 'db.php';
require 'helper.php';

$questions = [
    [
        'id' => 'interest',
        'text' => 'What do you enjoy doing most?',
        'options' => [
            'Helping and caring for people' => ['doctor', 'nurse', 'pharmacist', 'clinical-officer'],
            'Working with numbers and money' => ['accountant', 'data-analyst', 'quantity-surveyor', 'entrepreneur'],
            'Creating and designing things' => ['artist', 'architect', 'musician', 'journalist'],
            'Solving technical problems' => ['engineer', 'software-engineer', 'ict-specialist', 'electrician', 'solar-technician'],
            'Teaching and guiding others' => ['teacher', 'lawyer', 'scientist', 'agricultural-officer'],
        ],
    ],
    [
        'id' => 'subject',
        'text' => 'Which subject do you enjoy the most?',
        'options' => [
            'Mathematics' => ['engineer', 'software-engineer', 'data-analyst', 'accountant', 'quantity-surveyor', 'electrician', 'solar-technician'],
            'Biology' => ['doctor', 'nurse', 'pharmacist', 'clinical-officer', 'scientist', 'agricultural-officer'],
            'English / Languages' => ['lawyer', 'journalist', 'teacher', 'artist', 'musician'],
            'Business Studies' => ['entrepreneur', 'accountant', 'data-analyst', 'lawyer'],
            'Computer Studies' => ['software-engineer', 'ict-specialist', 'data-analyst', 'engineer'],
        ],
    ],
    [
        'id' => 'environment',
        'text' => 'Where would you prefer to work?',
        'options' => [
            'In an office' => ['accountant', 'data-analyst', 'software-engineer', 'lawyer', 'quantity-surveyor'],
            'In a hospital or clinic' => ['doctor', 'nurse', 'pharmacist', 'clinical-officer'],
            'Outdoors or in the field' => ['agricultural-officer', 'electrician', 'solar-technician', 'engineer', 'architect'],
            'In a studio or creative space' => ['artist', 'musician', 'journalist', 'architect'],
            'In a classroom' => ['teacher', 'scientist', 'ict-specialist'],
        ],
    ],
    [
        'id' => 'motivation',
        'text' => 'What motivates you most?',
        'options' => [
            'Helping people live better lives' => ['doctor', 'nurse', 'pharmacist', 'clinical-officer', 'teacher'],
            'Building and creating new things' => ['engineer', 'software-engineer', 'architect', 'artist', 'musician', 'entrepreneur'],
            'Discovering and researching' => ['scientist', 'data-analyst', 'ict-specialist', 'agricultural-officer'],
            'Earning a strong income' => ['lawyer', 'accountant', 'pilot', 'engineer', 'entrepreneur', 'quantity-surveyor'],
            'Teaching and inspiring others' => ['teacher', 'journalist', 'lawyer', 'scientist'],
        ],
    ],
    [
        'id' => 'style',
        'text' => 'How do you learn best?',
        'options' => [
            'Hands-on practice' => ['engineer', 'electrician', 'solar-technician', 'chef', 'pilot', 'athlete'],
            'Reading and research' => ['lawyer', 'scientist', 'data-analyst', 'journalist', 'accountant'],
            'Group projects' => ['entrepreneur', 'teacher', 'architect', 'nurse', 'doctor'],
            'Experiments and labs' => ['scientist', 'pharmacist', 'doctor', 'agricultural-officer', 'ict-specialist'],
            'Creative expression' => ['artist', 'musician', 'journalist', 'architect'],
        ],
    ],
];

$submitted = ($_SERVER['REQUEST_METHOD'] === 'POST') && csrfCheck($_POST['csrf'] ?? '');
$answers = [];
$recommended = [];

if ($submitted) {
    foreach ($questions as $q) {
        $val = trim((string)($_POST[$q['id']] ?? ''));
        if (isset($q['options'][$val])) {
            $answers[$q['id']] = $val;
            foreach ($q['options'][$val] as $slug) {
                $recommended[$slug] = ($recommended[$slug] ?? 0) + 1;
            }
        }
    }
    arsort($recommended);
    $topSlugs = array_slice(array_keys($recommended), 0, 6);

    $careers = [];
    if ($topSlugs) {
        $in = implode(',', array_fill(0, count($topSlugs), '?'));
        $stmt = $pdo->prepare("SELECT * FROM careers WHERE slug IN ($in)");
        $stmt->execute($topSlugs);
        $rows = $stmt->fetchAll();
        foreach ($topSlugs as $slug) {
            foreach ($rows as $r) {
                if ($r['slug'] === $slug) {
                    $careers[] = $r;
                    break;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Take a short career quiz to discover careers that fit you.">
    <title>Career Quiz | My Career Dream</title>
    <link rel="stylesheet" href="style.css?v=37">
    <link rel="stylesheet" href="showcase.css?v=8">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Career quiz for Kenyan learners</p>
    </header>

    <main class="guide-wrap">
        <section class="guide-hero guide-hero--bold">
            <p class="guide-eyebrow">Career quiz</p>
            <h2>Discover careers that fit you.</h2>
            <p class="guide-summary">
                Answer five short questions and we will suggest career guides that match your interests,
                subjects, and work style.
            </p>
            <p class="guide-note"><a href="quest.php">Play the Career Escape Room to discover careers as you solve puzzles &rarr;</a></p>
        </section>

        <?php if (!$submitted): ?>
            <section class="guide-section">
                <form method="post" action="quiz.php">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                    <?php foreach ($questions as $q): ?>
                        <div style="margin-bottom: 22px;">
                            <p style="margin: 0 0 10px; font-weight: 700; color: var(--primary);"><?= e($q['text']) ?></p>
                            <?php foreach ($q['options'] as $label => $slugs): ?>
                                <label style="display: block; margin: 6px 0; color: #374151; cursor: pointer;">
                                    <input type="radio" name="<?= e($q['id']) ?>" value="<?= e($label) ?>" required style="margin-right: 8px;">
                                    <?= e($label) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                    <div class="guide-cta">
                        <button type="submit" class="guide-btn guide-btn-primary" style="border: none; cursor: pointer;">SEE MY CAREERS</button>
                        <a class="guide-btn guide-btn-outline" href="careers.php">BROWSE ALL CAREERS</a>
                    </div>
                </form>
            </section>
        <?php else: ?>
            <section class="guide-section">
                <h2>Your suggested careers</h2>
                <p>Based on your answers, here are careers that may fit you. Click any card to read the full guide.</p>
                <?php if ($careers): ?>
                    <div class="showcase-grid" style="gap: 24px; margin-top: 18px;">
                        <?php foreach ($careers as $i => $c): ?>
                            <a class="showcase-card" href="career.php?slug=<?= e($c['slug']) ?>">
                                <div class="showcase-card-img">
                                    <img src="<?= e(careerImage($c['slug'])) ?>" alt="<?= e($c['career_name']) ?> career photo" loading="lazy" width="400" height="220">
                                </div>
                                <div class="showcase-card-body">
                                    <h2><?= e($c['career_name']) ?></h2>
                                    <div class="showcase-accent <?= e(['purple', 'orange', 'teal'][$i % 3]) ?>"></div>
                                    <p class="showcase-desc"><?= e($c['summary']) ?></p>
                                    <div class="showcase-category">
                                        <span><?= e($c['pathway']) ?></span>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>No matches found. Try browsing all careers.</p>
                <?php endif; ?>
                <div class="guide-cta" style="margin-top: 22px;">
                    <a class="guide-btn guide-btn-primary" href="quiz.php">RETAKE QUIZ</a>
                    <a class="guide-btn guide-btn-outline" href="careers.php">BROWSE ALL CAREERS</a>
                </div>
                <div class="guide-cta" style="margin-top: 26px;" id="comboPrompt">
                    <p class="guide-summary">Do you want to see your strongest career combinations?</p>
                    <div class="guide-cta">
                        <a class="guide-btn guide-btn-primary" href="create.php">YES &mdash; SHOW MY STRONGEST COMBINATIONS</a>
                        <button type="button" class="guide-btn guide-btn-outline" id="noCombosBtn">NO &mdash; NOT NOW</button>
                    </div>
                </div>
            </section>
        <?php endif; ?>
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

        var comboPrompt = document.getElementById('comboPrompt');
        var noCombosBtn = document.getElementById('noCombosBtn');
        if (noCombosBtn && comboPrompt) {
            noCombosBtn.addEventListener('click', function () { comboPrompt.style.display = 'none'; });
        }
    </script>
</body>

</html>
