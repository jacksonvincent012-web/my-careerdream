<?php header('Content-Type: text/html; charset=utf-8'); require 'db.php'; require 'helper.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Support &amp; Resources | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=36">
    <link rel="stylesheet" href="home.css?v=30">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page">
    <header class="site-header">
        <div class="site-header-inner">
            <a class="brand" href="index.php"><span class="brand-mark">MCD</span><span class="brand-name">MY CAREER DREAM</span></a>
            <nav class="site-nav" aria-label="Primary">
                <a href="index.php">Home</a>
                <a href="careers.php">Career Guides</a>
                <a href="subject-combinations.php">Combinations</a>
                <a href="career-toolkit.php">Toolkit</a>
                <a href="schools.php">Schools</a>
                <a href="support.php">Support</a> <a href="help.php">How to use</a>
            </nav>
            <div class="site-header-actions">
                <a class="btn ghost" href="school/login.php">School Login</a>
                <a class="btn primary" href="create.php">Get Started</a>
            </div>
        </div>
    </header>

    <main class="landing-main" style="max-width: 1100px;">
        <section class="module-section" id="helpdesk">
            <div class="section-heading">
                <p class="guide-eyebrow">Support &amp; training</p>
                <h2>Help when you need it</h2>
                <p>Comprehensive support services to ensure successful use of My Career Dream across your institution.</p>
            </div>
            <div class="support-grid">
                <div class="support-card">
                    <h3>24/7 help desk</h3>
                    <p>Round-the-clock support for technical assistance and issue resolution.</p>
                    <p><strong><a href="tel:+254726542434">0726542434</a></strong><br><a href="mailto:support@mycareerdream.co.ke">support@mycareerdream.co.ke</a></p>
                </div>
                <div class="support-card">
                    <h3>Training videos</h3>
                    <p>Step-by-step guides for learners, parents and teachers.</p>
                    <a href="#videos">View training videos &rarr;</a>
                </div>
                <div class="support-card">
                    <h3>Manuals</h3>
                    <p>Detailed guides for navigating and troubleshooting the system.</p>
                    <a href="#manuals">View manuals &rarr;</a>
                </div>
            </div>
        </section>

        <section class="guide-section" id="videos">
            <h2>Training videos</h2>
            <p>Step-by-step guides to effectively use My Career Dream features and modules.</p>
            <ul class="guide-list">
                <li><a href="create.php">How to create a career profile</a></li>
                <li><a href="subject-combinations.php">How to choose a subject combination</a></li>
                <li><a href="create.php">How to download and share your career card</a></li>
                <li><a href="school/login.php">How schools approve and manage learner profiles</a></li>
            </ul>
            <p class="guide-note">Videos will be added as the platform grows.</p>
        </section>

        <section class="guide-section" id="manuals">
            <h2>Manuals</h2>
            <p>Detailed guides for easy navigation and troubleshooting.</p>
            <ul class="guide-list">
                <li><a href="create.php">Learner guide: creating your career profile</a></li>
                <li><a href="subject-combinations.php">Teacher guide: supporting learners with combinations</a></li>
                <li><a href="school/register.php">School admin guide: onboarding and managing learners</a></li>
            </ul>
        </section>

        <section class="guide-section" id="faq">
            <h2>Frequently asked questions</h2>
            <div class="faq-list">
                <details><summary>What is My Career Dream?</summary><p>A career guidance platform for Kenyan learners. It helps you explore careers, understand subject combinations, build a profile and share a career card.</p></details>
                <details><summary>Who will use My Career Dream?</summary><p>Learners, parents, teachers and school administrators.</p></details>
                <details><summary>How do I create a profile?</summary><p>Go to "Create My Career Profile", fill in your details, upload a photo, choose a career and submit. You will receive a shareable link and a downloadable card.</p></details>
                <details><summary>How do I download my career card?</summary><p>Open your profile or share page and click "Download card".</p></details>
                <details><summary>What if my school is not listed?</summary><p>Choose "My school is not listed" in the form and type the school name. An administrator can add it later.</p></details>
                <details><summary>How do I choose a subject combination?</summary><p>Browse the subject combinations page, filter by pathway or track, and read the career paths linked to each combination.</p></details>
                <details><summary>Is My Career Dream mandatory?</summary><p>No. It is a voluntary guidance tool to support learners and schools.</p></details>
            </div>
        </section>

        <section class="guide-section" id="onboard">
            <h2>Onboard your institution</h2>
            <p>Schools can register to manage learner profiles, approve or hide profiles, and view pathway statistics.</p>
            <div class="tk-actions">
                <a class="guide-btn guide-btn-primary" href="school/register.php">REGISTER SCHOOL</a>
                <a class="guide-btn guide-btn-outline" href="school/login.php">SCHOOL LOGIN</a>
                <a class="guide-btn guide-btn-outline" href="admin/login.php">ADMIN LOGIN</a>
                <a class="guide-btn guide-btn-outline" href="admin/dashboard.php">ADMIN DASHBOARD</a>
            </div>
        </section>

        <div class="guide-cta">
            <a class="guide-btn guide-btn-primary" href="index.php">BACK TO HOME</a>
        </div>
    </main>

    <footer class="site-footer">
        <div class="footer-grid">
            <div>
                <h3>My Career Dream</h3>
                <p>Empowering Kenya's learners through career guidance, pathway planning and shareable career profiles.</p>
            </div>
            <div>
                <h3>Quick links</h3>
                <ul>
                    <li><a href="careers.php">Career Guides</a></li>
                    <li><a href="subject-combinations.php">Subject Combinations</a></li>
                    <li><a href="career-toolkit.php">Career Toolkit</a></li>
                    <li><a href="scholarships.php">Scholarships</a></li>
                    <li><a href="testimonials.php">Testimonials</a></li>
                    <li><a href="support.php">Support</a> <a href="help.php">How to use</a></li>
                </ul>
            </div>
            <div>
                <h3>Help</h3>
                <ul>
                    <li><a href="support.php#faq">FAQ</a></li>
                    <li><a href="support.php#manuals">Manuals</a></li>
                    <li><a href="support.php#videos">Training videos</a></li>
                </ul>
            </div>
            <div>
                <h3>Location</h3>
                <p>Nairobi, Kenya</p>
                <p><a href="tel:+254726542434">0726542434</a></p>
                <p><a href="mailto:support@mycareerdream.co.ke">support@mycareerdream.co.ke</a></p>
            </div>
        </div>
        <p class="footer-copy">&copy; Copyright 2026 - All rights reserved - My Career Dream &middot;
            <a href="privacy.php">Privacy Policy</a> &middot;
            <a href="terms.php">Terms of Use</a> &middot;
            <a href="help.php">How to use</a></p>
    </footer>
</body>

</html>
