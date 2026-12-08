<?php
header('Content-Type: text/html; charset=utf-8');
require 'db.php';
require 'helper.php';

// Only visitors with a career profile (or a valid share link / staff session) may open a combination.
$shareSlug = trim((string) ($_GET['s'] ?? ''));
if (!hasCareerProfileAccess($pdo, $shareSlug)) {
    header('Location: ' . BASE_URL . '/create.php');
    exit;
}

$code = strtoupper(trim((string)($_GET['code'] ?? '')));

$sets = [
    'STEM' => require __DIR__ . '/stem_combinations_data.php',
    'Social Sciences' => require __DIR__ . '/social_sciences_combinations_data.php',
    'Arts & Sports Science' => require __DIR__ . '/subject_combinations_data.php',
];

$combo = null;
foreach ($sets as $pathway => $set) {
    foreach ($set['combinations'] as $row) {
        if ($row['code'] === $code) {
            $combo = $row + ['pathway' => $pathway];
            break 2;
        }
    }
}

if (!$combo) {
    http_response_code(404);
}

function tkNorm(string $value): string
{
    $value = mb_strtolower($value);
    $value = str_replace('&', ' and ', $value);
    $value = preg_replace('/[^a-z0-9]+/', ' ', $value);
    return trim((string)$value);
}

$aliases = [
    'wood work' => 'woodwork',
    'metal work' => 'metalwork',
    'marine and fisheries' => 'marine and fisheries technology',
    'building and construction' => 'building construction',
    'mandarine chinese' => 'mandarin chinese',
    'sign language skills' => 'sign language sl',
    'indigenous language' => 'indigenous languages',
    'sports' => 'sports science',
    'languages and literature' => 'language and literature',
];

function tkLookupKey(string $value, array $aliases): string
{
    $key = tkNorm($value);
    return $aliases[$key] ?? $key;
}

/* Build subject -> careers map from the toolkit tables. */
$toolkit = require __DIR__ . '/career_toolkit_data.php';
$subjectCareers = [];
$trackCareers = [];

function tkAddCareers(array &$map, string $subjects, array $careers, array $aliases): void
{
    foreach (preg_split('/,|;/', $subjects) as $subject) {
        $key = tkLookupKey(trim($subject), $aliases);
        if ($key === '') {
            continue;
        }
        foreach ($careers as $career) {
            $map[$key][$career] = true;
        }
    }
}

foreach (['stemLinkage', 'socialLinkage', 'artsLinkage'] as $group) {
    foreach ($toolkit[$group] as $row) {
        tkAddCareers($subjectCareers, $row['subject'], $row['careers'], $aliases);
    }
}
foreach ($toolkit['compulsory'] as $row) {
    tkAddCareers($subjectCareers, $row['subject'], $row['careers'], $aliases);
}
foreach (['stemTracks', 'socialTracks', 'artsTracks'] as $group) {
    foreach ($toolkit[$group] as $row) {
        tkAddCareers($subjectCareers, $row['subjects'], $row['careers'], $aliases);
        $trackCareers[tkLookupKey($row['track'], $aliases)] = $row['careers'];
    }
}

/* Map live career guides so career names can link to their full guide. */
$guideMap = [];
foreach ($pdo->query('SELECT slug, career_name FROM careers') as $guide) {
    $guideMap[mb_strtolower(trim($guide['career_name']))] = $guide['slug'];
}

function tkCareerLinks(array $careers, array $guideMap): string
{
    $careers = array_keys($careers);
    sort($careers, SORT_NATURAL | SORT_FLAG_CASE);
    $html = '<div class="tk-chips">';
    foreach ($careers as $career) {
        $key = mb_strtolower(trim($career));
        if (isset($guideMap[$key])) {
            $html .= '<a class="tk-chip tk-chip-link" href="career.php?slug=' . e($guideMap[$key]) . '">' . e($career) . ' <span aria-hidden="true">&rarr;</span></a>';
        } else {
            $html .= '<a class="tk-chip tk-chip-link" href="career.php?name=' . e(rawurlencode($career)) . '">' . e($career) . ' <span aria-hidden="true">&rarr;</span></a>';
        }
    }
    return $html . '</div>';
}

if ($combo) {
    $subjects = array_values(array_filter(array_map('trim', explode(',', $combo['subjects']))));
    $perSubject = [];
    $allCareers = [];
    foreach ($subjects as $subject) {
        $careers = $subjectCareers[tkLookupKey($subject, $aliases)] ?? [];
        $perSubject[] = ['name' => $subject, 'careers' => $careers];
        foreach ($careers as $career => $_) {
            $allCareers[$career] = true;
        }
    }
    if (!$allCareers) {
        $fallback = $trackCareers[tkLookupKey($combo['track'], $aliases)] ?? [];
        foreach ($fallback as $career) {
            $allCareers[$career] = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Careers linked to a senior school subject combination.">
    <title><?= $combo ? e($combo['code']) . ' Career Paths' : 'Combination not found' ?> | My Career Dream</title>
    <link rel="stylesheet" href="style.css?v=37">
    <link rel="stylesheet" href="toolkit.css?v=28">
    <link rel="stylesheet" href="combinations.css?v=28">
    <link rel="stylesheet" href="chat.css?v=3">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Combination career paths</p>
    </header>

    <main class="guide-wrap">
        <?php if (!$combo): ?>
            <section class="guide-hero guide-hero--bold">
                <p class="guide-eyebrow">Not found</p>
                <h2>That combination was not found.</h2>
                <p class="guide-summary">Check the code and try again, or browse all available combinations.</p>
                <div class="tk-actions" style="margin-top: 18px;">
                    <a class="guide-btn guide-btn-primary" href="subject-combinations.php">BROWSE COMBINATIONS</a>
                </div>
            </section>
        <?php else: ?>
            <section class="guide-hero guide-hero--bold">
                <p class="guide-eyebrow"><?= e($combo['pathway']) ?> &middot; <?= e($combo['track']) ?></p>
                <h2><?= e($combo['code']) ?> career paths</h2>
                <p class="guide-summary">Your combination: <strong><?= e($combo['subjects']) ?></strong></p>

                <div class="guide-stats">
                    <div><b><?= count($subjects) ?></b><span>Subjects</span></div>
                    <div><b><?= count($allCareers) ?></b><span>Careers linked</span></div>
                    <div><b><?= e($combo['code']) ?></b><span>Combination code</span></div>
                </div>

                <div class="tk-jump">
                    <a href="#by-subject">Careers by subject</a>
                    <a href="#all-careers">All career paths</a>
                    <a href="subject-combinations.php">All combinations</a>
                </div>
            </section>

            <section id="by-subject" class="guide-section">
                <h2>What each subject can lead to</h2>
                <p>These links come from the career guidance toolkit. Careers with a full guide on this site are linked.</p>
                <?php foreach ($perSubject as $item): ?>
                    <div class="combo-detail-subject">
                        <h3><?= e($item['name']) ?></h3>
                        <?php if ($item['careers']): ?>
                            <?= tkCareerLinks($item['careers'], $guideMap) ?>
                        <?php else: ?>
                            <p class="combo-detail-empty">No direct career links listed for this subject in the toolkit. It still supports further study in related fields.</p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </section>

            <section id="all-careers" class="guide-section">
                <h2>All career paths from this combination</h2>
                <p>The careers below bring together every subject in <strong><?= e($combo['code']) ?></strong>.</p>
                <?php if ($allCareers): ?>
                    <?= tkCareerLinks($allCareers, $guideMap) ?>
                <?php else: ?>
                    <p class="combo-detail-empty">No career links were found for this combination. Explore the full career guides instead.</p>
                <?php endif; ?>
            </section>


        <section class="advisor" id="advisor">
            <div class="advisor-head">
                <span class="advisor-avatar" aria-hidden="true">&#10022;</span>
                <div>
                    <h2>Ask the career advisor</h2>
                    <p>Advice about <?= e($combo['code']) ?> &mdash; <?= e($combo['subjects']) ?></p>
                </div>
            </div>
            <div class="advisor-body" id="advisorLog" aria-live="polite">
                <div class="advisor-msg bot">Hi! I know everything about <strong><?= e($combo['code']) ?></strong>. Ask me about the careers it opens, each subject, or your next steps.</div>
            </div>
            <div class="advisor-suggest" id="advisorSuggest">
                <button type="button" data-q="What careers can I pursue?">What careers can I pursue?</button>
                <button type="button" data-q="Tell me about a career">Tell me about a career</button>
                <button type="button" data-q="Which careers pay most?">Which pay most?</button>
                <button type="button" data-q="Where can I study?">Where can I study?</button>
                <button type="button" data-q="What does each subject involve?">Each subject</button>
                <button type="button" data-q="Is this combination right for me?">Is it right for me?</button>
            </div>
            <div class="advisor-assess" id="advisorAssess" hidden>
                <p class="advisor-assess-title">How are you doing in these subjects?</p>
                <div class="advisor-grades" id="advisorGrades"></div>
                <p class="advisor-assess-title">What do you enjoy? (optional)</p>
                <div class="advisor-suggest" id="advisorInterests">
                    <button type="button" data-interest="Helping people">Helping people</button>
                    <button type="button" data-interest="Working with numbers">Numbers</button>
                    <button type="button" data-interest="Building">Building &amp; fixing</button>
                    <button type="button" data-interest="Creating">Art &amp; music</button>
                    <button type="button" data-interest="Outdoors">Outdoors</button>
                    <button type="button" data-interest="Leading">Leading people</button>
                    <button type="button" data-interest="Technology">Technology</button>
                    <button type="button" data-interest="Languages">Languages</button>
                </div>
                <p style="margin:12px 0 0;"><button type="button" class="advisor-recommend" id="advisorRecommend">Show my best careers</button></p>
            </div>
            <form class="advisor-input" id="advisorForm">
                <label class="sr-only" for="advisorText">Your question about this combination</label>
                <input id="advisorText" type="text" placeholder="Ask about this combination..." autocomplete="off" required>
                <button type="submit">Send</button>
            </form>
        </section>
        <?php endif; ?>

        <div class="guide-cta">
            <a class="guide-btn guide-btn-primary" href="index.php">BACK TO HOME</a>
        </div>
    </main>

    <footer class="guide-footer">My Future. My Choice. My Journey.</footer>
    <script>
    (function () {
        var log = document.getElementById('advisorLog');
        var form = document.getElementById('advisorForm');
        var input = document.getElementById('advisorText');
        var suggest = document.getElementById('advisorSuggest');
        var assess = document.getElementById('advisorAssess');
        var gradesBox = document.getElementById('advisorGrades');
        var interestsBox = document.getElementById('advisorInterests');
        var recommendBtn = document.getElementById('advisorRecommend');
        if (!log || !form || !input || !gradesBox) { return; }
        var code = <?= json_encode($combo['code']) ?>;

        var subjects = ['English', 'Kiswahili', 'Mathematics', 'Biology', 'Chemistry', 'Physics',
            'Computer Studies', 'Business Studies', 'Geography', 'History & Citizenship',
            'Fine Arts', 'Music & Dance', 'Agriculture', 'General Science', 'Literature in English',
            'Fasihi ya Kiswahili'];
        var levels = [['', 'Not rated'], ['A', 'Excellent (A)'], ['B', 'Good (B)'],
            ['C', 'Average (C)'], ['D', 'Needs work (D)'], ['E', 'Weak (E)']];
        var selectedInterests = {};

        subjects.forEach(function (name) {
            var row = document.createElement('div');
            row.className = 'advisor-grade-row';
            var label = document.createElement('label');
            label.textContent = name;
            var select = document.createElement('select');
            select.setAttribute('data-subject', name);
            levels.forEach(function (level) {
                var option = document.createElement('option');
                option.value = level[0];
                option.textContent = level[1];
                select.appendChild(option);
            });
            row.appendChild(label);
            row.appendChild(select);
            gradesBox.appendChild(row);
        });

        function render(text, el) {
            var parts = String(text).split('**');
            parts.forEach(function (part, i) {
                if (i % 2 === 1) {
                    var strong = document.createElement('strong');
                    strong.textContent = part;
                    el.appendChild(strong);
                } else {
                    el.appendChild(document.createTextNode(part));
                }
            });
        }

        function add(text, who) {
            var box = document.createElement('div');
            box.className = 'advisor-msg ' + who;
            render(text, box);
            log.appendChild(box);
            log.scrollTop = log.scrollHeight;
            return box;
        }

        function callAdvisor(fields, userText) {
            if (userText) { add(userText, 'user'); }
            var typing = document.createElement('div');
            typing.className = 'advisor-msg bot advisor-typing';
            typing.textContent = 'Thinking...';
            log.appendChild(typing);
            log.scrollTop = log.scrollHeight;
            fields.append('code', code);
            fetch('combo_advisor.php', { method: 'POST', body: fields })
                .then(function (response) { return response.json(); })
                .then(function (result) {
                    typing.remove();
                    var box = add(result.reply || 'Sorry, I could not answer that.', 'bot');
                    if (result.links && result.links.length && box) {
                        var row = document.createElement('div');
                        row.className = 'advisor-links';
                        result.links.forEach(function (link) {
                            var anchor = document.createElement('a');
                            anchor.href = link.url;
                            anchor.textContent = link.label;
                            row.appendChild(anchor);
                        });
                        box.appendChild(row);
                    }
                })
                .catch(function () {
                    typing.remove();
                    add('Sorry, I could not reach the advisor. Please try again.', 'bot');
                });
        }

        function ask(question) {
            question = String(question || '').trim();
            if (!question) { return; }
            var data = new FormData();
            data.append('message', question);
            callAdvisor(data, question);
        }

        var toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.setAttribute('data-action', 'assess');
        toggle.textContent = 'Rate my subjects';
        suggest.insertBefore(toggle, suggest.firstChild);

        suggest.addEventListener('click', function (event) {
            var button = event.target.closest ? event.target.closest('button') : null;
            if (!button) { return; }
            if (button.getAttribute('data-action') === 'assess') {
                assess.hidden = !assess.hidden;
                return;
            }
            var question = button.getAttribute('data-q');
            if (question) { ask(question); }
        });

        interestsBox.addEventListener('click', function (event) {
            var button = event.target.closest ? event.target.closest('button[data-interest]') : null;
            if (!button) { return; }
            var value = button.getAttribute('data-interest');
            if (selectedInterests[value]) {
                delete selectedInterests[value];
                button.classList.remove('is-on');
            } else {
                selectedInterests[value] = true;
                button.classList.add('is-on');
            }
        });

        recommendBtn.addEventListener('click', function () {
            var grades = {};
            Array.prototype.forEach.call(gradesBox.querySelectorAll('select'), function (select) {
                if (select.value) { grades[select.getAttribute('data-subject')] = select.value; }
            });
            var data = new FormData();
            data.append('intent', 'recommend');
            data.append('grades', JSON.stringify(grades));
            data.append('interests', Object.keys(selectedInterests).join(','));
            callAdvisor(data, 'Here is my performance — please recommend the best career for me.');
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            ask(input.value);
            input.value = '';
        });
    })();
    </script>
</body>

</html>
