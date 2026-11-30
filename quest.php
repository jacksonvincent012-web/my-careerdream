<?php
header('Content-Type: text/html; charset=utf-8');
require 'db.php';
require 'helper.php';

/* Build a lookup of every real combination from the three data files. */
$sets = [
    'STEM' => require __DIR__ . '/stem_combinations_data.php',
    'Social Sciences' => require __DIR__ . '/social_sciences_combinations_data.php',
    'Arts & Sports Science' => require __DIR__ . '/subject_combinations_data.php',
];
$map = [];
$pool = [];
foreach ($sets as $pathway => $set) {
    foreach ($set['combinations'] as $row) {
        $subjects = array_map('trim', explode(',', $row['subjects']));
        foreach ($subjects as $subject) {
            $pool[mb_strtolower($subject)] = $subject;
        }
        $keySubjects = $subjects;
        sort($keySubjects);
        $key = implode('|', array_map('mb_strtolower', $keySubjects));
        if (!isset($map[$key])) {
            $map[$key] = [
                'code' => $row['code'],
                'pathway' => $pathway,
                'track' => $row['track'],
                'subjects' => $row['subjects'],
            ];
        }
    }
}
ksort($pool);
$subjects = array_values($pool);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Play Career Quest and discover which school subjects unlock your dream career.">
    <title>Career Quest | My Career Dream</title>
    <link rel="stylesheet" href="style.css?v=33">
    <link rel="stylesheet" href="quest.css?v=1">
    <link rel="stylesheet" href="mobile.css?v=2">
</head>
<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Career Quest</p>
    </header>

    <main class="quest-shell">
        <section class="quest-head">
            <h2>🎮 Career Quest</h2>
            <p>Play, unlock combinations and discover the career that fits you. Every choice quietly builds your career profile.</p>
            <div class="quest-hud">
                <div>⭐ XP <b id="qXp">0</b></div>
                <div>🏅 Badges <b id="qBadges">0</b></div>
                <div>🔓 Combos found <b id="qCombos">0</b></div>
            </div>
        </section>

        <div class="quest-tabs" role="group" aria-label="Games">
            <button type="button" class="is-active" data-game="builder">🧩 Combo Builder</button>
            <button type="button" data-game="detective">🕵️ Career Detective</button>
            <button type="button" data-game="interview">🎤 Interview Sprint</button>
        </div>

        <!-- GAME 1: COMBO BUILDER -->
        <section class="quest-panel is-active" id="game-builder">
            <h3>Combo Builder</h3>
            <p>Pick 3 subjects. If they form a real senior school combination, you unlock its career paths.</p>
            <div class="quest-slots" id="qSlots">
                <div class="quest-slot" data-slot="0">Subject 1</div>
                <div class="quest-slot" data-slot="1">Subject 2</div>
                <div class="quest-slot" data-slot="2">Subject 3</div>
            </div>
            <div class="quest-pool" id="qPool"></div>
            <div class="quest-actions">
                <button type="button" id="qCheck">Check my combination</button>
                <button type="button" class="ghost" id="qClear">Clear</button>
            </div>
            <div class="quest-result" id="qBuilderResult" hidden></div>
        </section>

        <!-- GAME 2: CAREER DETECTIVE -->
        <section class="quest-panel" id="game-detective">
            <h3>Career Detective</h3>
            <p>Read the clue and choose the career. Five quick cases.</p>
            <div class="quest-question" id="qClue"></div>
            <div class="quest-options" id="qClueOptions"></div>
            <div class="quest-result" id="qDetectiveResult" hidden></div>
        </section>

        <!-- GAME 3: INTERVIEW SPRINT -->
        <section class="quest-panel" id="game-interview">
            <h3>Interview Sprint</h3>
            <p>Answer like you mean it. Your answers reveal your strongest direction.</p>
            <div class="quest-question" id="qInterviewQ"></div>
            <div class="quest-options" id="qInterviewOptions"></div>
            <div class="quest-result" id="qInterviewResult" hidden></div>
        </section>

        <section class="quest-profile">
            <h3>🎯 Your quest profile</h3>
            <div id="qProfileText">Play a game to reveal your strongest subjects and career direction.</div>
            <div class="quest-badges" id="qBadgeList"></div>
            <div class="quest-actions" style="margin-top:14px">
                <button type="button" id="qUseResults">Use my quest results</button>
                <a class="guide-btn guide-btn-outline" href="quiz.php" style="text-align:center">TAKE THE QUIZ TOO</a>
            </div>
        </section>
    </main>

    <script>
    (function () {
        var comboMap = <?= json_encode($map, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        var subjectPool = <?= json_encode($subjects, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

        var state = { xp: 0, badges: [], combos: [], picks: {}, directions: { STEM: 0, 'Social Sciences': 0, 'Arts & Sports Science': 0 } };
        try {
            var saved = JSON.parse(localStorage.getItem('mcdQuest') || 'null');
            if (saved && typeof saved === 'object') {
                state.xp = saved.xp || 0;
                state.badges = saved.badges || [];
                state.combos = saved.combos || [];
                state.picks = saved.picks || {};
                state.directions = saved.directions || state.directions;
            }
        } catch (e) {}

        function save() {
            try { localStorage.setItem('mcdQuest', JSON.stringify(state)); } catch (e) {}
        }

        function addXp(n) { state.xp += n; save(); renderHud(); }

        function badge(name) {
            if (state.badges.indexOf(name) === -1) { state.badges.push(name); save(); renderHud(); }
        }

        function renderHud() {
            document.getElementById('qXp').textContent = state.xp;
            document.getElementById('qBadges').textContent = state.badges.length;
            document.getElementById('qCombos').textContent = state.combos.length;
            var list = document.getElementById('qBadgeList');
            list.innerHTML = '';
            state.badges.forEach(function (b) {
                var s = document.createElement('span'); s.textContent = '🏅 ' + b; list.appendChild(s);
            });
        }

        function escapeHtml(text) {
            var d = document.createElement('div'); d.textContent = text; return d.innerHTML;
        }

        /* ---------- Combo Builder ---------- */
        var chosen = [];
        var pool = document.getElementById('qPool');
        subjectPool.forEach(function (name) {
            var b = document.createElement('button');
            b.type = 'button';
            b.textContent = name;
            b.addEventListener('click', function () {
                if (chosen.length >= 3) { return; }
                chosen.push(name);
                state.picks[name] = (state.picks[name] || 0) + 1;
                save();
                renderSlots();
                renderProfile();
            });
            pool.appendChild(b);
        });

        function renderSlots() {
            var slots = document.querySelectorAll('#qSlots .quest-slot');
            slots.forEach(function (slot, i) {
                slot.textContent = chosen[i] || ('Subject ' + (i + 1));
                slot.classList.toggle('filled', !!chosen[i]);
            });
        }
        document.querySelectorAll('#qSlots .quest-slot').forEach(function (slot) {
            slot.addEventListener('click', function () {
                var i = parseInt(slot.getAttribute('data-slot'), 10);
                if (chosen[i]) { chosen.splice(i, 1); renderSlots(); }
            });
        });
        document.getElementById('qClear').addEventListener('click', function () {
            chosen = []; renderSlots();
            document.getElementById('qBuilderResult').hidden = true;
        });
        document.getElementById('qCheck').addEventListener('click', function () {
            var result = document.getElementById('qBuilderResult');
            result.hidden = false;
            if (chosen.length !== 3) {
                result.textContent = 'Pick exactly 3 subjects first.';
                return;
            }
            var key = chosen.map(function (s) { return s.toLowerCase(); }).sort().join('|');
            var found = comboMap[key];
            if (!found) {
                result.textContent = 'Those 3 subjects are not listed together as a combination. Try another mix — or check the full combinations list.';
                addXp(5);
                return;
            }
            if (state.combos.indexOf(found.code) === -1) { state.combos.push(found.code); save(); }
            addXp(25);
            badge('Combo Finder');
            result.innerHTML = '<strong>Unlocked ' + escapeHtml(found.code) + '!</strong><br>' +
                'Pathway: ' + escapeHtml(found.pathway) + ' · Track: ' + escapeHtml(found.track) + '<br>' +
                'Subjects: ' + escapeHtml(found.subjects) + '<br>' +
                '<a href="combination.php?code=' + encodeURIComponent(found.code) + '">See the careers this unlocks →</a>';
            renderProfile();
        });

        /* ---------- Career Detective ---------- */
        var clues = [
            { clue: 'I examine patients, order tests and prescribe treatment. Who am I?', options: ['Doctor', 'Engineer', 'Teacher', 'Artist'], answer: 'Doctor' },
            { clue: 'I design bridges, roads and safe buildings. Who am I?', options: ['Accountant', 'Engineer', 'Nurse', 'Journalist'], answer: 'Engineer' },
            { clue: 'I help learners understand difficult ideas every day. Who am I?', options: ['Pilot', 'Chef', 'Teacher', 'Electrician'], answer: 'Teacher' },
            { clue: 'I turn ideas into stories, articles and scripts. Who am I?', options: ['Farmer', 'Copywriter', 'Doctor', 'Surveyor'], answer: 'Copywriter' },
            { clue: 'I keep records, check numbers and balance accounts. Who am I?', options: ['Musician', 'Architect', 'Accountant', 'Athlete'], answer: 'Accountant' }
        ];
        var clueIndex = 0, clueScore = 0, clueAnswered = false;
        function renderClue() {
            var item = clues[clueIndex];
            if (!item) { return; }
            document.getElementById('qClue').textContent = 'Case ' + (clueIndex + 1) + ' of ' + clues.length + ': ' + item.clue;
            var box = document.getElementById('qClueOptions');
            box.innerHTML = '';
            clueAnswered = false;
            item.options.forEach(function (opt) {
                var b = document.createElement('button');
                b.type = 'button'; b.textContent = opt;
                b.addEventListener('click', function () {
                    if (clueAnswered) { return; }
                    clueAnswered = true;
                    if (opt === item.answer) { clueScore++; b.className = 'correct'; addXp(20); }
                    else { b.className = 'wrong'; addXp(5); }
                    var next = document.createElement('button');
                    next.type = 'button';
                    next.textContent = 'Next case →';
                    next.addEventListener('click', function () {
                        clueIndex++;
                        if (clueIndex >= clues.length) {
                            var res = document.getElementById('qDetectiveResult');
                            res.hidden = false;
                            res.innerHTML = '<strong>Case closed!</strong> You solved ' + clueScore + ' of ' + clues.length + ' cases and earned ' + (clueScore * 20) + ' XP.';
                            if (clueScore >= 4) { badge('Sharp Detective'); }
                            clueIndex = 0; clueScore = 0; renderClue();
                        } else { renderClue(); }
                    });
                    box.appendChild(next);
                });
                box.appendChild(b);
            });
        }
        renderClue();

        /* ---------- Interview Sprint ---------- */
        var interviews = [
            { q: 'A school project needs someone to build a working model. You…', options: [['Take the tools and build it', 'STEM'], ['Ask the group to share ideas', 'Social Sciences'], ['Design how it looks', 'Arts & Sports Science']] },
            { q: 'A community member needs advice. You…', options: [['Listen and guide them', 'Social Sciences'], ['Research the facts first', 'STEM'], ['Write a short message that helps', 'Arts & Sports Science']] },
            { q: 'Free period! You choose to…', options: [['Solve a puzzle or code something', 'STEM'], ['Talk with friends and plan an event', 'Social Sciences'], ['Draw, sing or write', 'Arts & Sports Science']] },
            { q: 'You get a chance to explain your career dream. You…', options: [['Prepare clear facts and figures', 'STEM'], ['Explain how it helps people', 'Social Sciences'], ['Tell it as a story', 'Arts & Sports Science']] },
            { q: 'Which subject would you happily study for another hour?', options: [['Physics or Mathematics', 'STEM'], ['History or Geography', 'Social Sciences'], ['Music or Fine Arts', 'Arts & Sports Science']] }
        ];
        var interviewIndex = 0;
        function renderInterview() {
            var item = interviews[interviewIndex];
            if (!item) { return; }
            document.getElementById('qInterviewQ').textContent = 'Question ' + (interviewIndex + 1) + ' of ' + interviews.length + ': ' + item.q;
            var box = document.getElementById('qInterviewOptions');
            box.innerHTML = '';
            item.options.forEach(function (pair) {
                var b = document.createElement('button');
                b.type = 'button'; b.textContent = pair[0];
                b.addEventListener('click', function () {
                    state.directions[pair[1]] = (state.directions[pair[1]] || 0) + 1;
                    save(); addXp(6);
                    interviewIndex++;
                    if (interviewIndex >= interviews.length) {
                        var best = 'STEM', bestVal = -1;
                        Object.keys(state.directions).forEach(function (k) {
                            if (state.directions[k] > bestVal) { bestVal = state.directions[k]; best = k; }
                        });
                        var res = document.getElementById('qInterviewResult');
                        res.hidden = false;
                        res.innerHTML = '<strong>Your strongest direction: ' + escapeHtml(best) + '.</strong><br>' +
                            'This is based on your answers — not a limit. Explore it and see where it leads.<br>' +
                            '<a href="subject-combinations.php">Explore combinations →</a>';
                        badge('Interview Ace');
                        interviewIndex = 0;
                        renderProfile();
                    } else { renderInterview(); }
                });
                box.appendChild(b);
            });
        }
        renderInterview();

        /* ---------- Hidden assessment: turn picks into a real combination ---------- */
        function bestComboFromPicks() {
            var ranked = Object.keys(state.picks).sort(function (a, b) { return state.picks[b] - state.picks[a]; });
            if (!ranked.length) { return null; }
            var top = ranked.slice(0, 3).map(function (s) { return s.toLowerCase(); });
            var best = null, bestScore = 0;
            Object.keys(comboMap).forEach(function (key) {
                var parts = key.split('|');
                var score = 0;
                top.forEach(function (t) { if (parts.indexOf(t) !== -1) { score++; } });
                if (score > bestScore) { bestScore = score; best = comboMap[key]; }
            });
            return bestScore > 0 ? best : null;
        }

        function renderProfile() {
            var ranked = Object.keys(state.picks).sort(function (a, b) { return state.picks[b] - state.picks[a]; });
            var text = document.getElementById('qProfileText');
            if (!ranked.length) {
                text.textContent = 'Play a game to reveal your strongest subjects and career direction.';
                return;
            }
            var combo = bestComboFromPicks();
            var dirs = Object.keys(state.directions).filter(function (k) { return state.directions[k] > 0; });
            var bestDir = dirs.sort(function (a, b) { return state.directions[b] - state.directions[a]; })[0];
            var html = 'Your strongest subjects so far: <strong>' + escapeHtml(ranked.slice(0, 5).join(', ')) + '</strong>.';
            if (bestDir) { html += '<br>Your direction: <strong>' + escapeHtml(bestDir) + '</strong>.'; }
            if (combo) {
                html += '<br>Best matching combination: <strong>' + escapeHtml(combo.code) + '</strong> — ' + escapeHtml(combo.subjects) + '.';
            }
            text.innerHTML = html;
        }
        renderProfile();
        renderHud();

        document.getElementById('qUseResults').addEventListener('click', function () {
            var combo = bestComboFromPicks();
            if (combo) { window.location.href = 'combination.php?code=' + encodeURIComponent(combo.code); }
            else { window.location.href = 'subject-combinations.php'; }
        });

        /* Tabs */
        var tabButtons = document.querySelectorAll('.quest-tabs button');
        tabButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                tabButtons.forEach(function (b) { b.classList.remove('is-active'); });
                btn.classList.add('is-active');
                document.querySelectorAll('.quest-panel').forEach(function (p) { p.classList.remove('is-active'); });
                document.getElementById('game-' + btn.getAttribute('data-game')).classList.add('is-active');
            });
        });
    })();
    </script>
</body>
</html>
