<?php
header('Content-Type: text/html; charset=utf-8');
require 'db.php';
require 'helper.php';
require_once __DIR__ . '/analytics.php';
trackVisit();

// Only visitors with a career profile (or a valid share link / staff session) may open the combinations.
$shareSlug = trim((string) ($_GET['s'] ?? ''));
if (!hasCareerProfileAccess($pdo, $shareSlug)) {
    header('Location: ' . BASE_URL . '/create.php');
    exit;
}

$arts = require __DIR__ . '/subject_combinations_data.php';
$stem = require __DIR__ . '/stem_combinations_data.php';
$social = require __DIR__ . '/social_sciences_combinations_data.php';

$pathwaySets = [
    'STEM' => $stem,
    'Social Sciences' => $social,
    'Arts & Sports Science' => $arts,
];

$rows = [];
$pathwayCounts = [];
$tracks = [];
foreach ($pathwaySets as $pathway => $set) {
    $pathwayCounts[$pathway] = count($set['combinations']);
    foreach ($set['combinations'] as $row) {
        $rows[] = [
            'code' => $row['code'],
            'subjects' => $row['subjects'],
            'track' => $row['track'],
            'pathway' => $pathway,
        ];
        $tracks[$row['track']] = true;
    }
}
ksort($tracks);

$quickSubjects = [
    'Biology', 'Chemistry', 'Physics', 'Agriculture', 'Computer Studies', 'Business Studies',
    'Geography', 'History & Citizenship', 'Fine Arts', 'Music & Dance', 'Theatre & Film',
    'Sports & Recreation', 'Literature in English', 'Fasihi ya Kiswahili', 'Sign Language skills',
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Explore subject combinations for the STEM, Social Sciences, and Arts & Sports Science pathways.">
    <title>Subject Combinations | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=38">
    <link rel="stylesheet" href="toolkit.css?v=28">
    <link rel="stylesheet" href="combinations.css?v=28">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Senior school subject combinations</p>
    </header>

    <main class="guide-wrap">
        <section class="guide-hero guide-hero--bold">
            <p class="guide-eyebrow">Choose your combination</p>
            <h2>Find the combination that fits your path.</h2>
            <p class="guide-summary">
                Each senior school pathway offers subject combinations built around its tracks. Review the options,
                filter by pathway or track, and choose 1 or 2 combinations that match your interests, abilities and
                career aspirations.
            </p>

            <div class="guide-stats">
                <div><b><?= count($rows) ?></b><span>Combinations</span></div>
                <div><b><?= count($pathwaySets) ?></b><span>Pathways</span></div>
                <div><b><?= count($tracks) ?></b><span>Tracks</span></div>
            </div>

            <p class="guide-note"><a href="career-toolkit.php">Read the full career guidance toolkit &rarr;</a></p>
        </section>

        <section class="guide-section">
            <h2>Available subject combinations</h2>
            <p>
                Source: Mr. Kinyanjui. Which combination(s) do you want to pursue? Choose 1 or 2.
            </p>

            <div class="tk-filters">
                <input type="search" id="comboSearch" placeholder="Search subject or code (e.g. Biology, ST2007)" aria-label="Search subject combinations">

                <div class="tk-filter-buttons" role="group" aria-label="Filter by pathway">
                    <button type="button" class="tk-filter-btn is-active" data-combo-pathway="all">All pathways</button>
                    <?php foreach ($pathwaySets as $pathway => $set): ?>
                        <button type="button" class="tk-filter-btn" data-combo-pathway="<?= e($pathway) ?>">
                            <?= e($pathway) ?> (<?= $pathwayCounts[$pathway] ?>)
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="tk-filter-buttons" role="group" aria-label="Filter by track">
                    <button type="button" class="tk-filter-btn is-active" data-combo-track="all">All tracks</button>
                    <?php foreach ($tracks as $track => $_): ?>
                        <button type="button" class="tk-filter-btn" data-combo-track="<?= e($track) ?>"><?= e($track) ?></button>
                    <?php endforeach; ?>
                </div>

                <div class="combo-quick" role="group" aria-label="Filter by subject">
                    <?php foreach ($quickSubjects as $subject): ?>
                        <button type="button" class="combo-chip" data-combo-subject="<?= e($subject) ?>"><?= e($subject) ?></button>
                    <?php endforeach; ?>
                </div>
                <span class="tk-count" id="comboCount" aria-live="polite"></span>
            </div>

            <div class="tk-scroll">
                <table class="tk-table combo-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Subject combination</th>
                            <th>Pathway</th>
                            <th>Track</th>
                            <th>Careers</th>
                        </tr>
                    </thead>
                    <tbody id="comboRows">
                        <?php foreach ($rows as $row): ?>
                            <?php $searchText = $row['code'] . ' ' . $row['subjects'] . ' ' . $row['pathway'] . ' ' . $row['track']; ?>
                            <tr data-combo-pathway="<?= e($row['pathway']) ?>" data-combo-track="<?= e($row['track']) ?>" data-combo-search="<?= e(mb_strtolower($searchText)) ?>">
                                <td class="combo-code"><?= e($row['code']) ?></td>
                                <th scope="row"><a class="combo-link" href="combination.php?code=<?= e($row['code']) ?>"><?= e($row['subjects']) ?></a></th>
                                <td><?= e($row['pathway']) ?></td>
                                <td><span class="combo-track"><?= e($row['track']) ?></span></td>
                                <td><a class="combo-view" href="combination.php?code=<?= e($row['code']) ?>">View careers &rarr;</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="guide-section">
            <h2>How to choose a combination</h2>
            <p>Follow these five steps, then check that the combination works for you and your school.</p>

            <div class="combo-steps">
                <div class="combo-step"><b>1</b><strong>Know the learner</strong><span>Interests, abilities, values and competencies.</span></div>
                <div class="combo-step"><b>2</b><strong>Identify the pathway</strong><span>STEM, Social Sciences or Arts &amp; Sports Science.</span></div>
                <div class="combo-step"><b>3</b><strong>Narrow to a track</strong><span>Match strengths to the track's anchor subjects.</span></div>
                <div class="combo-step"><b>4</b><strong>Shortlist combinations</strong><span>Choose 2&ndash;3 options with your teacher or parent.</span></div>
                <div class="combo-step"><b>5</b><strong>Check availability</strong><span>Confirm your school offers the combination.</span></div>
            </div>

            <h3 class="tk-sub">Anatomy of a combination</h3>
            <div class="combo-anatomy">
                <div><b>Anchor subject</b><p>Defines the track &mdash; the subject at the heart of the combination.</p></div>
                <div><b>Supporting subject</b><p>Deepens the foundation the anchor subject depends on.</p></div>
                <div><b>Complementary subject</b><p>Broadens your options with another perspective or skill.</p></div>
            </div>

            <div class="tk-callout">
                <strong>Key messages</strong>
                <ul>
                    <li>Three pathways, seven tracks and hundreds of combinations &mdash; one simple logic: anchor, support, complement.</li>
                    <li>Every track leads to a cluster of careers, not a single job. Combinations narrow direction; they do not close doors.</li>
                    <li>There is no hierarchy of pathways. Technical, creative and sporting careers deserve equal championing.</li>
                    <li>The learner leads and the teacher guides. Choices belong to the learner and their family.</li>
                </ul>
            </div>
        </section>



        <div class="guide-cta">
            <a class="guide-btn guide-btn-primary" href="index.php">BACK TO HOME</a>
        </div>

        <p class="guide-disclaimer">
            Sources: STEM Subject Combinations, Social Sciences Combinations and Subject Combinations (Arts &amp;
            Sports Science) &mdash; Mr. Kinyanjui.
        </p>
    </main>

    <footer class="guide-footer">My Future. My Choice. My Journey.</footer>

    <script>
        (function () {
            var search = document.getElementById('comboSearch');
            var count = document.getElementById('comboCount');
            var pathwayButtons = Array.prototype.slice.call(document.querySelectorAll('[data-combo-pathway].tk-filter-btn'));
            var trackButtons = Array.prototype.slice.call(document.querySelectorAll('[data-combo-track].tk-filter-btn'));
            var subjectButtons = Array.prototype.slice.call(document.querySelectorAll('[data-combo-subject]'));
            var rows = Array.prototype.slice.call(document.querySelectorAll('#comboRows tr'));
            var activePathway = 'all';
            var activeTrack = 'all';
            var activeSubject = '';

            function apply() {
                var q = search.value.trim().toLowerCase();
                var shown = 0;
                var availableTracks = {};

                rows.forEach(function (row) {
                    var pathway = row.getAttribute('data-combo-pathway');
                    var track = row.getAttribute('data-combo-track');
                    var text = (row.getAttribute('data-combo-search') || row.textContent).toLowerCase();
                    var pathwayOk = activePathway === 'all' || pathway === activePathway;
                    if (pathwayOk) availableTracks[track] = true;
                    var trackOk = activeTrack === 'all' || track === activeTrack;
                    var subjectOk = activeSubject === '' || text.indexOf(activeSubject.toLowerCase()) !== -1;
                    var searchOk = q === '' || text.indexOf(q) !== -1;
                    var visible = pathwayOk && trackOk && subjectOk && searchOk;
                    row.classList.toggle('tk-hidden', !visible);
                    if (visible) shown++;
                });

                trackButtons.forEach(function (button) {
                    var track = button.getAttribute('data-combo-track');
                    var usable = track === 'all' || !!availableTracks[track];
                    button.classList.toggle('tk-hidden', !usable);
                    button.classList.toggle('is-active', track === activeTrack);
                });
                subjectButtons.forEach(function (button) {
                    button.classList.toggle('is-active', button.getAttribute('data-combo-subject') === activeSubject);
                });
                count.textContent = shown + (shown === 1 ? ' combination' : ' combinations');
            }

            search.addEventListener('input', apply);
            pathwayButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    activePathway = button.getAttribute('data-combo-pathway');
                    pathwayButtons.forEach(function (b) { b.classList.toggle('is-active', b === button); });
                    activeTrack = 'all';
                    apply();
                });
            });
            trackButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    activeTrack = button.getAttribute('data-combo-track');
                    apply();
                });
            });
            subjectButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    var value = button.getAttribute('data-combo-subject');
                    activeSubject = activeSubject === value ? '' : value;
                    apply();
                });
            });
            apply();
        })();
    </script>
</body>

</html>
