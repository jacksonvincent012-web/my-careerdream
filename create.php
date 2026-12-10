<?php header('Content-Type: text/html; charset=utf-8'); require 'db.php'; require 'helper.php';
$regions = require __DIR__ . '/kenya_counties.php';
$schoolsByCounty = json_decode((string) @file_get_contents(__DIR__ . '/schools_by_county.json'), true) ?: [];

/* Careers and subjects come from both the site guides and the guidance toolkit. */
$toolkit = require __DIR__ . '/career_toolkit_data.php';
$careers = $pdo->query('SELECT career_name FROM careers ORDER BY career_name')->fetchAll(PDO::FETCH_COLUMN);
foreach (['stemLinkage', 'socialLinkage', 'artsLinkage', 'compulsory', 'stemTracks', 'socialTracks', 'artsTracks'] as $group) {
    foreach ($toolkit[$group] as $row) {
        foreach ($row['careers'] as $career) {
            $careers[] = $career;
        }
    }
}
$careers = array_values(array_unique(array_map('trim', $careers)));
sort($careers, SORT_NATURAL | SORT_FLAG_CASE);

$subjects = ['Mathematics','English','Kiswahili','Integrated Science','Social Studies','Agriculture','Pre-Technical Studies','Creative Arts','Sports','Religious Education'];
foreach (['stemLinkage', 'socialLinkage', 'artsLinkage'] as $group) {
    foreach ($toolkit[$group] as $row) {
        $subjects[] = $row['subject'];
    }
}
$subjects = array_values(array_unique(array_map('trim', $subjects)));
sort($subjects, SORT_NATURAL | SORT_FLAG_CASE);

$skills = ['Communication','Leadership','Drawing','Singing','Dancing','Sports','Mathematics','Technology','Writing','Problem solving','Creativity','Working with people','Making things','Entrepreneurship','Caring for others'];

/* Combination codes for the optional chooser. */
$comboSets = [
    require __DIR__ . '/stem_combinations_data.php',
    require __DIR__ . '/social_sciences_combinations_data.php',
    require __DIR__ . '/subject_combinations_data.php',
];
$combos = [];
foreach ($comboSets as $set) {
    foreach ($set['combinations'] as $row) {
        $combos[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Create My Career Profile</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=38">
<link rel="stylesheet" href="mobile.css?v=2">
</head>



<body class="create-page">
    <header class="top">
        <h1> MY CAREER DREAM</h1>
        <p>My Future My Choice My Journey</p>
    </header>

    <form class="wrap" action="submit.php" method="post" enctype="multipart/form-data" id="dreamForm">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off"><!-- honeypot -->

        <section class="card">
            <h2>A. About me</h2>
            <label>Full name<input name="full_name" required maxlength="120"></label>
            <label>Email address (optional)<input type="email" name="email" maxlength="120" autocomplete="email" placeholder="you@example.com">
                <small style="font-weight:400; color:#6b7280;">Only if you have one &mdash; we use it to recognise your profile if you return, and so your school can contact you. Leave blank if you don&rsquo;t have an email.</small>
            </label>
            <label>Preferred name<input name="preferred_name" maxlength="60"></label>
            <div class="row">
                <label>Gender<select name="gender">
                        <option>Female</option>
                        <option>Male</option>
                        <option>Prefer not to say</option>
                    </select></label>
                <label>Age<input type="number" name="age" min="5" max="25"></label>
            </div>
            <label>Grade<select
                    name="grade"><?php foreach (['Grade 6', 'Grade 7', 'Grade 8', 'Grade 9', 'Grade 10', 'Grade 11', 'Grade 12'] as $g) { echo "<option>$g</option>"; } ?></select></label>
            <div class="row">
                <label>County<select name="county" id="createCounty" required>
                        <option value=""> Select county </option>
                        <?php foreach ($regions as $region => $regionCounties): ?>
                            <optgroup label="<?= e($region) ?>">
                                <?php foreach ($regionCounties as $countyName): ?>
                                    <option value="<?= e($countyName) ?>"><?= e($countyName) ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                        <?php endforeach; ?>
                    </select></label>
                <label>Sub-county<select name="subcounty" id="createSubcounty" required disabled>
                        <option value="">Choose a county first</option>
                    </select></label>
            </div>
            <label>School<select id="createSchool" required disabled>
                    <option value="">Choose a sub-county first</option>
                </select></label>
            <label id="otherSchool" hidden>School name<input id="otherSchoolName" maxlength="150"></label>
            <input type="hidden" name="school_id" value="">
            <input type="hidden" name="school_other" id="schoolOtherHidden">
        </section>

        <section class="card">
            <h2>B. My picture </h2>
            <p class="hint">Clear passport-style or school photo. JPG/PNG, max 5 MB.</p>
            <input type="file" name="photo" id="photo" accept="image/jpeg,image/png" required>
            <img id="preview" class="preview" alt="" hidden>
        </section>

        <section class="card">
            <h2>C. My dream career </h2>
            <label>What career do you dream of?<select name="career" id="career" required>
                    <option value=""> Choose </option>
                    <?php foreach ($careers as $c) { echo '<option>'.e($c).'</option>'; } ?>
                    <option value="__other"> Other career</option>
                </select></label>
            <p class="hint">Not sure yet? <a href="careers.php" target="_blank" rel="noopener">Explore the career guides</a> or <a href="schools.php" target="_blank" rel="noopener">browse schools and faculties</a>.</p>
            <label id="otherCareer" hidden>Type your career<input name="career_other" maxlength="100"></label>
            <label>Why did you choose this career?
                <textarea name="reason" rows="5" required minlength="20" maxlength="800"
                    placeholder="Tell us what inspires you about this career."></textarea></label>
        </section>

        <section class="card">
            <h2>D. Pathway, subjects and skills</h2>
            <label>Pathway<select name="pathway">
                    <option value="STEM">STEM</option>
                    <option value="SOCIAL SCIENCES">Social Sciences</option>
                    <option value="ARTS & SPORTS">Arts &amp; Sports</option>
                    <option value="UNDECIDED">I'm not sure yet</option>
                </select></label>
            <p class="lbl">Subjects I enjoy</p>
            <div class="chips">
                <?php foreach ($subjects as $s) { echo '<label class="chip"><input type="checkbox" name="subjects[]" value="'.e($s).'"><span>'.e($s).'</span></label>'; } ?>
            </div>
            <p class="lbl">What I'm good at</p>
            <div class="chips">
                <?php foreach ($skills as $s) { echo '<label class="chip"><input type="checkbox" name="skills[]" value="'.e($s).'"><span>'.e($s).'</span></label>'; } ?>
            </div>
            <label>Who inspires me (optional)<input name="inspiration" maxlength="100"></label>
            <label>Where do I see myself in 10 years?<textarea name="future" rows="3"
                    maxlength="500"></textarea></label>
            <label class="check"><input type="checkbox" name="wants_guidance" value="1"> I would like career
                guidance</label>
        </section>

        <section class="card">
            <h2>E. My subject combination</h2>
            <p class="hint">Optional. If you already know the combination you want, enter its code below, or
                <a href="subject-combinations.php" target="_blank" rel="noopener">browse all combinations</a>.
                You can also <a href="career-toolkit.php" target="_blank" rel="noopener">read the guidance toolkit</a>.</p>
            <label>Combination code<input list="comboCodes" name="combination_code" maxlength="10" placeholder="e.g. ST2007"></label>
            <datalist id="comboCodes">
                <?php foreach ($combos as $combo): ?>
                    <option value="<?= e($combo['code']) ?>"><?= e($combo['subjects']) ?></option>
                <?php endforeach; ?>
            </datalist>
        </section>

        <section class="card consent">
            <h2>F. Consent </h2>
            <label class="check"><input type="checkbox" name="guardian_consent" value="1" required>
                I am the parent/guardian or authorised school representative and give permission for this career profile
                to be used for educational career guidance.</label>
            <label class="check"><input type="checkbox" name="public_consent" value="1">
                I give permission for this learner's career card (including photo) to be shared publicly.</label>
            <label class="check"><input type="checkbox" name="privacy_accept" value="1" required>
                I have read and accept the <a href="privacy.php" target="_blank" rel="noopener">Privacy Policy</a>
                and <a href="terms.php" target="_blank" rel="noopener">Terms of Use</a>, and I understand that
                this data can be corrected or deleted at any time.</label>
            <p class="hint">We collect the minimum needed for career guidance. Career cards are private unless you
                give public-sharing consent above. Questions? Email
                <a href="mailto:support@mycareerdream.co.ke">support@mycareerdream.co.ke</a> or call
                <a href="tel:+254726542434">0726542434</a>.</p>
        </section>

        <button class="btn" type="submit"> CREATE MY CAREER PROFILE</button>
    </form>
    <script src="form.js"></script>
    <script>
    (function () {
        var county = document.getElementById('createCounty');
        var sub = document.getElementById('createSubcounty');
        var school = document.getElementById('createSchool');
        var other = document.getElementById('otherSchoolName');
        var hidden = document.getElementById('schoolOtherHidden');
        var form = document.getElementById('dreamForm');
        if (!county || !sub || !school || !hidden || !form) return;

        var cache = null;
        var pending = null;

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

        function fillSubs() {
            var groups = (cache && cache[county.value]) || {};
            var names = Object.keys(groups).sort(function (a, b) { return a.localeCompare(b); });
            sub.innerHTML = '';
            sub.add(new Option(names.length ? 'Select sub-county' : 'No sub-counties found', ''));
            names.forEach(function (name) { sub.add(new Option(name, name)); });
            sub.disabled = names.length === 0;
            school.innerHTML = '<option value="">Choose a sub-county first</option>';
            school.disabled = true;
        }

        function fillSchools() {
            var groups = (cache && cache[county.value] && cache[county.value][sub.value]) || {};
            var names = [];
            var seen = {};
            Object.keys(groups).forEach(function (district) {
                groups[district].forEach(function (item) {
                    if (!seen[item[0]]) { seen[item[0]] = true; names.push(item[0]); }
                });
            });
            names.sort(function (a, b) { return a.localeCompare(b); });
            school.innerHTML = '';
            school.add(new Option(names.length ? 'Select school' : 'No schools found', ''));
            names.forEach(function (name) { school.add(new Option(name, name)); });
            school.add(new Option('My school is not listed', '__other'));
            school.disabled = false;
        }

        county.addEventListener('change', function () {
            sub.disabled = true;
            sub.innerHTML = '<option value="">Loading sub-counties...</option>';
            load().then(function () { fillSubs(); sub.focus(); });
        });

        sub.addEventListener('change', function () {
            fillSchools();
            school.focus();
        });

        form.addEventListener('submit', function (ev) {
            if (school.value === '__other') {
                var typed = (other.value || '').trim();
                if (typed === '') {
                    ev.preventDefault();
                    alert('Please type your school name.');
                    other.focus();
                    return;
                }
                hidden.value = typed;
            } else {
                hidden.value = school.value || '';
            }
        });

        if (county.value) {
            load().then(function () { fillSubs(); if (sub.value) fillSchools(); });
        }
    })();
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