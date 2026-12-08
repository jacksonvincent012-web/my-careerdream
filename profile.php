<?php header('Content-Type: text/html; charset=utf-8'); require 'db.php'; require 'helper.php';
$q = $pdo->prepare('SELECT l.*, p.* FROM career_profiles p JOIN learners l USING(learner_id) WHERE p.profile_slug=? AND l.status="approved"');
$q->execute([$_GET['s'] ?? '']); $d = $q->fetch();
if (!$d) { http_response_code(404); die('Profile not found.'); }

$d['career_reason'] = piiDecrypt((string) ($d['career_reason'] ?? ''));
$d['future_vision'] = piiDecrypt((string) ($d['future_vision'] ?? ''));
$d['inspiration'] = piiDecrypt((string) ($d['inspiration'] ?? ''));

$subs = $pdo->prepare('SELECT subject FROM learner_subjects WHERE learner_id=?'); $subs->execute([$d['learner_id']]); $subs = $subs->fetchAll(PDO::FETCH_COLUMN);
$sk = $pdo->prepare('SELECT skill FROM learner_skills WHERE learner_id=?'); $sk->execute([$d['learner_id']]); $sk = $sk->fetchAll(PDO::FETCH_COLUMN);

$comboQuery = $pdo->prepare('SELECT combo_code, pathway, track, subjects FROM learner_combinations WHERE learner_id=? ORDER BY id DESC LIMIT 1');
$comboQuery->execute([$d['learner_id']]);
$combo = $comboQuery->fetch();

$schoolName = 'Not specified';
if (!empty($d['school_id'])) {
    $sq = $pdo->prepare('SELECT school_name FROM schools WHERE school_id=?');
    $sq->execute([$d['school_id']]);
    $schoolName = $sq->fetchColumn() ?: 'Not specified';
} elseif (!empty($d['school_other'])) {
    $schoolName = $d['school_other'];
}

$gs = $pdo->prepare('SELECT slug FROM careers WHERE career_name=?');
$gs->execute([$d['career_name']]);
$guideSlug = $gs->fetchColumn();

$show_photo = (bool)$d['public_consent'];
$name = $d['preferred_name'] ?: $d['full_name'];
$photo = $show_photo && is_file(UPLOAD_DIR . $d['photo_file']) ? UPLOAD_URL . e($d['photo_file']) : 'assets/img/avatar.png';
$url = BASE_URL . '/profile.php?s=' . $d['profile_slug'];
$msg = " MY CAREER DREAM\n\nMeet {$name}.\n\n Dream Career: {$d['career_name']}\n Pathway: {$d['pathway']}\n\nRead why {$name} chose this career:\n{$url}\n\nMy Future  My Choice  My Journey";
$wa = 'https://wa.me/?text=' . rawurlencode($msg);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($name) ?>'s Career Dream | My Career Dream</title>
    <meta property="og:title" content="<?= e($name) ?> dreams of becoming: <?= e($d['career_name']) ?>">
    <meta property="og:description" content="Read why <?= e($name) ?> chose this career. My Future  My Choice  My Journey">
    <?php if ($show_photo): ?>
        <meta property="og:image" content="<?= UPLOAD_URL . e($d['photo_file']) ?>">
    <?php endif; ?>
    <meta property="og:url" content="<?= e($url) ?>">
    <link rel="stylesheet" href="style.css?v=38">
    <link rel="stylesheet" href="profile.css?v=28">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>My Future &middot; My Choice &middot; My Journey</p>
    </header>

    <main class="profile-wrap">
        <section class="profile-hero">
            <p class="guide-eyebrow">Learner career profile</p>
            <img class="profile-avatar" src="<?= $photo ?>" alt="Photo of <?= e($name) ?>">
            <h1><?= e($d['full_name']) ?></h1>
            <p class="profile-meta">
                <?= e($d['grade']) ?> &middot; <?= e($d['pathway']) ?> &middot; <?= e($d['learner_code']) ?>
            </p>

            <div class="profile-dream">
                <small>DREAM CAREER</small>
                <strong><?= e(strtoupper($d['career_name'])) ?></strong>
                <span class="pill"><?= e($d['pathway']) ?></span>
            </div>

            <div class="profile-actions">
                <a class="guide-btn guide-btn-primary" href="<?= e($wa) ?>" target="_blank" rel="noopener">SHARE ON WHATSAPP</a>
                <a class="guide-btn guide-btn-outline" href="card.php?s=<?= urlencode($d['profile_slug']) ?>&dl=1">DOWNLOAD CARD</a>
                <button class="guide-btn guide-btn-outline" id="copyBtn" data-url="<?= e($url) ?>">COPY LINK</button>
            </div>
        </section>

        <section class="profile-panel">
            <h2>Why I chose this career</h2>
            <blockquote><?= nl2br(e($d['career_reason'])) ?></blockquote>
        </section>

        <div class="profile-grid">
            <section class="profile-panel">
                <h2>Subjects I enjoy</h2>
                <?php if ($subs): ?>
                    <div class="profile-chips"><?php foreach ($subs as $s): ?><span><?= e($s) ?></span><?php endforeach; ?></div>
                <?php else: ?><p class="profile-empty">Not listed.</p><?php endif; ?>
            </section>

            <section class="profile-panel">
                <h2>My strengths</h2>
                <?php if ($sk): ?>
                    <div class="profile-chips"><?php foreach ($sk as $s): ?><span><?= e($s) ?></span><?php endforeach; ?></div>
                <?php else: ?><p class="profile-empty">Not listed.</p><?php endif; ?>
            </section>

            <?php if ($combo): ?>
                <section class="profile-panel">
                    <h2>My chosen combination</h2>
                    <p class="profile-combo-code"><?= e($combo['combo_code']) ?></p>
                    <p><?= e($combo['subjects']) ?></p>
                    <p class="profile-empty"><?= e($combo['pathway']) ?> &middot; <?= e($combo['track']) ?></p>
                    <a class="profile-inline" href="combination.php?code=<?= e($combo['combo_code']) ?>">See related careers &rarr;</a>
                </section>
            <?php endif; ?>

            <section class="profile-panel">
                <h2>My school</h2>
                <p><?= e($schoolName) ?></p>
                <p class="profile-empty"><?= e($d['county'] ?: 'County not specified') ?>
                    <?= $d['subcounty'] ? ' &middot; ' . e($d['subcounty']) : '' ?></p>
            </section>

            <?php if ($d['inspiration']): ?>
                <section class="profile-panel">
                    <h2>My inspiration</h2>
                    <p><?= e($d['inspiration']) ?></p>
                </section>
            <?php endif; ?>

            <?php if ($d['future_vision']): ?>
                <section class="profile-panel">
                    <h2>Where I see myself in 10 years</h2>
                    <blockquote><?= nl2br(e($d['future_vision'])) ?></blockquote>
                </section>
            <?php endif; ?>
        </div>

        <section class="profile-panel">
            <h2>Explore more</h2>
            <div class="profile-actions">
                <a class="guide-btn guide-btn-outline" href="<?= $guideSlug ? 'career.php?slug=' . e($guideSlug) : 'careers.php' ?>">CAREER GUIDE</a>
                <a class="guide-btn guide-btn-outline" href="career-toolkit.php">GUIDANCE TOOLKIT</a>
                <a class="guide-btn guide-btn-outline" href="quest.php">CAREER ESCAPE ROOM</a>
                <a class="guide-btn guide-btn-outline" href="subject-combinations.php">SUBJECT COMBINATIONS</a>
                <a class="guide-btn guide-btn-outline" href="index.php">BACK TO HOME</a>
            </div>
        </section>

        <footer class="profile-footer">MY FUTURE &middot; MY CHOICE &middot; MY JOURNEY<br><small>Mwalimu Kinyanjui &middot; CBE / ICT Champion</small></footer>
    </main>

    <script>
        document.getElementById('copyBtn').addEventListener('click', async e => {
            const b = e.currentTarget;
            try {
                await navigator.clipboard.writeText(b.dataset.url);
                b.textContent = 'LINK COPIED!';
            } catch {
                prompt('Copy this link:', b.dataset.url);
            }
        });

        const backgrounds = [
            "images/pexels-kisii-35994427.jpg",
            "images/pexels-nairobi-athletics-9142229.jpg",
            "images/pexels-nairobi-35839372.jpg",
            "images/pexels-kishumundu-9223236.jpg",
            "images/pexels-kenya-scouts-18283970.jpg"
        ];
        backgrounds.forEach(src => { const img = new Image(); img.src = src; });
        let i = 0;
        setInterval(() => {
            document.documentElement.style.setProperty('--bg-url', `url("${backgrounds[i]}")`);
            i = (i + 1) % backgrounds.length;
        }, 10000);
    </script>
</body>

</html>
