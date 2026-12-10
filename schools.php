<?php
header('Content-Type: text/html; charset=utf-8');
require 'helper.php';
require_once __DIR__ . '/analytics.php';
trackVisit();

$schools = require __DIR__ . '/school_details.php';

$regions = require __DIR__ . '/kenya_counties.php';
$schoolsByCounty = json_decode((string) @file_get_contents(__DIR__ . '/schools_by_county.json'), true) ?: [];

$countyList = [];
foreach ($regions as $regionCounties) {
    foreach ($regionCounties as $countyName) {
        $countyList[$countyName] = true;
    }
}

$selectedCounty = isset($_GET['county']) ? trim((string) $_GET['county']) : '';
if ($selectedCounty === '' || !isset($countyList[$selectedCounty])) {
    $selectedCounty = '';
}

$subCounties = $selectedCounty !== '' ? array_keys($schoolsByCounty[$selectedCounty] ?? []) : [];
sort($subCounties, SORT_NATURAL | SORT_FLAG_CASE);

$selectedSub = isset($_GET['subcounty']) ? trim((string) $_GET['subcounty']) : '';
if ($selectedSub === '' || !in_array($selectedSub, $subCounties, true)) {
    $selectedSub = '';
}

$subSchools = [];
$totalCounty = 0;
$totalSub = 0;
if ($selectedCounty !== '') {
    foreach ($schoolsByCounty[$selectedCounty] ?? [] as $subName => $districtGroups) {
        $totalCounty += array_sum(array_map('count', $districtGroups));
        if ($subName === $selectedSub) {
            foreach ($districtGroups as $group) {
                foreach ($group as $school) {
                    $subSchools[] = $school;
                }
            }
            $totalSub = count($subSchools);
        }
    }
}

usort($subSchools, function ($x, $y) {
    return strcasecmp($x[0], $y[0]);
});

$uniFields = require __DIR__ . '/university_fields.php';
$institutions = json_decode((string) @file_get_contents(__DIR__ . '/institutions_data.json'), true) ?: [];
$institutionsList = [];
foreach ($institutions as $inst) {
    if (preg_match('/universit|constituent/i', (string) ($inst['category'] ?? ''))) {
        $institutionsList[] = $inst;
    }
}
$collegesData = json_decode((string) @file_get_contents(__DIR__ . '/colleges_data.json'), true) ?: [];
$colleges = $collegesData['curated'] ?? [];
        $crestPalette = [
            'Public' => '#1e2e8a',
            'Private' => '#16264f',
            'Technical & TVET' => '#2f5fb3',
        ];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Find secondary schools in Kenya by county and sub-county, explore university and college options, and discover schools and faculties for your career.">
    <title>Schools & Faculties | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=39">
    <link rel="stylesheet" href="showcase.css?v=12">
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
                <input type="search" name="q" placeholder="Search any Kenyan school or county">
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

        <section class="guide-section" id="secondary-schools">
            <h2>Secondary schools by county</h2>
            <p class="guide-summary" style="max-width: 70ch; margin-bottom: 18px;">
                Pick your county and sub-county, then type part of your school's name to find it.
                Press Enter to open the school's official website where we have verified one, otherwise its map pin.
                Use Find info to search for a school with no verified website. Every school is listed under its own
                county and sub-county, so no school is featured or ranked.
            </p>

            <form class="guide-search school-search" method="get" action="schools.php" id="schoolPicker">
                <select name="county" id="countySelect" required aria-label="County">
                    <option value="">Select county</option>
                    <?php foreach ($regions as $region => $regionCounties): ?>
                        <optgroup label="<?= e($region) ?>">
                            <?php foreach ($regionCounties as $countyName): ?>
                                <option value="<?= e($countyName) ?>"<?= $countyName === $selectedCounty ? ' selected' : '' ?>><?= e($countyName) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                </select>

                <select name="subcounty" id="subcountySelect" required aria-label="Sub-county" <?= $subCounties ? '' : 'disabled' ?>>
                    <option value=""><?= $subCounties ? 'Select sub-county' : 'Choose a county first' ?></option>
                    <?php foreach ($subCounties as $subName): ?>
                        <option value="<?= e($subName) ?>"<?= $subName === $selectedSub ? ' selected' : '' ?>><?= e($subName) ?></option>
                    <?php endforeach; ?>
                </select>

                <input type="search" id="schoolSearch" placeholder="Type school name to filter" aria-label="Search schools" <?= $subSchools ? '' : 'disabled' ?>>

                <select name="school" id="schoolSelect" required aria-label="School" <?= $subSchools ? '' : 'disabled' ?>>
                    <option value=""><?= $subSchools ? 'Select school' : 'Choose a sub-county first' ?></option>
                    <?php foreach ($subSchools as $dirSchool): ?>
                        <option value="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode($dirSchool[3] . ',' . $dirSchool[4]) ?>"><?= e($dirSchool[0]) ?><?= $dirSchool[1] !== '' ? ' - ' . e($dirSchool[1]) : '' ?></option>
                    <?php endforeach; ?>
                </select>

                <button type="submit">OPEN SCHOOL</button>
                <button type="button" id="findInfoBtn">FIND INFO</button>
            </form>

            <p class="guide-summary" style="margin-top:18px;" id="schoolCount">
                <?php if ($selectedSub !== ''): ?>
                    <strong><?= (int) $totalSub ?></strong> secondary schools in <strong><?= e($selectedSub) ?></strong>
                    sub-county, <?= e($selectedCounty) ?> County (<?= (int) $totalCounty ?> in the whole county).
                    Type a name above to filter, then press Enter to open the school.
                <?php else: ?>
                    Choose a county and sub-county above to see every school listed in that sub-county.
                <?php endif; ?>
            </p>
            <div class="school-dir" id="schoolList">
                <?php if ($selectedSub !== ''): ?>
                    <?php foreach ($subSchools as $dirSchool): ?>
                        <div class="school-dir-item" data-name="<?= e(strtolower($dirSchool[0])) ?>">
                            <span class="school-dir-name"><?= e($dirSchool[0]) ?></span>
                            <span class="school-dir-meta"><?= e(trim($dirSchool[1] . ' &middot; ' . $dirSchool[2], ' &middot;')) ?></span>
                            <span class="school-dir-actions">
                                <?php if (!empty($dirSchool[5])): ?>
                                    <a href="<?= e($dirSchool[5]) ?>" target="_blank" rel="noopener noreferrer">Official website &rarr;</a>
                                <?php else: ?>
                                    <a href="https://www.google.com/search?q=<?= rawurlencode($dirSchool[0] . ' ' . $selectedCounty . ' Kenya') ?>" target="_blank" rel="noopener noreferrer">Find info &rarr;</a>
                                <?php endif; ?>
                                <a href="https://www.google.com/maps/search/?api=1&amp;query=<?= rawurlencode($dirSchool[3] . ',' . $dirSchool[4]) ?>" target="_blank" rel="noopener noreferrer">Location &rarr;</a>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <section class="guide-section" id="studyGuide">
            <h2>Study pathways: institutions, colleges and schools</h2>
            <p class="guide-summary" style="max-width: 70ch; margin-bottom: 18px;">
                A starting guide to institutions and faculties. If you meet the entry requirements, you can apply
                to them — admission also depends on the course, KUCCPS placement or the institution's own selection.
                Always check the official website for current programmes and deadlines. This is not a complete list
                and is not a ranking.
            </p>

            <div class="guide-tabs" role="tablist" aria-label="Institution types">
                <button type="button" class="guide-tab active" data-tab="universities">Universities</button>
                <button type="button" class="guide-tab" data-tab="colleges">Colleges</button>
                <button type="button" class="guide-tab" data-tab="schools">Schools</button>
            </div>

            <div class="guide-tab-panel" id="tab-universities" role="tabpanel">
            <div class="uni-how">
                <strong>How to get in:</strong> KCSE mean grade and subject requirements come first. Public
                universities and colleges are mostly placed through <strong>KUCCPS</strong>; private institutions
                accept direct applications. Diploma and certificate routes are also available at technical
                institutions. This list is not complete and is not a ranking.
            </div>

            <div class="guide-search uni-filters">
                <select id="uniField" aria-label="Study area">
                    <option value="">All study areas</option>
                    <?php foreach ($uniFields as $field): ?>
                        <option value="<?= e($field) ?>"><?= e($field) ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="uniType" aria-label="Institution type">
                    <option value="">All institution types</option>
                    <option value="Public">Public</option>
                    <option value="Private">Private</option>
                    <option value="Technical &amp; TVET">Technical &amp; TVET</option>
                </select>
                <input type="search" id="uniSearch" placeholder="Search institution" aria-label="Search institution">
                <span class="uni-count" id="uniCount"><?= count($institutionsList) ?> institutions</span>
            </div>

            <div class="showcase-grid uni-grid" style="gap: 24px;" id="uniGrid">
                <?php foreach ($institutionsList as $u): ?>
                <?php
                    $instWords = preg_split('/[\s\-]+/', trim((string)($u['name'] ?? '')));
                    $instInit = '';
                    $instParts = [];
                    foreach ($instWords as $instWord) {
                        if ($instWord === '' || strlen($instWord) < 2 || strcasecmp($instWord, 'of') === 0 || strcasecmp($instWord, 'the') === 0) { continue; }
                        $instParts[] = strtoupper(substr($instWord, 0, 1));
                    }
                    if (count($instParts) >= 2) { $instInit = $instParts[0] . $instParts[1]; }
                    elseif (count($instParts) === 1) { $instInit = $instParts[0] . $instParts[0]; }
                    else { $instInit = strtoupper(substr((string)($u['name'] ?? ''), 0, 2)); }
                    $instCrest = '#1e2e8a';
                    foreach ($crestPalette as $crestType => $crestHex) {
                        if (strcasecmp((string)$u['type'], $crestType) === 0) { $instCrest = $crestHex; break; }
                    }
                ?>

                    <div class="showcase-card uni-card" data-type="<?= e($u['type']) ?>" data-fields="<?= e(implode('|', $u['fields'])) ?>" data-name="<?= e(strtolower($u['name'])) ?>" data-slug="<?= e($u['slug']) ?>">
                        <div class="showcase-card-body" style="padding: 24px 16px;">
                            <div class="uni-crest" style="--crest-bg: <?= e($instCrest) ?>;" aria-hidden="true">
                                <span><?= e($instInit) ?></span>
                            </div>
                            <h2><?= e($u['name']) ?></h2>
                            <div class="showcase-accent purple"></div>
                            <p class="showcase-desc">
                                <b>Type:</b> <?= e($u['type']) ?><br>
                                <b>Location:</b> <?= e($u['location']) ?><br>
                                <?php if (!empty($u['fields'])): ?>
                                    <b>Study areas:</b> <?= e(implode(', ', $u['fields'])) ?><br>
                                <?php endif; ?>
                                <b>How to get in:</b> KCSE mean grade and subject requirements come first; public universities are mostly placed through KUCCPS, private institutions accept direct applications, and diploma and certificate routes are available at technical institutions. If you meet the entry requirements, you can apply.
                            </p>
                            <div class="guide-cta" style="margin-top: 12px;">
                                <a class="guide-btn guide-btn-primary" href="institution.php?slug=<?= e($u['slug']) ?>">VIEW COURSES</a>
                                <?php if (!empty($u['website'])): ?>
                                    <a class="guide-btn guide-btn-outline" href="<?= e($u['website']) ?>" target="_blank" rel="noopener noreferrer">Official website &rarr;</a>
                                <?php else: ?>
                                    <a class="guide-btn guide-btn-outline" href="https://www.google.com/search?q=<?= rawurlencode($u['name'] . ' Kenya university official website') ?>">Find info &rarr;</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            </div>

            <div class="guide-tab-panel" id="tab-colleges" role="tabpanel" hidden>
            <h3>Colleges and technical institutes</h3>
            <p class="guide-summary" style="max-width: 70ch; margin-bottom: 18px;">
                A short list of verified institutions in higher-learning colleges and technical institutes. For the
                wider register of Technical and Vocational Education and Training institutions, use the official
                register. Colleges here are not a ranking and are not a complete directory.
            </p>
            <div class="showcase-grid" style="gap: 24px;" id="collegeGrid">
                <?php foreach ($colleges as $c): ?>
                    <div class="showcase-card uni-card" data-name="<?= e(strtolower($c['name'])) ?>">
                        <div class="showcase-card-body" style="padding: 24px 16px;">
                            <div class="uni-crest" style="--crest-bg: #2f5fb3;" aria-hidden="true">
                                <span><?= e($c['crest_init'] ?? strtoupper(substr($c['name'], 0, 2))) ?></span>
                            </div>
                            <h2><?= e($c['name']) ?></h2>
                            <div class="showcase-accent purple"></div>
                            <p class="showcase-desc">
                                <b>Type:</b> College / Technical Institute<br>
                                <b>Location:</b> <?= e($c['location'] ?? 'Kenya') ?><br>
                                <b>How to get in:</b> KCSE mean grade and subject requirements apply; TVET institutions accept diploma and certificate routes. If you meet the entry requirements, you can apply.
                            </p>
                            <div class="guide-cta" style="margin-top: 12px;">
                                <?php if (!empty($c['website'])): ?>
                                    <a class="guide-btn guide-btn-primary" href="<?= e($c['website']) ?>" target="_blank" rel="noopener noreferrer">VISIT SITE</a>
                                <?php else: ?>
                                    <a class="guide-btn guide-btn-outline" href="https://www.google.com/search?q=<?= rawurlencode($c['name'] . ' Kenya technical college official website') ?>">Find info &rarr;</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <details class="college-reference">
                <summary>More colleges mentioned in educational listings (reference list, not verified)</summary>
                <ul>
                    <?php foreach ($collegesData['reference'] as $refName): ?>
                        <li><?= e($refName) ?></li>
                    <?php endforeach; ?>
                </ul>
            </details>
            </div>

            <div class="guide-tab-panel" id="tab-schools" role="tabpanel" hidden>
                <h3>Our schools (faculties)</h3>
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
            </div>
        </section>
    </main>

    <footer class="guide-footer">My Future. My Choice. My Journey.</footer>

    <script>
    (function () {
        var county = document.getElementById('countySelect');
        var sub = document.getElementById('subcountySelect');
        var search = document.getElementById('schoolSearch');
        var school = document.getElementById('schoolSelect');
        var form = document.getElementById('schoolPicker');
        if (!county || !sub || !school || !form) return;

        var cache = null;
        var pending = null;
        var allSchools = [];
        var visibleSchools = [];

        function load() {
            if (cache) return Promise.resolve(cache);
            if (!pending) {
                pending = fetch('schools_by_county.json')
                    .then(function (r) { return r.json(); })
                    .then(function (json) { cache = json; return cache; })
                    .catch(function () { return {}; });
            }
            return pending;
        }

        function mapUrl(s) {
            return 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(s[3] + ',' + s[4]);
        }

        function siteUrl(s) {
            return s[5] || '';
        }

        function schoolUrl(s) {
            return siteUrl(s) || mapUrl(s);
        }

        function infoUrl(s) {
            var countyName = county.options[county.selectedIndex] ? county.options[county.selectedIndex].text : '';
            return 'https://www.google.com/search?q=' + encodeURIComponent(s[0] + ' ' + countyName + ' Kenya');
        }

        function schoolsForSub() {
            var groups = (cache && cache[county.value] && cache[county.value][sub.value]) || {};
            var list = [];
            var seen = {};
            Object.keys(groups).forEach(function (district) {
                groups[district].forEach(function (s) {
                    var key = s[0].toLowerCase() + '|' + s[3] + '|' + s[4];
                    if (!seen[key]) {
                        seen[key] = true;
                        list.push(s);
                    }
                });
            });
            list.sort(function (x, y) { return x[0].localeCompare(y[0]); });
            return list;
        }

        function renderCards(list, query) {
            var container = document.getElementById('schoolList');
            var count = document.getElementById('schoolCount');
            if (!container) return;
            container.innerHTML = '';
            list.forEach(function (school) {
                var card = document.createElement('div');
                card.className = 'school-dir-item';
                card.setAttribute('data-name', school[0].toLowerCase());

                var name = document.createElement('span');
                name.className = 'school-dir-name';
                name.textContent = school[0];

                var meta = document.createElement('span');
                meta.className = 'school-dir-meta';
                meta.textContent = [school[1], school[2]].filter(Boolean).join(' \u00b7 ');

                var actions = document.createElement('span');
                actions.className = 'school-dir-actions';

                var primary = document.createElement('a');
                primary.href = siteUrl(school) || infoUrl(school);
                primary.target = '_blank';
                primary.rel = 'noopener noreferrer';
                primary.textContent = siteUrl(school) ? 'Official website \u2192' : 'Find info \u2192';

                var map = document.createElement('a');
                map.href = mapUrl(school);
                map.target = '_blank';
                map.rel = 'noopener noreferrer';
                map.textContent = 'Location \u2192';

                actions.appendChild(primary);
                actions.appendChild(map);
                card.appendChild(name);
                card.appendChild(meta);
                card.appendChild(actions);
                container.appendChild(card);
            });

            if (count) {
                var label = query
                    ? list.length + ' school' + (list.length === 1 ? '' : 's') + ' matching your search'
                    : list.length + ' secondary schools';
                if (sub.value) {
                    var countyName = county.options[county.selectedIndex].text;
                    label += ' in ' + sub.value + ' sub-county, ' + countyName + ' County';
                }
                count.textContent = label + '.';
            }
        }

        function fillSchools() {
            var query = (search ? search.value.trim().toLowerCase() : '');
            var list = allSchools.filter(function (s) {
                return !query || s[0].toLowerCase().indexOf(query) !== -1;
            });
            visibleSchools = list;
            school.innerHTML = '';
            school.add(new Option(!query ? 'Select school' : (list.length ? list.length + ' match(es) - select one' : 'No match'), ''));
            list.forEach(function (s, index) {
                var option = new Option(s[0] + (s[1] ? ' - ' + s[1] : ''), schoolUrl(s));
                option.setAttribute('data-index', String(index));
                school.add(option);
            });
            school.disabled = list.length === 0;
            renderCards(list, query);
        }

        function resetSchool(text) {
            allSchools = [];
            school.innerHTML = '';
            school.add(new Option(text, ''));
            school.disabled = true;
            if (search) {
                search.value = '';
                search.disabled = true;
            }
            renderCards([], '');
        }

        function fillSubs() {
            var chosen = sub.value;
            var subs = Object.keys((cache && cache[county.value]) || {}).sort(function (a, b) {
                return a.localeCompare(b);
            });
            sub.innerHTML = '';
            sub.add(new Option(subs.length ? 'Select sub-county' : 'No sub-counties found', ''));
            subs.forEach(function (name) { sub.add(new Option(name, name)); });
            sub.disabled = subs.length === 0;
            if (chosen && subs.indexOf(chosen) !== -1) sub.value = chosen;
            allSchools = sub.value ? schoolsForSub() : [];
            if (search) search.disabled = allSchools.length === 0;
            fillSchools();
        }

        county.addEventListener('change', function () {
            sub.disabled = true;
            sub.innerHTML = '<option value="">Loading sub-counties...</option>';
            resetSchool('Choose a sub-county first');
            load().then(function () {
                fillSubs();
                sub.focus();
            });
        });

        sub.addEventListener('change', function () {
            allSchools = schoolsForSub();
            if (search) {
                search.disabled = allSchools.length === 0;
                search.value = '';
                search.focus();
            }
            fillSchools();
        });

        if (search) {
            search.addEventListener('input', fillSchools);
            search.addEventListener('keydown', function (ev) {
                if (ev.key === 'Enter' && !school.value) {
                    ev.preventDefault();
                    ev.stopPropagation();
                    if (school.options.length > 1) {
                        school.selectedIndex = 1;
                        openSchool();
                    }
                }
            });
        }

        function openSchool() {
            if (!school.value) return false;
            window.open(school.value, '_blank', 'noopener');
            return true;
        }

        form.addEventListener('submit', function (ev) {
            ev.preventDefault();
            openSchool();
        });

        var infoBtn = document.getElementById('findInfoBtn');
        if (infoBtn) {
            infoBtn.addEventListener('click', function () {
                if (!school.value) return;
                var index = Number(school.options[school.selectedIndex].getAttribute('data-index'));
                var match = visibleSchools[index];
                if (match) window.open(siteUrl(match) || infoUrl(match), '_blank', 'noopener');
            });
        }

        form.addEventListener('keydown', function (ev) {
            if (ev.key !== 'Enter' || ev.target.tagName === 'BUTTON') return;
            if (school.value) {
                ev.preventDefault();
                openSchool();
            }
        });

        if (county.value) {
            load().then(function () {
                fillSubs();
                if (sub.value) {
                    allSchools = schoolsForSub();
                    if (search) search.disabled = false;
                    fillSchools();
                }
            });
        }

        var uniField = document.getElementById('uniField');
        var uniType = document.getElementById('uniType');
        var uniSearch = document.getElementById('uniSearch');
        var uniCount = document.getElementById('uniCount');
        var uniGrid = document.getElementById('uniGrid');

        function filterUniversities() {
            var field = uniField ? uniField.value : '';
            var type = uniType ? uniType.value : '';
            var query = uniSearch ? uniSearch.value.trim().toLowerCase() : '';
            var shown = 0;
            document.querySelectorAll('#uniGrid .uni-card').forEach(function (card) {
                var fields = (card.getAttribute('data-fields') || '').split('|');
                var name = card.getAttribute('data-name') || '';
                var matchField = !field || fields.indexOf(field) !== -1;
                var matchType = !type || card.getAttribute('data-type') === type;
                var matchQuery = !query || name.indexOf(query) !== -1;
                var show = matchField && matchType && matchQuery;
                card.style.display = show ? '' : 'none';
                if (show) shown++;
            });
            if (uniCount) uniCount.textContent = shown + ' institution' + (shown === 1 ? '' : 's');
        }

        if (uniGrid) {
            uniGrid.addEventListener('click', function (ev) {
                var card = ev.target.closest('.uni-card');
                if (!card) return;
                if (ev.target.closest('a')) return;
                var slug = card.getAttribute('data-slug');
                if (slug) window.location.href = 'institution.php?slug=' + encodeURIComponent(slug);
            });
        }

        if (uniField) uniField.addEventListener('change', filterUniversities);
        if (uniType) uniType.addEventListener('change', filterUniversities);
        if (uniSearch) uniSearch.addEventListener('input', filterUniversities);

        var tabs = document.querySelectorAll('.guide-tab');
        var panels = {
            universities: document.getElementById('tab-universities'),
            colleges: document.getElementById('tab-colleges'),
            schools: document.getElementById('tab-schools')
        };
        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var key = tab.getAttribute('data-tab');
                tabs.forEach(function (t) { t.classList.remove('active'); });
                tab.classList.add('active');
                Object.keys(panels).forEach(function (k) {
                    if (panels[k]) panels[k].hidden = (k !== key);
                });
            });
        });
    })();
    </script>

    <script>
        document.querySelectorAll('.guide-tab').forEach(function (tab) {
            tab.addEventListener('click', function () {
                var key = tab.getAttribute('data-tab');
                document.querySelectorAll('.guide-tab').forEach(function (t) { t.classList.remove('active'); });
                tab.classList.add('active');
                ['universities', 'colleges', 'schools'].forEach(function (k) {
                    var el = document.getElementById('tab-' + k);
                    if (el) el.hidden = (k !== key);
                });
            });
        });
    </script>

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



