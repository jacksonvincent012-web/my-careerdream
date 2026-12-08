<?php
http_response_code(404);
header('Content-Type: text/html; charset=utf-8');
require 'helper.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Page not found | My Career Dream</title>
    <link rel="icon" type="image/png" href="favicon.png">
    <link rel="stylesheet" href="style.css?v=37">
    <link rel="stylesheet" href="home.css?v=31">
    <link rel="stylesheet" href="mobile.css?v=2">
</head>
<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Page not found</p>
    </header>

    <main class="guide-wrap">
        <section class="guide-hero guide-hero--bold">
            <p class="guide-eyebrow">404</p>
            <h2>We could not find that page</h2>
            <p class="guide-summary">
                The link may be broken, or the page may have moved. Try one of these instead.
            </p>
        </section>

        <section class="guide-section">
            <h2>Popular pages</h2>
            <ul class="guide-list">
                <li><a href="index.php">Home</a> — start here.</li>
                <li><a href="careers.php">Career guides</a> — 199 careers explained.</li>
                <li><a href="subject-combinations.php">Subject combinations</a> — all 415 combinations.</li>
                <li><a href="career-toolkit.php">Career toolkit</a> — subjects and pathways.</li>
                <li><a href="quest.php">Career Escape Room</a> — play and discover.</li>
                <li><a href="create.php">Create a profile</a> — get your career card.</li>
                <li><a href="help.php">How to use the site</a>.</li>
                <li><a href="support.php">Support and help desk</a>.</li>
            </ul>
        </section>

        <section class="guide-section">
            <h2>Search for a career</h2>
            <form class="guide-search" action="careers.php" method="get">
                <input type="search" name="q" placeholder="e.g. Doctor, Pilot, Accountant" aria-label="Search careers">
                <button type="submit">SEARCH</button>
            </form>
        </section>

        <div class="guide-cta">
            <a class="guide-btn guide-btn-primary" href="index.php">BACK TO HOME</a>
            <a class="guide-btn guide-btn-outline" href="support.php">CONTACT SUPPORT</a>
        </div>
    </main>

    <footer class="guide-footer">
        My Future. My Choice. My Journey. &middot;
        <a href="privacy.php">Privacy</a> &middot;
        <a href="terms.php">Terms</a>
    </footer>
</body>
</html>
