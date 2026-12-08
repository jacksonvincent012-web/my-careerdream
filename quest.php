<?php
header('Content-Type: text/html; charset=utf-8');
require 'db.php';
require 'helper.php';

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
        foreach ($subjects as $subject) { $pool[mb_strtolower($subject)] = $subject; }
        $keySubjects = $subjects;
        sort($keySubjects);
        $key = implode('|', array_map('mb_strtolower', $keySubjects));
        if (!isset($map[$key])) {
            $map[$key] = ['code' => $row['code'], 'pathway' => $pathway, 'track' => $row['track'], 'subjects' => $row['subjects']];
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
    <meta name="description" content="Play Career Quest — a timed career challenge game for Kenyan learners.">
    <title>Career Quest | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=37">
    <link rel="stylesheet" href="quest.css?v=4">
    <link rel="stylesheet" href="mobile.css?v=2">
</head>
<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Career Quest: Pathway Challenge</p>
    </header>

    <main class="quest-shell">
        <section class="quest-head">
            <h2>🎮 Career Quest: Pathway Challenge</h2>
            <p>3 worlds. 3 stages each. Timed questions, three lives, streak bonuses — and a boss with 100 HP. Wrong answers heal it. Play smart: your choices quietly build your career profile.</p>
        </section>

        <!-- START SCREEN -->
        <section class="quest-card" id="screenStart">
            <h3>Choose your world</h3>
            <p>Each world has a Combo Round, a Detective Round and a Boss Round. Correct hits damage the boss; wrong answers or expired timers cost one life and heal it. Defeat the boss before its 12 questions run out.</p>
            <div class="world-grid" id="worldGrid"></div>
            <div class="quest-card" style="box-shadow:none;margin-top:16px">
                <h3>🏆 Hall of Fame</h3>
                <table class="quest-board"><thead><tr><th>#</th><th>Score</th><th>World</th><th>Date</th></tr></thead><tbody id="boardBody"></tbody></table>
            </div>
        </section>

        <!-- PLAY SCREEN -->
        <section class="quest-card hidden" id="screenPlay">
            <div class="quest-hud">
                <div class="grow"><b id="hudWorld">World</b> · <span id="hudStage">Stage</span></div>
                <div>⭐ <b id="hudScore">0</b></div>
                <div>🔥 x<b id="hudStreak">1</b></div>
                <div class="quest-hearts" id="hudHearts">♥♥♥</div>
            </div>
            <div class="quest-timebar"><i id="timeFill"></i></div>
            <div class="quest-bossbar hidden" id="bossBar">👾 BOSS HP <div class="bar"><i id="bossFill"></i></div><span id="bossHpText">100</span></div>
            <div class="quest-stage" id="qStageLabel"></div>
            <div class="quest-question" id="qQuestion"></div>
            <div class="quest-options" id="qOptions"></div>
            <div class="quest-feedback hidden" id="qFeedback"></div>
            <div class="quest-actions hidden" id="qNextWrap">
                <button type="button" id="qNext">Next challenge →</button>
            </div>
        </section>

        <!-- END SCREEN -->
        <section class="quest-card hidden" id="screenEnd">
            <div class="quest-score">
                <div class="big" id="endScore">0</div>
                <p id="endMessage"></p>
                <div class="quest-badges" id="endBadges"></div>
            </div>
            <div class="quest-profile" id="endProfile"></div>
            <div class="quest-actions">
                <button type="button" id="playAgain">Play again</button>
                <button type="button" class="ghost" id="backWorlds">Choose another world</button>
                <a href="quiz.php">TAKE THE QUIZ TOO</a>
            </div>
        </section>
    </main>

    <script>
    (function () {
        'use strict';
        var comboMap = <?= json_encode($map, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        var subjectPool = <?= json_encode($subjects, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

        var worlds = [
            { key: 'STEM', name: 'STEM Island', desc: 'Science, technology, engineering, agriculture and technical careers.' },
            { key: 'Social Sciences', name: 'Social Sciences City', desc: 'Languages, business, law, teaching and community careers.' },
            { key: 'Arts & Sports Science', name: 'Arts & Sports Arena', desc: 'Music, art, film, design, sports and hospitality careers.' }
        ];

        var clues = [
            { p:'STEM', q:'I calculate loads and materials so a bridge will not collapse. Who am I?', o:['Civil Engineer','Accountant','Journalist','Chef'], a:'Civil Engineer' },
            { p:'STEM', q:'I write code, test systems and fix security weaknesses. Who am I?', o:['Software Engineer','Teacher','Musician','Farmer'], a:'Software Engineer' },
            { p:'STEM', q:'I study soil, weather and crop yield to advise farmers. Who am I?', o:['Agronomist','Lawyer','Nurse','Artist'], a:'Agronomist' },
            { p:'STEM', q:'I examine samples under a microscope and report findings. Who am I?', o:['Lab Technician','Pilot','Accountant','Actor'], a:'Lab Technician' },
            { p:'STEM', q:'I install wiring and check that buildings meet electrical safety rules. Who am I?', o:['Electrician','Copywriter','Teacher','Chef'], a:'Electrician' },
            { p:'STEM', q:'I diagnose illness, order tests and prescribe treatment. Who am I?', o:['Doctor','Engineer','Lawyer','Designer'], a:'Doctor' },
            { p:'Social Sciences', q:'I turn a client brief into words that sell a product or brand. Who am I?', o:['Copywriter','Doctor','Farmer','Electrician'], a:'Copywriter' },
            { p:'Social Sciences', q:'I keep records, check compliance and prepare financial reports. Who am I?', o:['Accountant','Artist','Nurse','Musician'], a:'Accountant' },
            { p:'Social Sciences', q:'I argue cases in court and advise people on the law. Who am I?', o:['Lawyer','Teacher','Engineer','Chef'], a:'Lawyer' },
            { p:'Social Sciences', q:'I help a community resolve conflict and access services. Who am I?', o:['Community Development Officer','Pilot','Scientist','Designer'], a:'Community Development Officer' },
            { p:'Social Sciences', q:'I plan lessons, assess learners and guide a class through a syllabus. Who am I?', o:['Teacher','Accountant','Doctor','Architect'], a:'Teacher' },
            { p:'Social Sciences', q:'I report the news and verify facts before publishing. Who am I?', o:['Journalist','Musician','Farmer','Electrician'], a:'Journalist' },
            { p:'Arts & Sports Science', q:'I compose and record music for films and live performances. Who am I?', o:['Music Producer','Accountant','Nurse','Lawyer'], a:'Music Producer' },
            { p:'Arts & Sports Science', q:'I design sets and lighting for a stage production. Who am I?', o:['Theatre Designer','Doctor','Farmer','Engineer'], a:'Theatre Designer' },
            { p:'Arts & Sports Science', q:'I train athletes and plan their fitness programmes. Who am I?', o:['Sports Coach','Chef','Accountant','Journalist'], a:'Sports Coach' },
            { p:'Arts & Sports Science', q:'I sketch, paint and exhibit original artwork. Who am I?', o:['Artist','Lawyer','Pilot','Teacher'], a:'Artist' },
            { p:'Arts & Sports Science', q:'I plan meals, manage a kitchen and lead a restaurant team. Who am I?', o:['Chef','Musician','Farmer','Designer'], a:'Chef' },
            { p:'Arts & Sports Science', q:'I choreograph dance and rehearse performers for a show. Who am I?', o:['Choreographer','Accountant','Doctor','Engineer'], a:'Choreographer' }
        ];

        var pathwayQuestions = [
            { q:'Which pathway includes Technical Studies as a track?', o:['STEM','Social Sciences','Arts & Sports Science'], a:'STEM' },
            { q:'Which pathway focuses on languages, commerce and human institutions?', o:['Social Sciences','STEM','Arts & Sports Science'], a:'Social Sciences' },
            { q:'Which pathway includes Music and Dance and Fine Arts?', o:['Arts & Sports Science','STEM','Social Sciences'], a:'Arts & Sports Science' },
            { q:'How many elective subjects does a learner usually choose in senior school?', o:['3','1','5'], a:'3' },
            { q:'A learner wants Medicine and Engineering. Which pathway should they start in?', o:['STEM','Social Sciences','Arts & Sports Science'], a:'STEM' },
            { q:'Which pathway would most likely lead to journalism and translation work?', o:['Social Sciences','STEM','Arts & Sports Science'], a:'Social Sciences' },
            { q:'Which combination rule is correct?', o:['At least 2 electives from the chosen pathway','All 3 electives must come from one pathway','Electives do not matter'], a:'At least 2 electives from the chosen pathway' },
            { q:'A career in film production and stage design sits mainly in which pathway?', o:['Arts & Sports Science','STEM','Social Sciences'], a:'Arts & Sports Science' }
        ];

        var session = null;
        var save = { badges: [], board: [], picks: {}, careers: {} };
        try {
            var old = JSON.parse(localStorage.getItem('mcdQuest2') || 'null');
            if (old && typeof old === 'object') {
                save.badges = old.badges || [];
                save.board = old.board || [];
                save.picks = old.picks || {};
                save.careers = old.careers || {};
            }
        } catch (e) {}

        function persist() { try { localStorage.setItem('mcdQuest2', JSON.stringify(save)); } catch (e) {} }
        function $(id) { return document.getElementById(id); }
        function shuffle(a) { for (var i = a.length - 1; i > 0; i--) { var j = Math.floor(Math.random() * (i + 1)); var t = a[i]; a[i] = a[j]; a[j] = t; } return a; }
        function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }

        function badge(name) { if (save.badges.indexOf(name) === -1) { save.badges.push(name); persist(); } }
        function renderBoard() {
            var body = $('boardBody'); body.innerHTML = '';
            if (!save.board.length) { body.innerHTML = '<tr><td colspan="4">No scores yet — be the first!</td></tr>'; return; }
            save.board.slice(0, 5).forEach(function (row, i) {
                var tr = document.createElement('tr');
                tr.innerHTML = '<td>' + (i + 1) + '</td><td>' + row.score + '</td><td>' + esc(row.world) + '</td><td>' + esc(row.date) + '</td>';
                body.appendChild(tr);
            });
        }

        function buildWorldCards() {
            var grid = $('worldGrid'); grid.innerHTML = '';
            worlds.forEach(function (w) {
                var b = document.createElement('button');
                b.type = 'button'; b.className = 'world-card';
                b.innerHTML = '<b>' + esc(w.name) + '</b><span>' + esc(w.desc) + '</span>';
                b.addEventListener('click', function () { startGame(w); });
                grid.appendChild(b);
            });
        }

        function comboChallenge(world) {
            var keys = Object.keys(comboMap).filter(function (k) { return comboMap[k].pathway === world.key; });
            var key = keys[Math.floor(Math.random() * keys.length)];
            var combo = comboMap[key];
            var correct = combo.subjects.split(',').map(function (s) { return s.trim(); });
            var answer = correct.join(' | ');
            var options = [answer];
            var guard = 0;
            while (options.length < 4 && guard < 200) {
                guard++;
                var fake = correct.slice();
                var idx = Math.floor(Math.random() * 3);
                var replacement = subjectPool[Math.floor(Math.random() * subjectPool.length)];
                if (replacement === fake[idx]) { continue; }
                fake[idx] = replacement;
                var fkey = fake.map(function (s) { return s.toLowerCase(); }).sort().join('|');
                if (comboMap[fkey]) { continue; }
                var text = fake.join(' | ');
                if (options.indexOf(text) !== -1) { continue; }
                options.push(text);
            }
            return {
                q: 'Which set of 3 subjects is a real ' + world.name + ' combination?',
                options: shuffle(options), answer: answer, combo: combo, seconds: 25
            };
        }

        function clueChallenge(world) {
            var pool = clues.filter(function (c) { return c.p === world.key; });
            var c = pool[Math.floor(Math.random() * pool.length)];
            return { q: c.q, options: shuffle(c.o.slice()), answer: c.a, career: c.a, seconds: 20 };
        }

        function twoStepChallenge(world) {
            var keys = Object.keys(comboMap).filter(function (k) { return comboMap[k].pathway === world.key; });
            var key = keys[Math.floor(Math.random() * keys.length)];
            var combo = comboMap[key];
            var correct = combo.subjects.split(',').map(function (s) { return s.trim(); });
            var firstTwo = [correct[0], correct[1]];
            var answer = correct.join(' | ');
            var options = [answer];
            var guard = 0;
            while (options.length < 4 && guard < 200) {
                guard++;
                var fake = firstTwo.slice();
                fake.push(subjectPool[Math.floor(Math.random() * subjectPool.length)]);
                var fkey = fake.map(function (s) { return s.toLowerCase(); }).sort().join('|');
                if (comboMap[fkey]) { continue; }
                var text = fake.join(' | ');
                if (options.indexOf(text) !== -1 || text.indexOf(firstTwo[0]) === -1 || text.indexOf(firstTwo[1]) === -1) { continue; }
                options.push(text);
            }
            return {
                q: 'A learner enjoys ' + firstTwo[0] + ' and ' + firstTwo[1] + '. Which real ' + world.name + ' combination includes both?',
                options: shuffle(options), answer: answer, combo: combo, seconds: 8
            };
        }

        function oddChallenge(world) {
            var keys = Object.keys(comboMap).filter(function (k) { return comboMap[k].pathway === world.key; });
            var key = keys[Math.floor(Math.random() * keys.length)];
            var combo = comboMap[key];
            var correct = combo.subjects.split(',').map(function (s) { return s.trim(); });
            var extra = subjectPool[Math.floor(Math.random() * subjectPool.length)];
            var guard = 0;
            while (correct.map(function (s) { return s.toLowerCase(); }).indexOf(extra.toLowerCase()) !== -1 && guard < 100) {
                extra = subjectPool[Math.floor(Math.random() * subjectPool.length)]; guard++;
            }
            return {
                q: 'Three of these are a real ' + world.name + ' combination. Which one is the INTRUDER?',
                options: shuffle(correct.concat([extra])), answer: extra, seconds: 6
            };
        }

        function bossChallenge(world) {
            var roll = Math.random();
            var ch;
            if (roll < 0.25) { ch = comboChallenge(world); }
            else if (roll < 0.5) { ch = clueChallenge(world); }
            else if (roll < 0.75) { ch = twoStepChallenge(world); }
            else if (roll < 0.9) { ch = oddChallenge(world); }
            else {
                var p = pathwayQuestions[Math.floor(Math.random() * pathwayQuestions.length)];
                ch = { q: p.q, options: shuffle(p.o.slice()), answer: p.a, seconds: 8 };
            }
            ch.seconds = session.bossRound > 8 ? 6 : 8;
            return ch;
        }

        function startGame(world) {
            session = {
                world: world, stage: 0, round: 0, lives: 3, score: 0, streak: 0,
                challenge: null, answered: false, timer: null, timeLeft: 0,
                bossRound: 0, bossHp: 100, bossDefeated: false
            };
            $('screenStart').classList.add('hidden');
            $('screenEnd').classList.add('hidden');
            $('screenPlay').classList.remove('hidden');
            nextChallenge();
        }

        function nextChallenge() {
            if (!session) { return; }
            clearInterval(session.timer);
            $('qFeedback').classList.add('hidden');
            $('qNextWrap').classList.add('hidden');

            if (session.stage === 0 && session.round >= 2) { session.stage = 1; session.round = 0; }
            if (session.stage === 1 && session.round >= 2) { session.stage = 2; session.round = 0; session.bossRound = 0; }
            if (session.stage === 2 && session.bossRound >= 12) { finish(session.bossDefeated); return; }

            var ch;
            if (session.stage === 0) { ch = comboChallenge(session.world); }
            else if (session.stage === 1) { ch = clueChallenge(session.world); }
            else { ch = bossChallenge(session.world); session.bossRound++; }

            session.challenge = ch;
            session.answered = false;
            session.round++;

            var bossBar = $('bossBar');
            if (session.stage === 2) {
                bossBar.classList.remove('hidden');
                $('bossFill').style.width = Math.max(0, session.bossHp) + '%';
                $('bossHpText').textContent = Math.max(0, session.bossHp) + ' HP';
            } else {
                bossBar.classList.add('hidden');
            }

            $('hudWorld').textContent = session.world.name;
            $('hudStage').textContent = session.stage === 0 ? 'COMBO ROUND ' + session.round + '/2'
                : session.stage === 1 ? 'DETECTIVE ROUND ' + session.round + '/2'
                : 'BOSS ROUND ' + session.bossRound + '/12';
            $('qStageLabel').textContent = session.stage === 0 ? 'Round 1 of 3 · Combo Builder'
                : session.stage === 1 ? 'Round 2 of 3 · Career Detective' : 'Final round · Boss';
            $('qQuestion').textContent = ch.q;
            var box = $('qOptions'); box.innerHTML = '';
            ch.options.forEach(function (opt) {
                var b = document.createElement('button');
                b.type = 'button'; b.textContent = opt;
                b.addEventListener('click', function () { answer(opt, b); });
                box.appendChild(b);
            });
            updateHud();
            startTimer(ch.seconds);
        }

        function updateHud() {
            $('hudScore').textContent = session.score;
            $('hudStreak').textContent = Math.max(1, session.streak);
            $('hudHearts').textContent = new Array(session.lives + 1).join('♥') + new Array(4 - session.lives).join('·');
        }

        function startTimer(seconds) {
            clearInterval(session.timer);
            session.timeLeft = seconds;
            $('timeFill').style.width = '100%';
            session.timer = setInterval(function () {
                session.timeLeft--;
                $('timeFill').style.width = Math.max(0, session.timeLeft / seconds * 100) + '%';
                if (session.timeLeft <= 0) {
                    clearInterval(session.timer);
                    if (!session.answered) { answer(null, null, true); }
                }
            }, 1000);
        }

        function answer(choice, button, timedOut) {
            if (session.answered) { return; }
            session.answered = true;
            clearInterval(session.timer);
            var ch = session.challenge;
            var correct = !timedOut && choice === ch.answer;
            var buttons = $('qOptions').querySelectorAll('button');
            buttons.forEach(function (b) {
                b.disabled = true;
                if (b.textContent === ch.answer) { b.classList.add('correct'); }
                else if (b === button) { b.classList.add('wrong'); }
            });

            var feedback = $('qFeedback');
            feedback.classList.remove('hidden');
            if (correct) {
                var multiplier = Math.min(3, Math.max(1, session.streak));
                var gain = 100 + session.timeLeft * 5 + (multiplier - 1) * 25;
                session.score += gain;
                session.streak++;
                if (ch.combo) {
                    ch.combo.subjects.split(',').map(function (s) { return s.trim(); }).forEach(function (s) {
                        save.picks[s] = (save.picks[s] || 0) + 1;
                    });
                }
                if (ch.career) { save.careers[ch.career] = (save.careers[ch.career] || 0) + 1; }
                persist();
                feedback.textContent = 'Correct! +' + gain + ' points' + (multiplier > 1 ? ' (x' + multiplier + ' streak)' : '') + '. ' + ch.answer + '.';
                badge('First Strike');
                if (session.stage === 2) {
                    var damage = 18 + Math.floor(Math.random() * 9);
                    session.bossHp -= damage;
                    if (session.bossHp <= 0) {
                        session.bossHp = 0;
                        session.bossDefeated = true;
                        session.score += 500;
                        feedback.textContent += ' BOSS DEFEATED! +500 bonus points!';
                    } else {
                        feedback.textContent += ' Boss takes ' + damage + ' damage!';
                    }
                }
            } else {
                session.lives--;
                session.streak = 0;
                feedback.textContent = timedOut ? 'Time up! The answer was: ' + ch.answer : 'Wrong answer. The answer was: ' + ch.answer;
                if (session.stage === 2) {
                    session.bossHp = Math.min(100, session.bossHp + 10);
                    feedback.textContent += ' The boss heals 10 HP.';
                }
            }
            if (session.stage === 2) {
                $('bossFill').style.width = Math.max(0, session.bossHp) + '%';
                $('bossHpText').textContent = Math.max(0, session.bossHp) + ' HP';
            }
            updateHud();
            if (session.lives <= 0) { setTimeout(function () { finish(false); }, 900); return; }
            $('qNextWrap').classList.remove('hidden');
        }

        function bestCombo() {
            var ranked = Object.keys(save.picks).sort(function (a, b) { return save.picks[b] - save.picks[a]; });
            if (!ranked.length) { return null; }
            var top = ranked.slice(0, 3).map(function (s) { return s.toLowerCase(); });
            var best = null, bestScore = 0;
            Object.keys(comboMap).forEach(function (key) {
                var parts = key.split('|'); var score = 0;
                top.forEach(function (t) { if (parts.indexOf(t) !== -1) { score++; } });
                if (score > bestScore) { bestScore = score; best = comboMap[key]; }
            });
            return best;
        }

        function finish(completed) {
            clearInterval(session.timer);
            var board = save.board.slice();
            board.push({ score: session.score, world: session.world.name, date: new Date().toLocaleDateString() });
            board.sort(function (a, b) { return b.score - a.score; });
            save.board = board.slice(0, 5);
            if (completed) {
                badge('World Cleared');
                if (session.lives === 3) { badge('Flawless Victory'); }
                if (session.bossDefeated) { badge('Boss Slayer'); }
            }
            persist();

            $('screenPlay').classList.add('hidden');
            $('screenEnd').classList.remove('hidden');
            $('endScore').textContent = session.score;
            $('endMessage').textContent = completed
                ? 'You cleared ' + session.world.name + ' with ' + session.lives + ' health left.'
                : 'Game over in ' + session.world.name + '. Try again — the best learners retry.';
            var badges = $('endBadges'); badges.innerHTML = '';
            save.badges.forEach(function (b) { var s = document.createElement('span'); s.textContent = '🏅 ' + b; badges.appendChild(s); });

            var combo = bestCombo();
            var careers = Object.keys(save.careers).sort(function (a, b) { return save.careers[b] - save.careers[a]; });
            var html = '<h3>Your hidden career profile</h3>';
            if (careers.length) { html += '<p>Careers you identified: <strong>' + esc(careers.slice(0, 5).join(', ')) + '</strong>.</p>'; }
            if (combo) {
                html += '<p>Best matching combination: <strong>' + esc(combo.code) + '</strong> — ' + esc(combo.subjects) + '.</p>';
                html += '<div id="questComboPrompt">';
                html += '<p>Do you want to see your strongest career combinations?</p>';
                html += '<div class="quest-actions">';
                html += '<button type="button" id="yesCombos">Yes — show my strongest combinations →</button>';
                html += '<button type="button" id="noCombos">No — not now</button>';
                html += '</div>';
                html += '</div>';
            } else {
                html += '<p>Play more combo rounds to reveal your best combination.</p>';
            }
            $('endProfile').innerHTML = html;
            var yesBtn = $('yesCombos');
            if (yesBtn) {
                yesBtn.addEventListener('click', function () { window.location.href = 'create.php'; });
            }
            var noBtn = $('noCombos');
            if (noBtn) {
                noBtn.addEventListener('click', function () { var p = $('questComboPrompt'); if (p) { p.style.display = 'none'; } });
            }
            renderBoard();
        }

        $('qNext').addEventListener('click', function () {
            if (session.bossDefeated) { finish(true); } else { nextChallenge(); }
        });
        $('playAgain').addEventListener('click', function () { startGame(session.world); });
        $('backWorlds').addEventListener('click', function () {
            $('screenEnd').classList.add('hidden');
            $('screenStart').classList.remove('hidden');
            buildWorldCards(); renderBoard();
        });

        buildWorldCards();
        renderBoard();
    })();
    </script>
</body>
</html>


