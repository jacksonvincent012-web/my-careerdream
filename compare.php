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

$allCareers = $pdo->query('SELECT career_id, career_name, slug FROM careers ORDER BY career_name ASC')->fetchAll();
$slugA = trim((string)($_GET['a'] ?? ''));
$slugB = trim((string)($_GET['b'] ?? ''));

function fetchCareer(PDO $pdo, string $slug): ?array
{
    if ($slug === '') return null;
    $stmt = $pdo->prepare('SELECT * FROM careers WHERE slug = ?');
    $stmt->execute([$slug]);
    $r = $stmt->fetch();
    return $r ?: null;
}

$careerA = fetchCareer($pdo, $slugA);
$careerB = fetchCareer($pdo, $slugB);

function guideText($text): string
{
    $lines = guideLines($text);
    return $lines ? implode('; ', $lines) : '-';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Compare two careers side by side.">
    <title>Career Comparison | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=37">
    <link rel="stylesheet" href="showcase.css?v=8">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Career comparison</p>
    </header>

    <main class="guide-wrap">
        <section class="guide-hero guide-hero--bold">
            <p class="guide-eyebrow">Compare</p>
            <h2>Compare two careers side by side.</h2>
            <p class="guide-summary">
                Select two careers to see their subjects, skills, training, salary, and demand in Kenya.
            </p>
        </section>

        <section class="guide-section">
            <form method="get" action="compare.php" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: end;">
                <div>
                    <label style="display: block; margin-bottom: 6px; font-weight: 700; color: var(--primary);">Career A</label>
                    <select name="a" style="padding: 10px 12px; border-radius: 8px; border: 1px solid #bfdbfe; min-width: 220px;">
                        <option value="">Choose a career</option>
                        <?php foreach ($allCareers as $c): ?>
                            <option value="<?= e($c['slug']) ?>" <?= $slugA === $c['slug'] ? 'selected' : '' ?>><?= e($c['career_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 6px; font-weight: 700; color: var(--primary);">Career B</label>
                    <select name="b" style="padding: 10px 12px; border-radius: 8px; border: 1px solid #bfdbfe; min-width: 220px;">
                        <option value="">Choose a career</option>
                        <?php foreach ($allCareers as $c): ?>
                            <option value="<?= e($c['slug']) ?>" <?= $slugB === $c['slug'] ? 'selected' : '' ?>><?= e($c['career_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="guide-btn guide-btn-primary" style="border: none; cursor: pointer;">COMPARE</button>
            </form>
        </section>

        <?php if ($careerA || $careerB): ?>
            <section class="guide-section">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                    <?php foreach ([$careerA, $careerB] as $c): ?>
                        <div>
                            <?php if ($c): ?>
                                <img src="<?= e(careerImage($c['slug'])) ?>" alt="<?= e($c['career_name']) ?> career photo" style="width: 100%; height: 200px; object-fit: cover; object-position: top center; border-radius: 12px; margin-bottom: 14px;">
                                <h2 style="color: var(--primary); margin: 0 0 8px;"><?= e($c['career_name']) ?></h2>
                                <p style="color: #374151; line-height: 1.6;"><?= e($c['summary']) ?></p>
                                <div class="guide-meta" style="margin-top: 14px;">
                                    <div><b>Salary range</b><span><?= e($c['salary_range']) ?></span></div>
                                    <div><b>Demand in Kenya</b><span><?= e($c['demand']) ?></span></div>
                                    <div><b>Pathway</b><span><?= e($c['pathway']) ?></span></div>
                                </div>
                                <h3 style="margin: 16px 0 6px; color: var(--primary); font-size: 1rem;">Required subjects</h3>
                                <p style="color: #374151;"><?= e(guideText($c['required_subjects'])) ?></p>
                                <h3 style="margin: 16px 0 6px; color: var(--primary); font-size: 1rem;">Skills that matter</h3>
                                <p style="color: #374151;"><?= e(guideText($c['skills'])) ?></p>
                                <h3 style="margin: 16px 0 6px; color: var(--primary); font-size: 1rem;">Training pathway</h3>
                                <p style="color: #374151;"><?= e(guideText($c['training'])) ?></p>
                                <div class="guide-cta" style="margin-top: 14px;">
                                    <a class="guide-btn guide-btn-primary" href="career.php?slug=<?= e($c['slug']) ?>">READ FULL GUIDE</a>
                                </div>
                            <?php else: ?>
                                <p style="color: #374151;">Choose a career to compare.</p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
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
    </script>
</body>

</html>
