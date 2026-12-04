<?php
header('Content-Type: text/html; charset=utf-8');
require 'db.php';
require 'helper.php';

$q = trim((string)($_GET['q'] ?? ''));
$pathway = trim((string)($_GET['pathway'] ?? ''));

/* Combine the site's full guides with every career named in the guidance toolkit. */
$combined = [];
$seen = [];

foreach ($pdo->query('SELECT career_id, career_name, slug, pathway, summary, salary_range, demand FROM careers') as $career) {
    $combined[] = [
        'type' => 'guide',
        'career_id' => $career['career_id'],
        'career_name' => $career['career_name'],
        'slug' => $career['slug'],
        'pathway' => $career['pathway'] ?: 'General',
        'summary' => $career['summary'],
        'salary_range' => $career['salary_range'],
        'demand' => $career['demand'],
    ];
    $seen[mb_strtolower(trim($career['career_name']))] = true;
}

$toolkit = require __DIR__ . '/career_toolkit_data.php';
require_once __DIR__ . '/toolkit_guide.php';
$directorySources = [
    'stemLinkage' => 'STEM',
    'socialLinkage' => 'Social Sciences',
    'artsLinkage' => 'Arts & Sports Science',
    'compulsory' => 'Compulsory subjects',
    'stemTracks' => 'STEM',
    'socialTracks' => 'Social Sciences',
    'artsTracks' => 'Arts & Sports Science',
];
$directory = [];
foreach ($directorySources as $key => $source) {
    foreach ($toolkit[$key] as $row) {
        foreach ($row['careers'] as $careerName) {
            $name = trim($careerName);
            if ($name === '') {
                continue;
            }
            $directory[$name][] = $source;
        }
    }
}
ksort($directory, SORT_NATURAL | SORT_FLAG_CASE);

foreach ($directory as $name => $sources) {
    $key = mb_strtolower(trim($name));
    if (isset($seen[$key])) {
        continue;
    }
    $generated = toolkitGuide($name);
    $combined[] = [
        'type' => 'guide',
        'career_id' => null,
        'career_name' => $name,
        'slug' => null,
        'pathway' => $sources[0] ?? 'Toolkit',
        'summary' => mb_substr($generated['description'] ?? ($generated['summary'] ?? 'Explore the ' . $name . ' career: subjects, training and job outlook in Kenya.'), 0, 150) . (mb_strlen($generated['description'] ?? '') > 150 ? '...' : ''),
        'salary_range' => $generated['salary_range'] ?? null,
        'demand' => $generated['demand'] ?? null,
    ];
    $seen[$key] = true;
}

usort($combined, fn($a, $b) => strcasecmp($a['career_name'], $b['career_name']));

$filtered = [];
foreach ($combined as $career) {
    if ($q !== '') {
        $haystack = $career['career_name'] . ' ' . ($career['summary'] ?? '') . ' ' . $career['pathway'];
        if (stripos($haystack, $q) === false) {
            continue;
        }
    }
    if ($pathway !== '' && $career['pathway'] !== $pathway) {
        continue;
    }
    $filtered[] = $career;
}
$careers = $filtered;

// Paginate the grid so 199 cards do not load at once.
$perPage = 24;
$filteredTotal = count($careers);
$pages = max(1, (int)ceil($filteredTotal / $perPage));
$page = min(max(1, (int)($_GET['page'] ?? 1)), $pages);
$pageStart = ($page - 1) * $perPage;
$pageCareers = array_slice($careers, $pageStart, $perPage);
$pageQuery = ['q' => $q, 'pathway' => $pathway];
$pageUrl = function (int $n) use ($pageQuery) {
    $qs = array_filter($pageQuery, fn($v) => $v !== '');
    $qs['page'] = $n;
    return 'careers.php?' . http_build_query($qs);
};

$pathways = array_values(array_unique(array_map(fn($c) => $c['pathway'], $combined)));
sort($pathways, SORT_NATURAL | SORT_FLAG_CASE);
$total = count($combined);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Explore career guides for Kenyan learners: duties, required subjects, skills, training, institutions, salary ranges, and demand.">
    <title>Career Guides | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=37">
    <link rel="stylesheet" href="hero.css?v=29">
    <link rel="stylesheet" href="showcase.css?v=8">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page guide-page">
    <a class="skip-link" href="#main">Skip to content</a>
    <section class="hero-page">
        <div class="hero-overlay"></div>

        <nav class="hero-nav" aria-label="Primary">
            <div class="hero-nav-inner">
                <ul class="hero-menu">
                    <li>
                        <a href="index.php" class="active">Home <span class="arrow">&#9662;</span></a>
                        <div class="hero-dropdown">
                            <a href="index.php">Overview <span class="sub-arrow">&gt;</span></a>
                            <a href="careers.php">Career Guides <span class="sub-arrow">&gt;</span></a>
                            <a href="schools.php">Schools <span class="sub-arrow">&gt;</span></a>
                        </div>
                    </li>
                    <li>
                        <a href="careers.php">Academics <span class="arrow">&#9662;</span></a>
                        <div class="hero-dropdown">
                            <a href="careers.php">Career Guides <span class="sub-arrow">&gt;</span></a>
                            <a href="career-toolkit.php">Guidance Toolkit <span class="sub-arrow">&gt;</span></a>
                            <a href="schools.php">Schools &amp; Faculties <span class="sub-arrow">&gt;</span></a>
                            <a href="career-showcase.php">Career Cards <span class="sub-arrow">&gt;</span></a>
                        </div>
                    </li>
                    <li>
                        <a href="create.php">Admission &amp; Fees <span class="arrow">&#9662;</span></a>
                        <div class="hero-dropdown">
                            <a href="create.php">Create Profile <span class="sub-arrow">&gt;</span></a>
                            <a href="school/login.php">School Login <span class="sub-arrow">&gt;</span></a>
                            <a href="admin/login.php">Admin Login <span class="sub-arrow">&gt;</span></a>
                        </div>
                    </li>
                    <li>
                        <a href="#">Student Life <span class="arrow">&#9662;</span></a>
                        <div class="hero-dropdown">
                            <a href="careers.php">Explore Careers <span class="sub-arrow">&gt;</span></a>
                            <a href="schools.php">Explore Schools <span class="sub-arrow">&gt;</span></a>
                            <a href="create.php">Build Profile <span class="sub-arrow">&gt;</span></a>
                        </div>
                    </li>
                    <li>
                        <a href="index.php">About Us <span class="arrow">&#9662;</span></a>
                        <div class="hero-dropdown">
                            <a href="index.php">About <span class="sub-arrow">&gt;</span></a>
                            <a href="careers.php">Career Guides <span class="sub-arrow">&gt;</span></a>
                            <a href="schools.php">Schools <span class="sub-arrow">&gt;</span></a>
                        </div>
                    </li>
                    <li>
                        <a href="#">Advancement <span class="arrow">&#9662;</span></a>
                        <div class="hero-dropdown">
                            <a href="create.php">Get Started <span class="sub-arrow">&gt;</span></a>
                            <a href="careers.php">Explore <span class="sub-arrow">&gt;</span></a>
                            <a href="schools.php">Schools <span class="sub-arrow">&gt;</span></a>
                        </div>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="hero-content">
            <div class="hero-content-inner">
                <h1 class="hero-headline">Start your career and pursue your passion</h1>
                <a class="hero-cta" href="create.php">
                    Get Started <span class="cta-arrow">&rarr;</span>
                </a>
            </div>
        </div>
                <p class="guide-note">Career and learner photos: Wikimedia Commons (CC BY-SA) and Pexels.</p>

    </section>

    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Career guides for Kenyan learners</p>
    </header>

    <main id="main" class="guide-wrap">
        <section class="guide-hero guide-hero--bold">
            <p class="guide-eyebrow">Career guide</p>
            <h2>Explore careers that fit your future.</h2>
            <p class="guide-summary">
                Read what each career involves, the subjects and skills you need, where to study in Kenya,
                and what the work can pay. Then create your career profile.
            </p>

            <div class="guide-stats">
                <div>
                    <b><?= $total ?></b>
                    <span>Career guides</span>
                </div>
                <div>
                    <b><?= count($pathways) ?></b>
                    <span>Pathways</span>
                </div>
                <div>
                    <b>Nov 2026</b>
                    <span>Last updated</span>
                </div>
            </div>

            <form class="guide-search" method="get" action="careers.php">
                <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search career, subject, or skill">
                <select name="pathway">
                    <option value="">All pathways</option>
                    <?php foreach ($pathways as $p): ?>
                        <option value="<?= e($p) ?>" <?= $pathway === $p ? 'selected' : '' ?>><?= e($p) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">SEARCH</button>
                <?php if ($q !== '' || $pathway !== ''): ?>
                    <a class="guide-clear" href="careers.php">Clear</a>
                <?php endif; ?>
            </form>

            <div class="guide-quick">
                <?php foreach ($pathways as $p): ?>
                    <a class="guide-quick-pill" href="careers.php?pathway=<?= e($p) ?>"><?= e($p) ?></a>
                <?php endforeach; ?>
                <a class="guide-quick-pill" href="career-showcase.php">View cards</a>
                <a class="guide-quick-pill" href="career-toolkit.php">Guidance toolkit</a>
                <a class="guide-quick-pill" href="subject-combinations.php">Subject combinations</a>
            </div>

            <p class="guide-count">
                <?php if ($filteredTotal): ?>
                    Showing <?= $pageStart + 1 ?>&ndash;<?= min($pageStart + $perPage, $filteredTotal) ?>
                    of <?= $filteredTotal ?> careers
                <?php else: ?>
                    No careers found
                <?php endif; ?>
                <?php if ($q !== ''): ?>
                    for &ldquo;<?= e($q) ?>&rdquo;
                <?php endif; ?>
            </p>

            <p class="guide-note"><a href="schools.php">Browse schools and faculties &rarr;</a></p>
        </section>

        <?php if (!$careers): ?>
            <div class="guide-empty">
                <p>No careers matched your search.</p>
                <p>Try a different subject or <a href="careers.php">view all careers</a>.</p>
            </div>
        <?php else: ?>
            <section class="career-cards-section">
                <div class="career-cards-container">
                    <div class="showcase-grid career-cards-grid">
                        <?php
                        $accentCycle = ['purple', 'orange', 'teal'];
                        $pathwayIcons = [
                            'STEM' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M9 9h6M9 12h6M9 15h4"/></svg>',
                            'SOCIAL SCIENCES' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 4-6 8-6s8 2 8 6"/></svg>',
                            'ARTS & SPORTS' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8 12l3 3 5-6"/></svg>',
                        ];
                        ?>
                        <?php foreach (array_values($pageCareers) as $i => $c): ?>
                            <?php $pathway = (string)($c['pathway'] ?? ''); ?>
                            <?php $href = $c['slug'] ? 'career.php?slug=' . urlencode($c['slug']) : 'career.php?name=' . urlencode($c['career_name']); ?>
                            <?php $img = careerCardImage($c['career_name'], $c['slug']); ?>
                            <a class="showcase-card" href="<?= e($href) ?>">
                                <div class="showcase-card-img">
                                    <img src="<?= e($img) ?>" alt="Kenyan learners at school" loading="lazy" width="400" height="220">
                                </div>
                                <div class="showcase-card-body">
                                    <h2><?= e($c['career_name']) ?></h2>
                                    <div class="showcase-accent <?= e($accentCycle[$i % 3]) ?>"></div>
                                    <p class="showcase-desc"><?= e($c['summary']) ?></p>
                                    <div class="showcase-category">
                                        <?= $pathwayIcons[$pathway] ?? '' ?>
                                        <span><?= e($pathway) ?></span>
                                        <span class="career-type-badge">Full guide</span>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <?php if ($pages > 1): ?>
            <nav class="guide-pagination" aria-label="Career pages">
                <?php if ($page > 1): ?>
                    <a class="guide-quick-pill" href="<?= e($pageUrl($page - 1)) ?>">&larr; Previous</a>
                <?php endif; ?>
                <span class="guide-count">Page <?= $page ?> of <?= $pages ?></span>
                <?php if ($page < $pages): ?>
                    <a class="guide-quick-pill" href="<?= e($pageUrl($page + 1)) ?>">Next &rarr;</a>
                <?php endif; ?>
            </nav>
            <?php endif; ?>
        <?php endif; ?>

        <section class="guide-section">
            <h2>Students exploring careers</h2>
            <div class="student-gallery">
                <figure>
                    <img src="images/pexels-nairobi-35839372.jpg" alt="Kenyan learners researching careers together" loading="lazy" width="800" height="500">
                    <figcaption>Researching careers together</figcaption>
                </figure>
                <figure>
                    <img src="images/pexels-kisii-35994427.jpg" alt="Kenyan learners walking to school" loading="lazy" width="800" height="500">
                    <figcaption>Discovering new pathways</figcaption>
                </figure>
                <figure>
                    <img src="images/pexels-ladiwayne-18449719.jpg" alt="Kenyan learner smiling" loading="lazy" width="800" height="500">
                    <figcaption>Planning the future</figcaption>
                </figure>
            </div>
        </section>

        <div class="guide-cta">
            <a class="guide-btn guide-btn-primary" href="create.php">CREATE MY CAREER PROFILE</a>
            <a class="guide-btn guide-btn-outline" href="index.php">BACK TO HOME</a>
        </div>

        <p class="guide-disclaimer">
            Salary ranges are indicative gross monthly estimates. Actual pay depends on employer, county,
            qualifications, and experience.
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
