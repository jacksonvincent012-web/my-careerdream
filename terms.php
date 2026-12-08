<?php
header('Content-Type: text/html; charset=utf-8');
require 'helper.php';
require_once __DIR__ . '/analytics.php';
trackVisit();
$updated = '4 December 2026';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Terms of use for the My Career Dream career-guidance website.">
    <title>Terms of Use | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=37">
    <link rel="stylesheet" href="home.css?v=31">
    <link rel="stylesheet" href="mobile.css?v=2">
</head>
<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Terms of use</p>
    </header>

    <main class="guide-wrap">
        <section class="guide-hero guide-hero--bold">
            <p class="guide-eyebrow">Legal</p>
            <h2>Terms of Use</h2>
            <p class="guide-summary">
                These terms explain the rules for using My Career Dream. By using the site you agree to them.
            </p>
            <div class="guide-quick">
                <a class="guide-quick-pill" href="#service">The service</a>
                <a class="guide-quick-pill" href="#accounts">Accounts</a>
                <a class="guide-quick-pill" href="#use">Acceptable use</a>
                <a class="guide-quick-pill" href="#content">Your content</a>
                <a class="guide-quick-pill" href="#liability">Liability</a>
            </div>
            <p class="guide-note">Last updated: <?= e($updated) ?></p>
        </section>

        <section id="service" class="guide-section">
            <h2>1. About the service</h2>
            <p>
                My Career Dream provides career information, subject-combination guidance, career profiles,
                a digital career card and learning games for learners, parents, teachers and schools in Kenya.
            </p>
            <p class="guide-note">
                <strong>Career guidance is advice, not a guarantee.</strong> Career information, salary ranges and
                demand indicators are general guidance based on public sources. They may change, and they do not
                promise admission, employment or any particular outcome.
            </p>
        </section>

        <section id="accounts" class="guide-section">
            <h2>2. Accounts and logins</h2>
            <ul class="guide-list">
                <li>Learners do not need an account to browse the site.</li>
                <li>Admin and school accounts are issued by the site administrators.</li>
                <li>You must keep your login details private and must not share your account.</li>
                <li>You are responsible for activity carried out under your account.</li>
                <li>Tell us immediately if you think your account has been accessed without permission.</li>
            </ul>
        </section>

        <section id="use" class="guide-section">
            <h2>3. Acceptable use</h2>
            <p>You agree <strong>not</strong> to:</p>
            <ul class="guide-list">
                <li>Submit false information, or create a profile for someone without their consent.</li>
                <li>Upload photos or content that are unlawful, abusive, or that you do not have permission to use.</li>
                <li>Attempt to access another learner's, school's or administrator's data.</li>
                <li>Probe, scan or test the security of the site without written permission.</li>
                <li>Use automated tools to scrape, overload or disrupt the service.</li>
                <li>Copy, resell or republish the site's content as your own product.</li>
                <li>Use the service for advertising, spam or any unlawful purpose.</li>
            </ul>
            <p>We may suspend or remove access for anyone who breaks these rules.</p>
        </section>

        <section id="content" class="guide-section">
            <h2>4. Learner content and consent</h2>
            <ul class="guide-list">
                <li>A profile for a learner under 18 requires the permission of a parent, guardian or authorised school representative.</li>
                <li>You confirm that the information you submit is accurate and that you have the right to submit it.</li>
                <li>Career cards are private by default and only become public with separate consent.</li>
                <li>You can ask us to correct or delete learner data at any time — see the <a href="privacy.php">Privacy Policy</a>.</li>
            </ul>
        </section>

        <section class="guide-section">
            <h2>5. Our content and intellectual property</h2>
            <p>
                The design, text, code and graphics of My Career Dream are protected by copyright and belong to
                the project or its licensors. Career information is provided for personal, educational and
                non-commercial use. You may print or share a learner's own career card. You may not republish
                substantial parts of the site without permission.
            </p>
            <p>
                Third-party components (for example the QR-code library, the Poppins font and photographs) remain
                the property of their owners and are used under their respective licences, listed in
                <a href="credits.php">credits and attributions</a>.
            </p>
        </section>

        <section class="guide-section">
            <h2>6. Links to other websites</h2>
            <p>
                The site links to universities, professional bodies and government agencies. We do not control those
                websites and are not responsible for their content, accuracy or privacy practices.
            </p>
        </section>

        <section class="guide-section">
            <h2>7. Availability</h2>
            <p>
                We aim to keep the service available, but we do not guarantee uninterrupted access. We may suspend
                the service for maintenance, updates or security reasons.
            </p>
        </section>

        <section id="liability" class="guide-section">
            <h2>8. Limitation of liability</h2>
            <p>
                To the extent permitted by law, My Career Dream is not liable for indirect or consequential loss,
                or for decisions made in reliance on general career information. Nothing in these terms limits
                rights you have under Kenyan law that cannot be excluded.
            </p>
        </section>

        <section class="guide-section">
            <h2>9. Changes to these terms</h2>
            <p>
                We may update these terms from time to time. The "last updated" date will change, and continued use
                of the site means you accept the revised terms.
            </p>
        </section>

        <section class="guide-section">
            <h2>10. Governing law and contact</h2>
            <p>
                These terms are governed by the laws of Kenya. Questions about these terms:
                <a href="mailto:support@mycareerdream.co.ke">support@mycareerdream.co.ke</a> ·
                <a href="tel:+254726542434">0726542434</a>.
            </p>
        </section>

        <div class="guide-cta">
            <a class="guide-btn guide-btn-primary" href="index.php">BACK TO HOME</a>
            <a class="guide-btn guide-btn-outline" href="privacy.php">PRIVACY POLICY</a>
            <a class="guide-btn guide-btn-outline" href="help.php">HOW TO USE</a>
        </div>
    </main>

    <footer class="guide-footer">
        My Future. My Choice. My Journey. ·
        <a href="privacy.php">Privacy</a> ·
        <a href="terms.php">Terms</a> ·
        <a href="support.php">Support</a>
    </footer>
</body>
</html>
