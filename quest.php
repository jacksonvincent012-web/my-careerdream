<?php
header('Content-Type: text/html; charset=utf-8');
require 'db.php';
require 'helper.php';

$sets = [
    'STEM' => require __DIR__ . '/stem_combinations_data.php',
    'Social Sciences' => require __DIR__ . '/social_sciences_combinations_data.php',
    'Arts & Sports Science' => require __DIR__ . '/subject_combinations_data.php',
];
$comboMap = [];
$subjectPool = [];
foreach ($sets as $pathway => $set) {
    foreach ($set['combinations'] as $row) {
        $subjects = array_map('trim', explode(',', (string)$row['subjects']));
        foreach ($subjects as $subject) {
            if ($subject !== '') {
                $subjectPool[mb_strtolower($subject)] = $subject;
            }
        }
        $keySubjects = $subjects;
        sort($keySubjects);
        $key = implode('|', array_map('mb_strtolower', $keySubjects));
        if (!isset($comboMap[$key])) {
            $comboMap[$key] = [
                'code' => $row['code'],
                'pathway' => $pathway,
                'track' => $row['track'],
                'subjects' => $row['subjects'],
            ];
        }
    }
}
ksort($subjectPool);
$subjectList = array_values($subjectPool);

/*
 * Career Escape Room — three randomly chosen rooms, one key fragment each.
 * Solve the room's challenge, collect the digit, then enter the three digits
 * at the exit door. Every room is built around a real career and a real
 * subject combination from the site's own data.
 */
$rooms = [
    [
        'id' => 'clinic',
        'image' => 'images/careers/doctor.jpg',
        'subjects' => ['Biology','Chemistry'],
        'title' => 'The Clinic',
        'place' => 'Night ward · County Hospital',
        'career' => 'Medical Doctor',
        'icon' => 'health',
        'digit' => '7',
        'story' => 'The ward lights are dim and the corridor door has locked behind you. A patient chart is clipped to the drug cabinet. The lock needs the resting heart rate written on it — 70 beats per minute.',
        'question' => 'Which two subjects are essential for a Bachelor of Medicine and Surgery in Kenya?',
        'options' => ['Biology and Chemistry', 'History and Geography', 'Business and Accounting', 'Fine Arts and Music'],
        'answer' => 0,
        'fact' => 'Most medical schools also require Physics or Mathematics as your third subject.',
        'combo_code' => 'ST1048',
        'combo_subjects' => 'Biology, Chemistry, Physics',
    ],
    [
        'id' => 'server',
        'image' => 'images/careers/ict-specialist.jpg',
        'subjects' => ['Computer Studies','Physics'],
        'title' => 'The Server Room',
        'place' => 'Data centre · Tech park',
        'career' => 'Software Engineer',
        'icon' => 'code',
        'digit' => '4',
        'story' => 'The door clicks shut as the fans spin up. A terminal blinks: “RUN THE RIGHT INSTRUCTION TO RELEASE THE LATCH.” The keypad wants a single digit from the answer.',
        'question' => 'What do programmers call a step-by-step set of instructions?',
        'options' => ['An algorithm', 'A blueprint', 'A recipe card', 'A headline'],
        'answer' => 0,
        'fact' => 'Algorithms are the foundation of every app, game and website you use.',
        'combo_code' => 'ST2018',
        'combo_subjects' => 'Computer Studies, Geography, Physics',
    ],
    [
        'id' => 'studio',
        'image' => 'images/careers/artist.jpg',
        'subjects' => ['Fine Arts','Media Technology'],
        'title' => 'The Design Studio',
        'place' => 'Creative agency · Westlands',
        'career' => 'Graphic Designer',
        'icon' => 'design',
        'digit' => '9',
        'story' => 'The studio is dark except for one monitor. A logo has to stay sharp on a billboard and on a phone screen before the exit releases.',
        'question' => 'Which image format stays sharp at any size?',
        'options' => ['SVG', 'JPG', 'PNG', 'GIF'],
        'answer' => 0,
        'fact' => 'SVG is vector art, so it scales without losing quality.',
        'combo_code' => 'AS1021',
        'combo_subjects' => 'Computer Studies, Fine Arts, Music & Dance',
    ],
    [
        'id' => 'news',
        'image' => 'images/careers/journalist.jpg',
        'subjects' => ['Literature in English','History & Citizenship'],
        'title' => 'The Newsroom',
        'place' => 'Broadcast house · Nairobi',
        'career' => 'Journalist',
        'icon' => 'news',
        'digit' => '2',
        'story' => 'The newsroom clock is stuck at 11:59. A story is ready to publish, but the exit door wants proof that you checked the facts first.',
        'question' => 'Before publishing a claim, what must a journalist do first?',
        'options' => ['Verify it with a second reliable source', 'Add a catchy headline', 'Ask a friend', 'Post it quickly'],
        'answer' => 0,
        'fact' => 'Verification is what separates journalism from rumour.',
        'combo_code' => 'SS2004',
        'combo_subjects' => 'Geography, History & Citizenship, Literature in English',
    ],
    [
        'id' => 'site',
        'image' => 'images/careers/engineer.jpg',
        'subjects' => ['Physics','Geography'],
        'title' => 'The Building Site',
        'place' => 'Footbridge project · Kisumu',
        'career' => 'Civil Engineer',
        'icon' => 'build',
        'digit' => '6',
        'story' => 'A half-built footbridge blocks the site gate. The foreman says the lock opens only for someone who understands forces and loads.',
        'question' => 'Which science subject explains forces and loads on a bridge?',
        'options' => ['Physics', 'History', 'Music', 'Literature'],
        'answer' => 0,
        'fact' => 'Civil engineers combine physics, materials and design to keep structures safe.',
        'combo_code' => 'ST2075',
        'combo_subjects' => 'Agriculture, Geography, Physics',
    ],
    [
        'id' => 'kitchen',
        'image' => 'images/careers/chef.jpg',
        'subjects' => ['Home Science','Biology'],
        'title' => 'The Kitchen',
        'place' => 'Hotel kitchen · Mombasa',
        'career' => 'Chef',
        'icon' => 'food',
        'digit' => '5',
        'story' => 'Service is over and the walk-in fridge has locked. A prep list is pinned beside the door, and the lock wants the name of a classic knife cut.',
        'question' => 'Which knife cut makes long, thin strips?',
        'options' => ['Julienne', 'Dice', 'Mince', 'Mash'],
        'answer' => 0,
        'fact' => 'Julienne cuts are used for salads, stir-fries and garnishes.',
        'combo_code' => 'ST2081',
        'combo_subjects' => 'Agriculture, Biology, Home Science',
    ],
    [
        'id' => 'court',
        'image' => 'images/careers/lawyer.jpg',
        'subjects' => ['History & Citizenship','Literature in English'],
        'title' => 'The Courtroom',
        'place' => 'Law courts · Nairobi',
        'career' => 'Lawyer',
        'icon' => 'law',
        'digit' => '3',
        'story' => 'The courtroom is empty. The exit sits behind the witness stand, and its lock is set to the combination that best prepares a learner for law.',
        'question' => 'Which subject combination best prepares a learner for law?',
        'options' => ['History & Citizenship, Literature in English and a language or CRE/IRE', 'Biology, Chemistry and Physics', 'Fine Arts, Music and Theatre', 'Agriculture, Biology and Home Science'],
        'answer' => 0,
        'fact' => 'Law needs strong reading, writing and argument skills; check each university’s requirements.',
        'combo_code' => 'SS2082',
        'combo_subjects' => 'Christian Religious Education, History & Citizenship, Literature in English',
    ],
    [
        'id' => 'farm',
        'image' => 'images/career-scenes/farmer.jpg',
        'subjects' => ['Agriculture','Biology'],
        'title' => 'The Farm',
        'place' => 'Hillside farm · Meru',
        'career' => 'Agronomist',
        'icon' => 'farm',
        'digit' => '8',
        'story' => 'The farm gate is chained. Rain is coming and the soil on the slope is already washing away. The padlock code is the practice that saves it.',
        'question' => 'Which practice best stops soil washing down a slope?',
        'options' => ['Terracing', 'Burning the grass', 'Flooding the field', 'Planting one crop everywhere'],
        'answer' => 0,
        'fact' => 'Terracing slows water and protects topsoil on hilly farms.',
        'combo_code' => 'ST1042',
        'combo_subjects' => 'Agriculture, Biology, Chemistry',
    ],
    [
        'id' => 'workshop',
        'image' => 'images/careers/electrician.jpg',
        'subjects' => ['Electricity','Physics'],
        'title' => 'The Workshop',
        'place' => 'Electrical workshop · Nakuru',
        'career' => 'Electrician',
        'icon' => 'bolt',
        'digit' => '1',
        'story' => 'The workshop lights cut out. A fuse box hums beside the exit, and the lock wants the number of the safest first step before touching any wire.',
        'question' => 'What should you do before working on electrical wiring?',
        'options' => ['Switch off the power and test the circuit', 'Work quickly with wet hands', 'Ignore the warning labels', 'Use any metal tool'],
        'answer' => 0,
        'fact' => 'Electricians isolate and test circuits before touching them.',
        'combo_code' => 'ST3026',
        'combo_subjects' => 'Electricity, Geography, Physics',
    ],
    [
        'id' => 'bank',
        'image' => 'images/careers/accountant.jpg',
        'subjects' => ['Business Studies','Geography'],
        'title' => 'The Bank',
        'place' => 'Savings branch · Eldoret',
        'career' => 'Accountant',
        'icon' => 'coin',
        'digit' => '0',
        'story' => 'The vault is on a timer. A note on the desk explains how savings grow, and the door releases once you name the idea correctly.',
        'question' => 'Compound interest means you earn interest on…',
        'options' => ['Your interest as well as your principal', 'Only your first deposit', 'Only new deposits', 'Nothing at all'],
        'answer' => 0,
        'fact' => 'Compounding makes savings grow faster over time.',
        'combo_code' => 'ST2003',
        'combo_subjects' => 'Business Studies, Computer Studies, Geography',
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Play Career Escape Room — solve three career puzzles, collect the key fragments and unlock the exit.">
    <title>Career Escape Room | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=38">
    <link rel="stylesheet" href="quest.css?v=5">
    <link rel="stylesheet" href="mobile.css?v=2">
</head>
<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Career Escape Room</p>
    </header>

    <main class="quest-shell">
        <section class="quest-head">
            <h2>Career Escape Room</h2>
            <p>You stayed late at the career centre and the doors locked automatically. Three rooms hold three key
                fragments. Solve each room, collect its digit, then enter the code at the exit.</p>
        </section>

        <!-- START SCREEN -->
        <section class="quest-card" id="screenStart">
            <div class="esc-hero">
                <img src="images/pexels-kenya-scouts-18283970.jpg" alt="Kenyan students standing together in formation" loading="eager">
                <div class="esc-hero-overlay"></div>
                <div class="esc-hero-copy">
                    <p class="quest-stage">CAREER CHALLENGE</p>
                    <h3>Can you escape the Career Centre?</h3>
                    <p>Pick 3 subjects. Face 3 rooms. Find the course that fits you.</p>
                </div>
            </div>

            <div class="esc-pick-wrap">
                <div class="esc-pick-head">
                    <div>
                        <p class="quest-stage">STEP 1</p>
                        <h3>Pick 3 subjects you like</h3>
                        <p class="esc-story">Your 3 choices will decide which rooms you enter and which subject combinations fit you best.</p>
                    </div>
                    <div class="esc-pick-count"><b id="pickCount">0</b><span>/3 selected</span></div>
                </div>
                <div class="esc-subject-selects">
                    <label class="esc-select-card">
                        <span>Subject 1</span>
                        <select id="subject1" class="esc-subject-select">
                            <option value="">Choose a subject</option>
                        </select>
                    </label>
                    <label class="esc-select-card">
                        <span>Subject 2</span>
                        <select id="subject2" class="esc-subject-select">
                            <option value="">Choose a subject</option>
                        </select>
                    </label>
                    <label class="esc-select-card">
                        <span>Subject 3</span>
                        <select id="subject3" class="esc-subject-select">
                            <option value="">Choose a subject</option>
                        </select>
                    </label>
                </div>
                <div class="esc-pick-note" id="pickNote">Choose 3 subjects to unlock your escape.</div>
            </div>

            <ul class="esc-rules">
                <li>You get <strong>6 minutes</strong> and 3 rooms based on the subjects you picked.</li>
                <li>Each room asks one real career question. Correct answers reveal a <strong>key digit</strong>.</li>
                <li>Wrong answers cost time and score. Stuck? Use a hint — it also costs time.</li>
                <li>When all three keys are found, enter the digits in the order you collected them.</li>
            </ul>
            <div class="quest-actions">
                <button type="button" id="startGame" disabled>START MY ESCAPE</button>
                <button type="button" class="ghost" id="pickForMe">PICK 3 FOR ME</button>
            </div>
            <div class="quest-card esc-board-card">
                <div class="esc-hall-head">
                    <div>
                        <p class="quest-stage">TOP ESCAPERS</p>
                        <h3>Hall of Fame</h3>
                    </div>
                    <p class="esc-hall-note">Fastest minds. Sharpest escapes.</p>
                </div>
                <div class="esc-podium" id="boardPodium"></div>
                <table class="quest-board">
                    <thead><tr><th>#</th><th>Score</th><th>Time left</th><th>Date</th></tr></thead>
                    <tbody id="boardBody"></tbody>
                </table>
            </div>
        </section>

        <!-- PLAY SCREEN -->
        <section class="quest-card hidden" id="screenPlay">
            <div class="quest-hud">
                <div class="grow"><b id="hudRoom">Room</b> · <span id="hudStep">1 of 3</span></div>
                <div>TIME <b id="hudTime">06:00</b></div>
                <div>SCORE <b id="hudScore">0</b></div>
                <div class="esc-keys" id="hudKeys" aria-label="Key fragments"></div>
            </div>
            <div class="quest-timebar"><i id="timeFill"></i></div>

            <div class="esc-room">
                <div class="esc-art" id="roomArt">
                    <img class="esc-art-photo" id="roomPhoto" src="images/careers/doctor.jpg" alt="" loading="eager">
                    <div class="esc-art-overlay"></div>
                    <div class="esc-art-content">
                        <span class="esc-roomno" id="roomNo">01</span>
                        <div class="esc-icon" id="roomIcon"></div>
                        <p class="esc-place" id="roomPlace"></p>
                        <p class="esc-art-career" id="roomCareer"></p>
                    </div>
                </div>
                <div class="esc-room-body">
                    <p class="quest-stage" id="qStageLabel"></p>
                    <h3 id="qRoomTitle"></h3>
                    <p class="esc-picked" id="qPicked"></p>
                    <p class="esc-story" id="qStory"></p>
                    <div class="quest-question" id="qQuestion"></div>
                    <div class="quest-options" id="qOptions"></div>
                    <div class="quest-feedback hidden" id="qFeedback" aria-live="polite"></div>
                    <div class="esc-room-actions">
                        <button type="button" class="esc-hint" id="hintBtn">USE A HINT (−20s)</button>
                        <div class="quest-actions hidden" id="qNextWrap">
                            <button type="button" id="qNext">Take the key →</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- DOOR SCREEN -->
        <section class="quest-card hidden" id="screenDoor">
            <div class="esc-door-wrap">
                <div class="esc-door-photo">
                    <img src="images/pexels-ladiwayne-18449719.jpg" alt="Kenyan student looking ahead with confidence" loading="lazy">
                    <div class="esc-door-photo-overlay"></div>
                    <div class="esc-door-photo-copy">
                        <p class="quest-stage">FINAL LOCK</p>
                        <h3>One code.<br>One way out.</h3>
                        <p>Use the key fragments you earned in each room.</p>
                    </div>
                </div>
                <div class="esc-door">
                    <p class="quest-stage">THE EXIT DOOR</p>
                    <h3>Enter the three key fragments</h3>
                    <p class="esc-story">Use the digits in the order you collected them.</p>
                    <div class="esc-code-display" id="codeDisplay"></div>
                    <div class="esc-msg" id="doorMsg" aria-live="polite"></div>
                    <div class="esc-keypad" id="keypad">
                    <button type="button" data-key="1">1</button>
                    <button type="button" data-key="2">2</button>
                    <button type="button" data-key="3">3</button>
                    <button type="button" data-key="4">4</button>
                    <button type="button" data-key="5">5</button>
                    <button type="button" data-key="6">6</button>
                    <button type="button" data-key="7">7</button>
                    <button type="button" data-key="8">8</button>
                    <button type="button" data-key="9">9</button>
                    <button type="button" data-key="clear" class="esc-keypad-alt">CLEAR</button>
                    <button type="button" data-key="0">0</button>
                    <button type="button" data-key="back" class="esc-keypad-alt">⌫</button>
                </div>
                <div class="quest-actions">
                    <button type="button" id="tryDoor">UNLOCK THE DOOR</button>
                </div>
                </div>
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
                <button type="button" class="ghost" id="backStart">Choose a new route</button>
                <a href="quiz.php">TAKE THE QUIZ TOO</a>
            </div>
        </section>
    </main>

    <script>
    (function () {
        'use strict';

        var ROOMS = <?= json_encode($rooms, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        var COMBO_MAP = <?= json_encode($comboMap, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        var SUBJECTS = <?= json_encode($subjectList, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
        var TOTAL_TIME = 360;
        var STORE_KEY = 'mcdEscape2';

        var ICONS = {
            health: '<svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="22"/><path d="M32 22v20M22 32h20"/></svg>',
            code: '<svg viewBox="0 0 64 64" aria-hidden="true"><path d="M24 20 12 32l12 12M40 20l12 12-12 12"/></svg>',
            design: '<svg viewBox="0 0 64 64" aria-hidden="true"><path d="M32 12l10 24-10 6-10-6z"/><circle cx="32" cy="32" r="3"/><path d="M32 42v10"/></svg>',
            news: '<svg viewBox="0 0 64 64" aria-hidden="true"><rect x="14" y="18" width="36" height="30" rx="3"/><path d="M20 26h16M20 32h24M20 38h20"/></svg>',
            build: '<svg viewBox="0 0 64 64" aria-hidden="true"><path d="M10 46c6-14 16-20 22-20s16 6 22 20"/><path d="M10 46h44M18 46v-8M46 46v-8"/></svg>',
            food: '<svg viewBox="0 0 64 64" aria-hidden="true"><path d="M18 40h28v10H18z"/><path d="M18 40c-8 0-8-12 0-12 0-8 12-10 14-2 2-8 14-6 14 2 8 0 8 12 0 12"/></svg>',
            law: '<svg viewBox="0 0 64 64" aria-hidden="true"><path d="M32 12v40M20 52h24"/><path d="M12 22h40"/><path d="M12 22l-6 12h12z"/><path d="M52 22l-6 12h12z"/></svg>',
            farm: '<svg viewBox="0 0 64 64" aria-hidden="true"><path d="M32 52V30"/><path d="M32 34C32 22 22 18 14 20c0 10 8 16 18 14z"/><path d="M32 30c0-10 8-14 16-12 0 8-6 14-16 12z"/></svg>',
            bolt: '<svg viewBox="0 0 64 64" aria-hidden="true"><path d="M36 8 18 36h12l-2 20 18-28H34z"/></svg>',
            coin: '<svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="20"/><path d="M32 20v24M26 24h9a6 6 0 0 1 0 12h-9"/></svg>'
        };

        var save = { board: [], usedRooms: [] };
        try {
            var old = JSON.parse(localStorage.getItem(STORE_KEY) || 'null');
            if (old && Array.isArray(old.board)) save.board = old.board;
            if (old && Array.isArray(old.usedRooms)) save.usedRooms = old.usedRooms;
        } catch (e) {}

        var state = null;
        var timer = null;
        var entered = '';
        var selectedSubjects = [];

        function $(id) { return document.getElementById(id); }
        function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
        function shuffle(a) {
            for (var i = a.length - 1; i > 0; i--) {
                var j = Math.floor(Math.random() * (i + 1));
                var t = a[i]; a[i] = a[j]; a[j] = t;
            }
            return a;
        }
        function pad(n) { return (n < 10 ? '0' : '') + n; }
        function clock(sec) { return pad(Math.floor(sec / 60)) + ':' + pad(sec % 60); }
        function persist() { try { localStorage.setItem(STORE_KEY, JSON.stringify(save)); } catch (e) {} }

        function normSubject(s) { return String(s || '').toLowerCase().trim(); }

        function subjectSelects() {
            return ['subject1', 'subject2', 'subject3'].map(function (id) { return $(id); }).filter(Boolean);
        }

        function readSelectedSubjects() {
            var vals = [];
            subjectSelects().forEach(function (sel) {
                var v = String(sel.value || '').trim();
                if (v) vals.push(v);
            });
            // keep unique values only
            var seen = {};
            selectedSubjects = vals.filter(function (v) {
                var k = normSubject(v);
                if (seen[k]) return false;
                seen[k] = true;
                return true;
            });
            return selectedSubjects;
        }

        function renderSubjects() {
            var selects = subjectSelects();
            var current = selects.map(function (sel) { return String(sel.value || ''); });
            selects.forEach(function (sel, index) {
                var chosen = current[index];
                sel.innerHTML = '';
                var ph = document.createElement('option');
                ph.value = '';
                ph.textContent = 'Choose subject ' + (index + 1);
                sel.appendChild(ph);
                SUBJECTS.forEach(function (name) {
                    var usedElsewhere = current.some(function (v, i) { return i !== index && normSubject(v) === normSubject(name); });
                    if (usedElsewhere) return;
                    var opt = document.createElement('option');
                    opt.value = name;
                    opt.textContent = name;
                    if (normSubject(chosen) === normSubject(name)) opt.selected = true;
                    sel.appendChild(opt);
                });
                sel.onchange = function () { renderSubjects(); };
            });
            readSelectedSubjects();
            updatePickUi();
        }

        function updatePickUi() {
            var count = $('pickCount');
            var note = $('pickNote');
            var start = $('startGame');
            if (count) count.textContent = selectedSubjects.length;
            if (start) start.disabled = selectedSubjects.length !== 3;
            if (note) {
                if (selectedSubjects.length === 0) note.textContent = 'Choose 3 subjects to unlock your escape.';
                else if (selectedSubjects.length < 3) note.textContent = 'Selected: ' + selectedSubjects.join(', ') + '. Pick ' + (3 - selectedSubjects.length) + ' more.';
                else note.textContent = 'Ready: ' + selectedSubjects.join(', ') + '. These 3 will shape your rooms and your best combinations.';
            }
        }

        function pickForMe() {
            var picks = shuffle(SUBJECTS.slice()).slice(0, 3);
            var selects = subjectSelects();
            selects.forEach(function (sel, i) { sel.value = picks[i] || ''; });
            renderSubjects();
        }

        function subjectOverlap(room) {
            var picks = selectedSubjects.map(normSubject);
            var score = 0;
            (room.subjects || []).forEach(function (s) {
                if (picks.indexOf(normSubject(s)) !== -1) score++;
            });
            return score;
        }

        function roomsForSelection() {
            var used = Array.isArray(save.usedRooms) ? save.usedRooms : [];
            var fresh = ROOMS.filter(function (r) { return used.indexOf(r.id) === -1; });
            var pool = fresh.length >= 3 ? fresh : ROOMS.slice();
            if (fresh.length < 3) { save.usedRooms = []; used = []; pool = ROOMS.slice(); }

            var remaining = pool.slice();
            var chosen = [];
            var uncovered = selectedSubjects.map(normSubject);
            while (chosen.length < 3 && remaining.length) {
                var bestIndex = 0;
                var bestScore = -999;
                var bestTie = 0;
                for (var i = 0; i < remaining.length; i++) {
                    var room = remaining[i];
                    var overlap = subjectOverlap(room);
                    var cover = 0;
                    (room.subjects || []).forEach(function (s) {
                        if (uncovered.indexOf(normSubject(s)) !== -1) cover++;
                    });
                    var score = overlap * 10 + cover * 5;
                    // small penalty if somehow in used list (when pool reset case)
                    if (used.indexOf(room.id) !== -1) score -= 2;
                    var tie = Math.random();
                    if (score > bestScore || (score === bestScore && tie > bestTie)) {
                        bestScore = score;
                        bestTie = tie;
                        bestIndex = i;
                    }
                }
                var picked = remaining.splice(bestIndex, 1)[0];
                chosen.push(picked);
                (picked.subjects || []).forEach(function (s) {
                    var n = normSubject(s);
                    var idx = uncovered.indexOf(n);
                    if (idx !== -1) uncovered.splice(idx, 1);
                });
            }

            // mark as used for future sessions/plays
            var newUsed = (save.usedRooms || []).slice();
            chosen.forEach(function (r) { if (newUsed.indexOf(r.id) === -1) newUsed.push(r.id); });
            // keep list bounded
            if (newUsed.length > ROOMS.length - 1) newUsed = chosen.map(function (r) { return r.id; });
            save.usedRooms = newUsed;
            persist();
            return chosen.slice(0, 3);
        }

        function bestCombosForSelection(limit) {
            var picks = selectedSubjects.map(normSubject);
            var out = [];
            Object.keys(COMBO_MAP).forEach(function (key) {
                var combo = COMBO_MAP[key];
                var parts = key.split('|');
                var score = 0;
                picks.forEach(function (p) { if (parts.indexOf(p) !== -1) score++; });
                if (score > 0) out.push({ score: score, combo: combo });
            });
            out.sort(function (a, b) {
                return (b.score - a.score) || String(a.combo.code).localeCompare(String(b.combo.code));
            });
            var seen = {};
            var filtered = [];
            out.forEach(function (item) {
                var id = item.combo.code + '|' + item.combo.subjects;
                if (seen[id]) return;
                seen[id] = true;
                filtered.push(item);
            });
            return filtered.slice(0, limit || 3);
        }

        var PODIUM = [
            { label: '1st Place', img: 'images/pexels-amos-getanda-244415932-12497062.jpg', alt: 'Kenyan graduate celebrating success' },
            { label: '2nd Place', img: 'images/hero-home.jpg', alt: 'Learners planning their future careers' },
            { label: '3rd Place', img: 'images/pexels-kakamega-soccer-12311770.jpg', alt: 'Kenyan students playing football' }
        ];

        function renderBoard() {
            var body = $('boardBody');
            var podium = $('boardPodium');
            body.innerHTML = '';
            podium.innerHTML = '';

            if (!save.board.length) {
                podium.innerHTML =
                    '<div class="esc-podium-empty">' +
                        '<img src="images/emmanuel-ikwuegbu-VC6MGt9ZoBA-unsplash.jpg" alt="Students studying together" loading="lazy">' +
                        '<div class="esc-podium-empty-copy">' +
                            '<b>No escapes yet</b>' +
                            '<span>Be the first to crack the code and claim the top spot.</span>' +
                        '</div>' +
                    '</div>';
                body.innerHTML = '<tr><td colspan="4">Your score will appear here after you escape.</td></tr>';
                return;
            }

            save.board.slice(0, 3).forEach(function (row, i) {
                var meta = PODIUM[i];
                var card = document.createElement('div');
                card.className = 'esc-podium-card rank-' + (i + 1);
                card.innerHTML =
                    '<img src="' + meta.img + '" alt="' + esc(meta.alt) + '" loading="lazy">' +
                    '<div class="esc-podium-overlay"></div>' +
                    '<div class="esc-podium-rank">' + esc(meta.label) + '</div>' +
                    '<div class="esc-podium-copy">' +
                        '<div class="esc-podium-score">' + esc(String(row.score)) + '<small>pts</small></div>' +
                        '<div class="esc-podium-meta">Time left ' + esc(clock(row.timeLeft)) + '</div>' +
                        '<div class="esc-podium-date">' + esc(row.date) + '</div>' +
                    '</div>';
                podium.appendChild(card);
            });

            save.board.slice(0, 5).forEach(function (row, i) {
                var tr = document.createElement('tr');
                tr.innerHTML = '<td>' + (i + 1) + '</td><td>' + esc(String(row.score)) + '</td><td>' + esc(clock(row.timeLeft)) + '</td><td>' + esc(row.date) + '</td>';
                body.appendChild(tr);
            });
        }

        function updateHud() {
            $('hudTime').textContent = clock(Math.max(0, state.time));
            $('hudScore').textContent = state.score;
            $('hudTime').classList.toggle('esc-low', state.time <= 60);
            $('timeFill').style.width = Math.max(0, (state.time / TOTAL_TIME) * 100) + '%';
            var keys = $('hudKeys');
            keys.innerHTML = '';
            for (var i = 0; i < 3; i++) {
                var k = document.createElement('span');
                k.className = 'esc-key' + (state.keys[i] ? ' filled' : '');
                k.textContent = state.keys[i] ? state.keys[i].digit : '?';
                keys.appendChild(k);
            }
        }

        function startTimer() {
            stopTimer();
            timer = setInterval(function () {
                if (!state || state.finished) return;
                state.time--;
                updateHud();
                if (state.time <= 0) {
                    state.time = 0;
                    finish(false);
                }
            }, 1000);
        }
        function stopTimer() { if (timer) { clearInterval(timer); timer = null; } }

        function show(screen) {
            ['screenStart', 'screenPlay', 'screenDoor', 'screenEnd'].forEach(function (id) {
                $(id).classList.toggle('hidden', id !== screen);
            });
        }

        function startGame() {
            if (selectedSubjects.length !== 3) {
                var note = $('pickNote');
                if (note) note.textContent = 'Pick 3 subjects first so we can choose your rooms.';
                return;
            }
            state = {
                rooms: roomsForSelection(),
                pickedSubjects: selectedSubjects.slice(),
                matchedCombos: bestCombosForSelection(3),
                index: 0,
                keys: [],
                score: 0,
                time: TOTAL_TIME,
                finished: false,
                hintUsed: false,
                wrongs: 0
            };
            entered = '';
            show('screenPlay');
            renderRoom();
            startTimer();
        }

        function renderRoom() {
            var room = state.rooms[state.index];
            state.hintUsed = false;
            $('hudRoom').textContent = room.title;
            $('hudStep').textContent = (state.index + 1) + ' of 3';
            $('roomNo').textContent = pad(state.index + 1);
            $('roomIcon').innerHTML = ICONS[room.icon] || '';
            $('roomPlace').textContent = room.place;
            $('roomCareer').textContent = room.career;
            $('roomPhoto').src = room.image;
            $('roomPhoto').alt = room.career + ' career photo';
            $('qStageLabel').textContent = 'ROOM ' + (state.index + 1) + ' · ' + room.career.toUpperCase();
            $('qRoomTitle').textContent = room.title;
            $('qPicked').textContent = 'Your subjects: ' + (state.pickedSubjects || []).join(', ');
            $('qStory').textContent = room.story;
            $('qQuestion').textContent = room.question;
            $('qFeedback').classList.add('hidden');
            $('qFeedback').innerHTML = '';
            $('qNextWrap').classList.add('hidden');
            $('hintBtn').classList.remove('hidden');
            $('hintBtn').disabled = false;

            var options = $('qOptions');
            options.innerHTML = '';
            var order = shuffle(room.options.map(function (text, i) { return { text: text, correct: i === room.answer }; }));
            order.forEach(function (item) {
                var b = document.createElement('button');
                b.type = 'button';
                b.textContent = item.text;
                b.setAttribute('data-correct', item.correct ? '1' : '0');
                b.addEventListener('click', function () { chooseAnswer(b, item.correct); });
                options.appendChild(b);
            });

            $('qNext').textContent = state.index < 2 ? 'Take the key →' : 'Head to the exit door →';
            updateHud();
        }

        function chooseAnswer(button, correct) {
            if (state.finished || button.disabled) return;
            var room = state.rooms[state.index];
            var feedback = $('qFeedback');
            if (!correct) {
                state.wrongs++;
                state.score = Math.max(0, state.score - 20);
                state.time = Math.max(1, state.time - 10);
                button.disabled = true;
                button.classList.add('wrong');
                updateHud();
                feedback.classList.remove('hidden');
                feedback.innerHTML = '<strong>Not quite.</strong> Try again — the clock is running.';
                return;
            }

            button.classList.add('correct');
            var all = $('qOptions').querySelectorAll('button');
            for (var i = 0; i < all.length; i++) all[i].disabled = true;
            state.score += 150;
            state.keys.push({ digit: room.digit, career: room.career, comboCode: room.combo_code, comboSubjects: room.combo_subjects });
            $('hintBtn').classList.add('hidden');
            feedback.classList.remove('hidden');
            feedback.innerHTML = '<strong>Key fragment ' + room.digit + ' collected.</strong> ' + esc(room.fact) +
                '<br><span class="esc-career">Career unlocked: <b>' + esc(room.career) + '</b></span>';
            $('qNextWrap').classList.remove('hidden');
            updateHud();
        }

        function useHint() {
            if (!state || state.finished || state.hintUsed) return;
            state.hintUsed = true;
            state.score = Math.max(0, state.score - 25);
            state.time = Math.max(1, state.time - 20);
            $('hintBtn').disabled = true;
            $('hintBtn').textContent = 'HINT USED';
            var all = $('qOptions').querySelectorAll('button[data-correct="0"]:not(.wrong)');
            for (var i = 0; i < all.length && i < 2; i++) {
                all[i].disabled = true;
                all[i].classList.add('removed');
            }
            updateHud();
        }

        function nextRoom() {
            state.index++;
            if (state.index >= 3) {
                stopTimer();
                openDoor();
            } else {
                renderRoom();
            }
        }

        function openDoor() {
            entered = '';
            $('doorMsg').textContent = '';
            renderCode();
            show('screenDoor');
        }

        function renderCode() {
            var display = $('codeDisplay');
            display.innerHTML = '';
            for (var i = 0; i < 3; i++) {
                var slot = document.createElement('span');
                slot.className = 'esc-code-slot';
                slot.textContent = entered[i] || '';
                display.appendChild(slot);
            }
            $('tryDoor').disabled = entered.length !== 3;
        }

        function pressKey(key) {
            if (key === 'clear') entered = '';
            else if (key === 'back') entered = entered.slice(0, -1);
            else if (entered.length < 3) entered += key;
            $('doorMsg').textContent = '';
            renderCode();
        }

        function tryDoor() {
            if (entered.length !== 3) return;
            var code = state.keys.map(function (k) { return k.digit; }).join('');
            if (entered === code) {
                finish(true);
            } else {
                state.score = Math.max(0, state.score - 15);
                entered = '';
                renderCode();
                $('doorMsg').textContent = 'The lock does not budge. Check the order of your keys.';
            }
        }

        function finish(escaped) {
            if (state.finished) return;
            state.finished = true;
            stopTimer();

            var timeBonus = escaped ? state.time * 3 : 0;
            var escapeBonus = escaped ? 100 : 0;
            state.score = Math.max(0, state.score + timeBonus + escapeBonus);

            $('endScore').textContent = state.score;
            $('endMessage').textContent = escaped
                ? 'You escaped with ' + state.time + ' seconds to spare and collected all three keys.'
                : 'The lights went out before you escaped — but you still discovered real careers. Try again.';
            var badges = $('endBadges');
            badges.innerHTML = '';
            state.keys.forEach(function (k) {
                var span = document.createElement('span');
                span.className = 'esc-badge';
                span.textContent = k.career + ' · key ' + k.digit;
                badges.appendChild(span);
            });
            if (!state.keys.length) {
                var none = document.createElement('span');
                none.className = 'esc-badge esc-badge-muted';
                none.textContent = 'No keys collected';
                badges.appendChild(none);
            }

            if (escaped) {
                save.board.push({
                    score: state.score,
                    timeLeft: state.time,
                    date: new Date().toISOString().slice(0, 10)
                });
                save.board.sort(function (a, b) { return b.score - a.score; });
                save.board = save.board.slice(0, 5);
                persist();
            }

            renderEndProfile();
            show('screenEnd');
            renderBoard();
        }

        function renderEndProfile() {
            var html = '<h3>Your escape file</h3>';
            var careers = [];
            state.keys.forEach(function (k) { if (careers.indexOf(k.career) === -1) careers.push(k.career); });
            if (state.pickedSubjects && state.pickedSubjects.length) {
                html += '<p>Subjects you picked: <strong>' + esc(state.pickedSubjects.join(', ')) + '</strong>.</p>';
            }
            if (careers.length) {
                html += '<p>Careers you unlocked: <strong>' + esc(careers.join(', ')) + '</strong>.</p>';
            }

            var matches = (state.matchedCombos && state.matchedCombos.length) ? state.matchedCombos : [];
            if (matches.length) {
                var top = matches[0].combo;
                html += '<p>Best matching combination: <strong>' + esc(top.code) + '</strong> - ' + esc(top.subjects) + '.</p>';
                html += '<div id="escapeComboPrompt">';
                html += '<p>Do you want to see your strongest career combinations?</p>';
                html += '<div class="quest-actions">';
                html += '<button type="button" id="yesCombos">Yes - show my strongest combinations</button>';
                html += '<button type="button" id="noCombos">No - not now</button>';
                html += '</div>';
                html += '</div>';
                html += '<div id="escapeComboResults" class="hidden"></div>';
            } else {
                html += '<p>Pick 3 subjects and play to reveal your strongest combinations.</p>';
            }
            $('endProfile').innerHTML = html;

            var yesBtn = $('yesCombos');
            if (yesBtn) yesBtn.addEventListener('click', function () {
                var box = $('escapeComboResults');
                if (!box) return;
                var rows = '';
                matches.forEach(function (item, i) {
                    var k = item.combo;
                    var label = item.score === 3 ? 'Perfect match' : (item.score + ' of 3 subjects match');
                    rows += '<div class="esc-combo-row">' +
                        '<span class="esc-combo-rank">' + (i + 1) + '</span>' +
                        '<div>' +
                            '<b>' + esc(k.code) + '</b> <span class="esc-combo-career">' + esc(label) + '</span>' +
                            '<div class="esc-combo-subjects">' + esc(k.subjects) + '</div>' +
                            '<div class="esc-combo-career">Pathway: ' + esc(k.pathway) + (k.track ? ' / ' + esc(k.track) : '') + '</div>' +
                        '</div>' +
                    '</div>';
                });
                box.innerHTML =
                    '<h4 class="esc-combo-title">Your strongest career combinations</h4>' +
                    rows +
                    '<p class="esc-combo-note">These combinations match the 3 subjects you picked. Create your profile to save these results, get your career card and explore more courses.</p>' +
                    '<div class="quest-actions"><a href="create.php">Create my profile</a></div>';
                box.classList.remove('hidden');
                var prompt = $('escapeComboPrompt');
                if (prompt) prompt.style.display = 'none';
            });
            var noBtn = $('noCombos');
            if (noBtn) noBtn.addEventListener('click', function () {
                var p = $('escapeComboPrompt');
                if (p) p.style.display = 'none';
            });
        }

        $('startGame').addEventListener('click', startGame);
        $('qNext').addEventListener('click', nextRoom);
        $('hintBtn').addEventListener('click', useHint);
        $('tryDoor').addEventListener('click', tryDoor);
        $('keypad').addEventListener('click', function (e) {
            var btn = e.target.closest('button[data-key]');
            if (btn) pressKey(btn.getAttribute('data-key'));
        });
        $('playAgain').addEventListener('click', function () {
            if (selectedSubjects.length !== 3) { show('screenStart'); return; }
            startGame();
        });
        $('backStart').addEventListener('click', function () {
            stopTimer();
            state = null;
            show('screenStart');
            renderBoard();
        });
        var pickForMeBtn = $('pickForMe');
        if (pickForMeBtn) pickForMeBtn.addEventListener('click', pickForMe);

        renderSubjects();
        renderBoard();
    })();
    </script>
</body>
</html>
