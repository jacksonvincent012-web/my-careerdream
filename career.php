<?php
header('Content-Type: text/html; charset=utf-8');
require 'db.php';
require 'helper.php';
require_once __DIR__ . '/career_catalog.php';

// Only visitors with a career profile (or a valid share link / staff session) may open this page.
$shareSlug = trim((string) ($_GET['s'] ?? ''));
if (!hasCareerProfileAccess($pdo, $shareSlug)) {
    header('Location: ' . BASE_URL . '/create.php');
    exit;
}

function tkNorm(string $value): string
{
    $value = mb_strtolower($value);
    $value = str_replace('&', ' and ', $value);
    $value = preg_replace('/[^a-z0-9]+/', ' ', $value);
    return trim((string)$value);
}

$slug = trim((string)($_GET['slug'] ?? ''));
$name = trim((string)($_GET['name'] ?? ''));

$stmt = $pdo->prepare('SELECT * FROM careers WHERE slug = ?');
$stmt->execute([$slug]);
$c = $stmt->fetch();

if (!$c && ($name !== '' || $slug !== '')) {
    $lookup = $name !== '' ? $name : $slug;
    $stmt = $pdo->prepare('SELECT * FROM careers WHERE career_name = ?');
    $stmt->execute([$lookup]);
    $c = $stmt->fetch();
}

/* Fallback: build a lightweight guide from the guidance toolkit for any toolkit career. */
if (!$c) {
    $lookupName = $name !== '' ? $name : $slug;
    if ($lookupName !== '') {
        $toolkit = require __DIR__ . '/career_toolkit_data.php';
        $comboSets = [
            require __DIR__ . '/stem_combinations_data.php',
            require __DIR__ . '/social_sciences_combinations_data.php',
            require __DIR__ . '/subject_combinations_data.php',
        ];

        $subjects = [];
        $pathways = [];
        $tracks = [];
        foreach (['stemLinkage', 'socialLinkage', 'artsLinkage', 'compulsory'] as $group) {
            foreach ($toolkit[$group] as $row) {
                foreach ($row['careers'] as $careerName) {
                    if (tkNorm($careerName) === tkNorm($lookupName)) {
                        $subjects[$row['subject']] = true;
                        $pathways[$row['track'] ?? ''] = true;
                    }
                }
            }
        }
        foreach (['stemTracks', 'socialTracks', 'artsTracks'] as $group) {
            foreach ($toolkit[$group] as $row) {
                foreach ($row['careers'] as $careerName) {
                    if (tkNorm($careerName) === tkNorm($lookupName)) {
                        foreach (preg_split('/,/', $row['subjects']) as $subject) {
                            $subjects[trim($subject)] = true;
                        }
                        $pathways[$row['track']] = true;
                        $tracks[$row['track']] = true;
                    }
                }
            }
        }

        $relatedCombos = [];
        foreach ($comboSets as $set) {
            foreach ($set['combinations'] as $row) {
                $comboSubjects = array_map('trim', explode(',', $row['subjects']));
                foreach ($comboSubjects as $subject) {
                    if (isset($subjects[$subject])) {
                        $relatedCombos[$row['code']] = $row;
                        break;
                    }
                }
            }
        }

        if ($subjects) {
            $c = [
                'career_name' => $lookupName,
                'slug' => null,
                'pathway' => implode(', ', array_filter(array_keys($pathways))),
                'summary' => 'Career from the career guidance toolkit.',
                'description' => null,
                'required_subjects' => implode(', ', array_keys($subjects)),
                'duties' => '',
                'skills' => '',
                'training' => '',
                'institutions' => '',
                'salary_range' => null,
                'demand' => null,
                '_toolkit' => true,
                '_subjects' => array_keys($subjects),
                '_tracks' => array_keys($tracks),
                '_combos' => $relatedCombos,
            ];

            require_once __DIR__ . '/toolkit_guide.php';
            $generated = toolkitGuide($lookupName);
            foreach ($generated as $field => $value) {
                if (strpos($field, '_') === 0 || empty($c[$field])) {
                    $c[$field] = $value;
                }
            }
        }
    }
}

if ($c) {
    if ($override = careerOverride($pdo, (string)$c['career_name'])) {
        $c = applyCareerOverride($c, $override);
    }
}

if (!$c) {
    http_response_code(404);
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Career not found | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
        <link rel="stylesheet" href="style.css?v=38">
    <link rel="stylesheet" href="mobile.css?v=2">
    </head>

    <body class="create-page guide-page">
        <main class="guide-wrap">
            <section class="guide-hero">
                <p class="guide-eyebrow">Career guide</p>
                <h2>Career not found</h2>
                <p>That career guide does not exist or the link is wrong.</p>
                <div class="guide-cta">
                    <a class="guide-btn guide-btn-primary" href="careers.php">VIEW ALL CAREERS</a>
                    <a class="guide-btn guide-btn-outline" href="index.php">BACK TO HOME</a>
                </div>
            </section>
        </main>
    </body>

    </html>
    <?php
    exit;
}

$duties = guideLines($c['duties'] ?? '');
$skills = guideLines($c['skills'] ?? '');
$training = guideLines($c['training'] ?? '');
$institutions = guideLines($c['institutions'] ?? '');
$subjects = guideChips($c['required_subjects'] ?? '');
$heroImage = !empty($c['image']) ? (string)$c['image'] : careerImage($c['slug'] ?: $c['career_name']);

$details = require __DIR__ . '/career_details.php';
$extra = !empty($c['slug']) ? ($details[$c['slug']] ?? []) : [];
$bodyLinks = require __DIR__ . '/body_links.php';
$progression = $extra['progression'] ?? [];
$updates = $extra['updates'] ?? [];
$achievements = $extra['achievements'] ?? [];
$bodies = $extra['bodies'] ?? [];
$relatedSlugs = $extra['related'] ?? [];
$related = [];

if ($relatedSlugs) {
    $in = implode(',', array_fill(0, count($relatedSlugs), '?'));
    $rs = $pdo->prepare("SELECT career_name, slug, pathway, summary FROM careers WHERE slug IN ($in) ORDER BY career_name");
    $rs->execute($relatedSlugs);
    $related = $rs->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="<?= e($c['summary']) ?>">
    <title><?= e($c['career_name']) ?> Career Guide | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=38">
</head>

<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Career guides for Kenyan learners</p>
    </header>

    <main class="guide-wrap">
        <section class="guide-hero">
            <a class="guide-back" href="careers.php">&larr; All careers</a>
            <img class="guide-hero-img" src="<?= e($heroImage) ?>" alt="<?= e($c['career_name']) ?> career photo" width="400" height="240">
            <span class="guide-badge"><?= e($c['pathway']) ?></span>
            <h2><?= e($c['career_name']) ?></h2>
            <p class="guide-summary"><?= e($c['summary']) ?></p>

            <div class="guide-meta">
                <?php if (!empty($c['salary_range'])): ?>
                    <div>
                        <b>Salary range</b>
                        <span><?= e($c['salary_range']) ?></span>
                    </div>
                <?php endif; ?>
                <?php if (!empty($c['demand'])): ?>
                    <div>
                        <b>Demand in Kenya</b>
                        <span><?= e($c['demand']) ?></span>
                    </div>
                <?php endif; ?>
                <div>
                    <b>Pathway</b>
                    <span><?= e($c['pathway']) ?></span>
                </div>
                <div>
                    <b>Guide updated</b>
                    <span><?php if (!empty($c['_edited'])): ?><?= !empty($c['_updated_at']) ? 'Edited ' . e(date('M Y', strtotime($c['_updated_at']))) : 'Edited by admin' ?><?php else: ?><?= empty($c['_toolkit']) ? 'November 2026' : 'Guidance toolkit' ?><?php endif; ?></span>
                </div>
            </div>
        </section>

        <section class="guide-section">
            <h2>Overview</h2>
            <p><?= nl2br(e($c['description'])) ?></p>
        </section>

        <?php if ($duties): ?>
            <section class="guide-section">
                <h2>What you will do</h2>
                <ul class="guide-list">
                    <?php foreach ($duties as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <?php if ($subjects): ?>
            <section class="guide-section">
                <h2>Required subjects</h2>
                <div class="guide-chips">
                    <?php foreach ($subjects as $item): ?>
                        <span class="skill-chip">
                            <a href="careers.php?q=<?= urlencode($item) ?>"><?= e($item) ?></a>
                            <a class="skill-learn" href="https://www.coursera.org/search?query=<?= urlencode($item) ?>" target="_blank" rel="noopener noreferrer" title="Learn <?= e($item) ?>">&#8599;</a>
                        </span>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if ($skills): ?>
            <section class="guide-section">
                <h2>Skills that matter</h2>
                <div class="guide-chips">
                    <?php foreach ($skills as $item): ?>
                        <span class="skill-chip">
                            <a href="careers.php?q=<?= urlencode($item) ?>"><?= e($item) ?></a>
                            <a class="skill-learn" href="https://www.coursera.org/search?query=<?= urlencode($item) ?>" target="_blank" rel="noopener noreferrer" title="Learn <?= e($item) ?>">&#8599;</a>
                        </span>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if ($training): ?>
            <section class="guide-section">
                <h2>Training pathway</h2>
                <ul class="guide-list">
                    <?php foreach ($training as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <?php if ($institutions): ?>
            <section class="guide-section">
                <h2>Where to study in Kenya</h2>
                <ul class="guide-list">
                    <?php foreach ($institutions as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <?php if ($progression): ?>
            <section class="guide-section">
                <h2>Career progression</h2>
                <ol class="guide-steps">
                    <?php foreach ($progression as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ol>
            </section>
        <?php endif; ?>

        <?php if ($updates): ?>
            <section class="guide-section">
                <h2>Current updates</h2>
                <ul class="guide-list">
                    <?php foreach ($updates as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <?php if ($achievements): ?>
            <section class="guide-section">
                <h2>Achievements in Kenya</h2>
                <ul class="guide-list">
                    <?php foreach ($achievements as $item): ?>
                        <li><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <?php if ($bodies): ?>
            <section class="guide-section">
                <h2>Stay updated</h2>
                <p>Follow these bodies and networks for news, standards, and opportunities.</p>
                <div class="guide-chips">
                    <?php foreach ($bodies as $item): ?>
                        <?php $url = $bodyLinks[$item] ?? null; ?>
                        <?php if ($url): ?>
                            <a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer"><?= e($item) ?></a>
                        <?php else: ?>
                            <span><?= e($item) ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if ($related): ?>
            <section class="guide-section">
                <h2>Related careers</h2>
                <div class="guide-related">
                    <?php foreach ($related as $item): ?>
                        <a href="career.php?slug=<?= e($item['slug']) ?>">
                            <b><?= e($item['career_name']) ?></b>
                            <span><?= e($item['pathway']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if (!empty($c['_toolkit'])): ?>
            <section class="guide-section">
                <h2>Where this career appears</h2>
                <p>This career is named in the career guidance toolkit. It is reached through the following subjects:</p>
                <p class="hint">This guide is generated from the career guidance toolkit to give a general overview. Confirm exact entry requirements with the college or university you choose.</p>
                <div class="guide-chips">
                    <?php foreach ($c['_subjects'] as $subject): ?>
                        <span class="skill-chip"><?= e($subject) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php if (!empty($c['_tracks'])): ?>
                    <p style="margin-top:12px"><strong>Tracks:</strong> <?= e(implode(', ', $c['_tracks'])) ?></p>
                <?php endif; ?>
                <?php if (!empty($c['_combos'])): ?>
                    <h3 style="margin-top:16px;color:var(--primary)">Subject combinations that include it</h3>
                    <div class="guide-chips">
                        <?php foreach ($c['_combos'] as $combo): ?>
                            <a class="skill-chip" href="combination.php?code=<?= e($combo['code']) ?>"><?= e($combo['code']) ?></a>
                        <?php endforeach; ?>
                    </div>
                    <p class="guide-note"><a href="subject-combinations.php">Browse all subject combinations &rarr;</a></p>
                <?php endif; ?>
            </section>
            <section class="guide-section">
                <h2>Next step</h2>
                <p>If this career fits you, explore the toolkit and create your career profile.</p>
                <div class="guide-cta">
                    <a class="guide-btn guide-btn-primary" href="career-toolkit.php">READ THE TOOLKIT</a>
                    <a class="guide-btn guide-btn-outline" href="subject-combinations.php">VIEW COMBINATIONS</a>
                    <a class="guide-btn guide-btn-outline" href="create.php">CREATE MY PROFILE</a>
                </div>
            </section>
        <?php else: ?>
        <section class="guide-section">
            <h2>Next step</h2>
            <p>If this career fits you, create a career profile and generate your digital career card.</p>
            <div class="guide-cta">
                <a class="guide-btn guide-btn-primary" href="create.php">CREATE MY CAREER PROFILE</a>
                <a class="guide-btn guide-btn-outline" href="careers.php">EXPLORE MORE CAREERS</a>
            </div>
        </section>
        <?php endif; ?>

        <p class="guide-disclaimer">
            Salary ranges are indicative gross monthly estimates. Actual pay depends on employer, county,
            qualifications, and experience. Training details should be confirmed with the institution.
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
