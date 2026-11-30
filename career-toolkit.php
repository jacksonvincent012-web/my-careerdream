<?php
header('Content-Type: text/html; charset=utf-8');
require 'db.php';
require 'helper.php';

$data = require __DIR__ . '/career_toolkit_data.php';

function tkTable(array $headers, array $rows, callable $renderRow, string $class = ''): string
{
    $html = '<div class="tk-scroll"><table class="tk-table' . ($class !== '' ? ' ' . $class : '') . '"><thead><tr>';
    foreach ($headers as $head) {
        $html .= '<th>' . e($head) . '</th>';
    }
    $html .= '</tr></thead><tbody>';
    foreach ($rows as $row) {
        $html .= $renderRow($row);
    }
    return $html . '</tbody></table></div>';
}

function tkChips(array $items): string
{
    $html = '<div class="tk-chips">';
    foreach ($items as $item) {
        $html .= '<span class="tk-chip">' . e($item) . '</span>';
    }
    return $html . '</div>';
}

/* Map site career guides to their links, for the toolkit directory. */
$guideMap = [];
foreach ($pdo->query('SELECT slug, career_name FROM careers') as $guide) {
    $guideMap[mb_strtolower(trim($guide['career_name']))] = $guide['slug'];
}

$directory = [];
$directorySources = [
    'stemLinkage' => 'STEM',
    'socialLinkage' => 'Social Sciences',
    'artsLinkage' => 'Arts & Sports Science',
    'compulsory' => 'Compulsory subjects',
    'stemTracks' => 'STEM',
    'socialTracks' => 'Social Sciences',
    'artsTracks' => 'Arts & Sports Science',
];
foreach ($directorySources as $key => $source) {
    foreach ($data[$key] as $row) {
        foreach ($row['careers'] as $career) {
            $name = trim($career);
            if ($name === '') {
                continue;
            }
            $directory[$name][] = $source;
        }
    }
}
ksort($directory, SORT_NATURAL | SORT_FLAG_CASE);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Career guidance toolkit for Kenyan learners: education pathways, subject combinations, subject-to-career links, and career assessment.">
    <title>Career Guidance Toolkit | My Career Dream</title>
    <link rel="stylesheet" href="style.css?v=31">
    <link rel="stylesheet" href="toolkit.css?v=28">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Career guidance toolkit</p>
    </header>

    <main class="guide-wrap">
        <section class="guide-hero guide-hero--bold tk-hero">
            <div class="tk-hero-copy">
            <p class="guide-eyebrow">Based on the KEMI toolkit</p>
            <h2>From your interests to a career path.</h2>
            <p class="guide-summary">
                Follow the 11 steps from early learning to career assessment. See which subjects open which doors,
                how the three senior school pathways work, and how to choose a combination that fits your future.
            </p>

            <div class="guide-stats">
                <div><b>11</b><span>Guidance steps</span></div>
                <div><b>3</b><span>Senior pathways</span></div>
                <div><b><?= count($directory) ?></b><span>Careers mapped</span></div>
            </div>

            <nav class="tk-jump" aria-label="Toolkit sections">
                <a href="#journey">Your journey</a>
                <a href="#pathways">Pathways</a>
                <a href="#subjects">Subjects &amp; careers</a>
                <a href="#assessment">Assessment</a>
                <a href="#directory">Career directory</a>
            </nav>

                <p class="guide-note"><a href="careers.php">Browse full career guides &rarr;</a></p>

                <div class="guide-cta">
                    <a class="guide-btn guide-btn-primary" href="create.php">CREATE MY CAREER PROFILE &rarr;</a>
                </div>
            </div>

            <div class="tk-image-banner">
                <img src="images/hero-home.jpg" alt="Career guidance for Kenyan learners" loading="lazy">
            </div>
        </section>

        <section id="journey" class="guide-section">
            <h2>1 &amp; 2 &middot; Your journey so far</h2>

            <h3 class="tk-sub">Step 1 &mdash; <?= e($data['steps'][1]['title']) ?></h3>
            <p><?= e($data['steps'][1]['summary']) ?></p>
            <?= tkTable(
                ['Area', 'Pre-primary (PP1ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦ÃƒÂ¢Ã¢â€šÂ¬Ã…â€œPP2)', 'Lower primary (Grade 1ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦ÃƒÂ¢Ã¢â€šÂ¬Ã…â€œ3)', 'Upper primary (Grade 4ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦ÃƒÂ¢Ã¢â€šÂ¬Ã…â€œ6)'],
                $data['primary'],
                fn($r) => '<tr><th scope="row">' . e($r['area']) . '</th>'
                    . '<td>' . nl2br(e($r['pre'])) . '</td>'
                    . '<td>' . nl2br(e($r['lower'])) . '</td>'
                    . '<td>' . nl2br(e($r['upper'])) . '</td></tr>'
            ) ?>

            <h3 class="tk-sub">Step 2 &mdash; <?= e($data['steps'][2]['title']) ?></h3>
            <p><?= e($data['steps'][2]['summary']) ?></p>
            <?= tkTable(
                ['Junior school learning area (Grade 7ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦ÃƒÂ¢Ã¢â€šÂ¬Ã…â€œ9)', 'Senior school subjects (Grade 10ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã†â€™Ãƒâ€šÃ‚Â¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡Ãƒâ€šÃ‚Â¬ÃƒÆ’Ã¢â‚¬Â¦ÃƒÂ¢Ã¢â€šÂ¬Ã…â€œ12)'],
                $data['junior'],
                fn($r) => '<tr><th scope="row">' . e($r['area']) . '</th><td>' . e($r['senior']) . '</td></tr>'
            ) ?>
            <p class="tk-source-note">Kenya Primary Education Equity in Learning programme (KPEEL).</p>
        </section>

        <section id="pathways" class="guide-section">
            <h2>3 &amp; 4 &middot; Senior school pathways</h2>

            <div class="tk-pathways">
                <?php foreach ($data['pathways'] as $pathway): ?>
                    <article class="tk-pathway">
                        <h3><?= e($pathway['name']) ?></h3>
                        <p><?= e($pathway['focus']) ?></p>
                        <p class="tk-pathway-careers"><?= e($pathway['careers']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>


            <div class="tk-callout">
                <strong>Policy guidance</strong>
                <ul>
                    <?php foreach ($data['policy'] as $policy): ?>
                        <li><?= e($policy) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <h3 class="tk-sub">Subject selection rules</h3>
            <?= tkTable(
                ['Rule', 'Explanation'],
                $data['selectionRules'],
                fn($r) => '<tr><th scope="row">' . e($r['rule']) . '</th><td>' . e($r['explanation']) . '</td></tr>'
            ) ?>

            <h3 class="tk-sub">Step 4 &mdash; Choose your senior school pathway</h3>
            <p>
                The STEM pathway has three tracks &mdash; Pure Sciences, Applied Sciences and Technical Studies.
                Each track has subjects that develop scientific, technological, creative and practical problem-solving
                skills. Choose subjects that match your interests, abilities and career aspirations.
            </p>
            <?= tkTable(
                ['STEM track', 'Subjects available', 'What learners study', 'Career options'],
                $data['stemTracks'],
                fn($r) => '<tr><th scope="row">' . e($r['track']) . '</th>'
                    . '<td>' . e($r['subjects']) . '</td>'
                    . '<td>' . e($r['study']) . '</td>'
                    . '<td>' . tkChips($r['careers']) . '</td></tr>'
            ) ?>
        </section>

        <section id="subjects" class="guide-section">
            <h2>5&ndash;10 &middot; Subjects to possible careers</h2>
            <p>Search a subject or career, or filter by pathway to see the links that matter to you.</p>

            <div class="tk-filters">
                <input type="search" id="tkSearch" placeholder="Search subject or career (e.g. Biology, Engineer)" aria-label="Search subjects and careers">
                <div class="tk-filter-buttons" role="group" aria-label="Filter by pathway">
                    <button type="button" class="tk-filter-btn is-active" data-tk-filter="all">All</button>
                    <button type="button" class="tk-filter-btn" data-tk-filter="STEM">STEM</button>
                    <button type="button" class="tk-filter-btn" data-tk-filter="Social Sciences">Social Sciences</button>
                    <button type="button" class="tk-filter-btn" data-tk-filter="Arts &amp; Sports Science">Arts &amp; Sports Science</button>
                    <button type="button" class="tk-filter-btn" data-tk-filter="Compulsory subjects">Compulsory</button>
                </div>
                <span class="tk-count" id="tkCount" aria-live="polite"></span>
            </div>

            <div data-tk-group="STEM">
                <h3 class="tk-sub">Step 5 &mdash; Linkage of STEM subjects to possible careers</h3>
                <?= tkTable(
                    ['STEM track', 'STEM subject', 'Sample of content areas', 'Possible careers'],
                    $data['stemLinkage'],
                    fn($r) => '<tr><td>' . e($r['track']) . '</td><th scope="row">' . e($r['subject']) . '</th>'
                        . '<td>' . e($r['content']) . '</td><td>' . tkChips($r['careers']) . '</td></tr>'
                ) ?>
            </div>

            <div data-tk-group="Social Sciences">
                <h3 class="tk-sub">Step 6 &mdash; Social Sciences: choose your subject combination</h3>
                <?= tkTable(
                    ['Track', 'Subjects available', 'What learners study', 'Career options'],
                    $data['socialTracks'],
                    fn($r) => '<tr><td>' . e($r['track']) . '</td><th scope="row">' . e($r['subjects']) . '</th>'
                        . '<td>' . e($r['study']) . '</td><td>' . tkChips($r['careers']) . '</td></tr>'
                ) ?>

                <h3 class="tk-sub">Step 7 &mdash; Linkage of Social Sciences subjects to possible careers</h3>
                <?= tkTable(
                    ['Track', 'Subject', 'Sample of content areas', 'Possible careers'],
                    $data['socialLinkage'],
                    fn($r) => '<tr><td>' . e($r['track']) . '</td><th scope="row">' . e($r['subject']) . '</th>'
                        . '<td>' . e($r['content']) . '</td><td>' . tkChips($r['careers']) . '</td></tr>'
                ) ?>
            </div>

            <div data-tk-group="Arts &amp; Sports Science">
                <h3 class="tk-sub">Step 8 &mdash; Arts &amp; Sports Science: choose your subject combination</h3>
                <?= tkTable(
                    ['Track', 'Subjects available', 'What learners study', 'Career options'],
                    $data['artsTracks'],
                    fn($r) => '<tr><td>' . e($r['track']) . '</td><th scope="row">' . e($r['subjects']) . '</th>'
                        . '<td>' . e($r['study']) . '</td><td>' . tkChips($r['careers']) . '</td></tr>'
                ) ?>

                <h3 class="tk-sub">Step 9 &mdash; Linkage of Arts &amp; Sports Science subjects to possible careers</h3>
                <?= tkTable(
                    ['Track', 'Subject', 'Sample of content areas', 'Possible careers'],
                    $data['artsLinkage'],
                    fn($r) => '<tr><td>' . e($r['track']) . '</td><th scope="row">' . e($r['subject']) . '</th>'
                        . '<td>' . e($r['content']) . '</td><td>' . tkChips($r['careers']) . '</td></tr>'
                ) ?>
            </div>

            <div data-tk-group="Compulsory subjects">
                <h3 class="tk-sub">Step 10 &mdash; Linkage of compulsory subjects to possible careers</h3>
                <?= tkTable(
                    ['Subject', 'Sample of content areas', 'Possible career'],
                    $data['compulsory'],
                    fn($r) => '<tr><th scope="row">' . e($r['subject']) . '</th>'
                        . '<td>' . e($r['content']) . '</td><td>' . tkChips($r['careers']) . '</td></tr>'
                ) ?>
                <div class="tk-callout tk-callout-note"><strong>Note</strong><p><?= e($data['note']) ?></p></div>
            </div>
        </section>

        <section id="assessment" class="guide-section">
            <h2>11 &middot; Career assessment</h2>
            <p>Use these six dimensions to understand yourself before choosing subjects or a career.</p>
            <?= tkTable(
                ['Assessment dimension', 'Description of dimensions'],
                $data['assessment'],
                fn($r) => '<tr><th scope="row">' . e($r['dimension']) . '</th><td>' . e($r['description']) . '</td></tr>'
            ) ?>
        </section>

        <section id="directory" class="guide-section">
            <h2>Career directory from the toolkit</h2>
            <p>
                Every career named in the toolkit, in one searchable list. Careers with a full guide on this site
                are linked to their guide.
            </p>
            <input type="search" id="tkDirectorySearch" placeholder="Search the career directory" aria-label="Search the career directory">
            <div class="tk-directory" id="tkDirectory">
                <?php foreach ($directory as $name => $sources): ?>
                    <?php
                    $key = mb_strtolower(trim($name));
                    $slug = $guideMap[$key] ?? null;
                    ?>
                    <div class="tk-directory-item">
                        <?php if ($slug): ?>
                            <a href="career.php?slug=<?= e($slug) ?>"><?= e($name) ?> <span aria-hidden="true">&rarr;</span></a>
                        <?php else: ?>
                            <span><?= e($name) ?></span>
                        <?php endif; ?>
                        <small><?= e(implode(' ÃƒÆ’Ã†â€™Ãƒâ€ Ã¢â‚¬â„¢ÃƒÆ’Ã‚Â¢ÃƒÂ¢Ã¢â‚¬Å¡Ã‚Â¬Ãƒâ€¦Ã‚Â¡ÃƒÆ’Ã†â€™ÃƒÂ¢Ã¢â€šÂ¬Ã…Â¡ÃƒÆ’Ã¢â‚¬Å¡Ãƒâ€šÃ‚Â· ', array_unique($sources))) ?></small>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="guide-section">
            <h2>Put it into practice</h2>
            <div class="tk-actions">
                <a class="guide-btn guide-btn-primary" href="create.php">CREATE MY CAREER PROFILE</a>
                <a class="guide-btn guide-btn-outline" href="quiz.php">TAKE THE CAREER QUIZ</a>
                <a class="guide-btn guide-btn-outline" href="career-map.php">EXPLORE THE PATHWAY MAP</a>
                <a class="guide-btn guide-btn-outline" href="careers.php">READ CAREER GUIDES</a>
            </div>
        </section>

        <div class="guide-cta">
            <a class="guide-btn guide-btn-primary" href="index.php">BACK TO HOME</a>
        </div>

        <p class="guide-disclaimer">
            Source: <?= e($data['source']['title']) ?> &mdash; <?= e($data['source']['author']) ?>,
            with <?= e($data['source']['partner']) ?>. For more information:
            <a href="<?= e($data['source']['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($data['source']['url']) ?></a>.
        </p>
    </main>

    <footer class="guide-footer">My Future. My Choice. My Journey.</footer>

    <script>
        (function () {
            var search = document.getElementById('tkSearch');
            var count = document.getElementById('tkCount');
            var groups = Array.prototype.slice.call(document.querySelectorAll('[data-tk-group]'));
            var buttons = Array.prototype.slice.call(document.querySelectorAll('[data-tk-filter]'));
            var active = 'all';

            function apply() {
                var q = search.value.trim().toLowerCase();
                var shown = 0;
                groups.forEach(function (group) {
                    var groupMatches = active === 'all' || group.getAttribute('data-tk-group') === active;
                    group.classList.toggle('tk-hidden', !groupMatches);
                    var rows = Array.prototype.slice.call(group.querySelectorAll('tbody tr'));
                    rows.forEach(function (row) {
                        var hit = groupMatches && (!q || row.textContent.toLowerCase().indexOf(q) !== -1);
                        row.classList.toggle('tk-hidden', !hit);
                    });
                    if (groupMatches) {
                        shown += rows.filter(function (row) { return !row.classList.contains('tk-hidden'); }).length;
                    }
                });
                count.textContent = shown + (shown === 1 ? ' matching row' : ' matching rows');
            }

            search.addEventListener('input', apply);
            buttons.forEach(function (button) {
                button.addEventListener('click', function () {
                    active = button.getAttribute('data-tk-filter');
                    buttons.forEach(function (b) { b.classList.toggle('is-active', b === button); });
                    apply();
                });
            });
            apply();

            var directorySearch = document.getElementById('tkDirectorySearch');
            var items = Array.prototype.slice.call(document.querySelectorAll('.tk-directory-item'));
            directorySearch.addEventListener('input', function () {
                var q = directorySearch.value.trim().toLowerCase();
                items.forEach(function (item) {
                    item.classList.toggle('tk-hidden', q !== '' && item.textContent.toLowerCase().indexOf(q) === -1);
                });
            });
        })();
    </script>
</body>

</html>
