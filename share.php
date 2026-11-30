<?php header('Content-Type: text/html; charset=utf-8'); require 'db.php'; require 'helper.php';
$q = $pdo->prepare('SELECT l.full_name,l.preferred_name,l.grade,l.photo_file,p.career_name,p.pathway,p.profile_slug,p.public_consent FROM career_profiles p JOIN learners l USING(learner_id) WHERE p.profile_slug=? AND l.status="approved"');
$q->execute([$_GET['s'] ?? '']); $d = $q->fetch();
if (!$d) { http_response_code(404); die('Profile not found.'); }

$cq = $pdo->prepare('SELECT combo_code, subjects FROM learner_combinations WHERE learner_id=(SELECT learner_id FROM career_profiles WHERE profile_slug=?) ORDER BY id DESC LIMIT 1');
$cq->execute([$d['profile_slug']]);
$combo = $cq->fetch();

$name = $d['preferred_name'] ?: $d['full_name'];
$url  = BASE_URL . '/profile.php?s=' . $d['profile_slug'];
$photo = ($d['public_consent'] && is_file(UPLOAD_DIR . $d['photo_file']))
    ? UPLOAD_URL . e($d['photo_file']) : 'assets/img/avatar.png';
$msg  = " MY CAREER DREAM\n\nMeet {$name}.\n\n Dream Career: {$d['career_name']}\n Pathway: {$d['pathway']}\n\nRead why {$name} chose this career:\n{$url}\n\nMy Future  My Choice  My Journey";
$wa   = 'https://wa.me/?text=' . rawurlencode($msg);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Your Career Dream is Ready! | My Career Dream</title>
    <link rel="stylesheet" href="style.css?v=31">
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
            <p class="guide-eyebrow">Profile complete</p>
            <h2>Your career dream is ready!</h2>
            <img class="profile-avatar" src="<?= $photo ?>" alt="Photo of <?= e($name) ?>">
            <h1><?= e($name) ?></h1>
            <p class="profile-meta"><?= e($d['grade']) ?> &middot; <?= e($d['pathway']) ?></p>
            <div class="profile-dream">
                <small>DREAM CAREER</small>
                <strong><?= e(strtoupper($d['career_name'])) ?></strong>
                <span class="pill"><?= e($d['pathway']) ?></span>
            </div>
            <?php if ($combo): ?>
                <p class="profile-meta">Combination <?= e($combo['combo_code']) ?> &middot; <?= e($combo['subjects']) ?></p>
            <?php endif; ?>
            <p class="profile-meta">Nothing is sent automatically. You choose who receives your profile.</p>
        </section>

        <section class="profile-panel">
            <h2>Share your profile</h2>
            <div class="profile-actions">
                <a class="guide-btn guide-btn-primary" href="<?= e($wa) ?>" target="_blank" rel="noopener">SHARE ON WHATSAPP</a>
                <a class="guide-btn guide-btn-outline" href="card.php?s=<?= urlencode($d['profile_slug']) ?>&dl=1">DOWNLOAD CARD</a>
                <button class="guide-btn guide-btn-outline" id="copyBtn" data-url="<?= e($url) ?>">COPY LINK</button>
                <a class="guide-btn guide-btn-outline" href="<?= e($url) ?>">VIEW PUBLIC PROFILE</a>
            </div>
        </section>

        <section class="profile-panel">
            <h2>What happens next?</h2>
            <p>Your profile can be viewed by anyone with the link. Your school can approve or hide profiles from its
                dashboard. You can also download your career card and share it with a parent, teacher or friend.</p>
            <div class="profile-actions">
                <a class="guide-btn guide-btn-outline" href="career-toolkit.php">GUIDANCE TOOLKIT</a>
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
    </script>
</body>

</html>
