<?php
header('Content-Type: text/html; charset=utf-8');
require 'helper.php';
require_once __DIR__ . '/analytics.php';
trackVisit();
$updated = '7 December 2026';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="How My Career Dream collects, uses, stores and protects learner information under the Kenya Data Protection Act 2019.">
    <title>Privacy Policy | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=37">
    <link rel="stylesheet" href="home.css?v=31">
    <link rel="stylesheet" href="mobile.css?v=2">
</head>
<body class="create-page guide-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Privacy policy</p>
    </header>

    <main class="guide-wrap">
        <section class="guide-hero guide-hero--bold">
            <p class="guide-eyebrow">Legal &amp; data protection</p>
            <h2>Privacy Policy</h2>
            <p class="guide-summary">
                This policy explains what information My Career Dream collects, why we collect it,
                who can see it, how long we keep it, and the rights you have over it.
            </p>
            <div class="guide-quick">
                <a class="guide-quick-pill" href="#collect">What we collect</a>
                <a class="guide-quick-pill" href="#why">Why we collect it</a>
                <a class="guide-quick-pill" href="#children">Children's data</a>
                <a class="guide-quick-pill" href="#share">Who sees it</a>
                <a class="guide-quick-pill" href="#rights">Your rights</a>
                <a class="guide-quick-pill" href="#contact">Contact</a>
            </div>
            <p class="guide-note">Last updated: <?= e($updated) ?></p>
        </section>

        <section class="guide-section">
            <h2>1. Who we are</h2>
            <p>
                My Career Dream ("we", "us", "the service") is a career-guidance website for learners,
                parents, teachers and schools in Kenya. For the purposes of the
                <strong>Kenya Data Protection Act, 2019</strong>, we are the <strong>data controller</strong>
                for the personal data described in this policy.
            </p>
            <p>
                Contact for privacy matters:
                <a href="mailto:support@mycareerdream.co.ke">support@mycareerdream.co.ke</a> ·
                <a href="tel:+254726542434">0726542434</a>.
            </p>
        </section>

        <section id="collect" class="guide-section">
            <h2>2. What information we collect</h2>
            <p>We only collect what is needed to provide career guidance. Depending on how you use the site, this may include:</p>
            <ul class="guide-list">
                <li><strong>Learner details</strong> — full name, preferred name, gender, age, grade, county, sub-county and school.</li>
                <li><strong>Career profile</strong> — the career you choose, your reason for choosing it, your pathway, subjects, skills, inspiration and future plans.</li>
                <li><strong>Subject combination</strong> — the combination code you select, if any.</li>
                <li><strong>Photo</strong> — only if one is uploaded for a career card.</li>
                <li><strong>Consent records</strong> — whether a guardian or school representative gave permission, and whether public sharing was allowed.</li>
                <li><strong>Account details for staff</strong> — name, email address and a securely hashed password for admin and school users.</li>
                <li><strong>Technical data</strong> — a session cookie that keeps you logged in, plus basic server logs (IP address, browser type, pages requested) used for security and troubleshooting.</li>
                <li><strong>Messages you send us</strong> — anything you type into the career advisor or send to the help desk.</li>
            </ul>
            <p class="guide-note">
                We do <strong>not</strong> collect payment details, national ID numbers, health records or precise location.
                We do not use advertising or third-party tracking cookies.
            </p>
        </section>

        <section id="why" class="guide-section">
            <h2>3. Why we collect it and our lawful basis</h2>
            <ul class="guide-list">
                <li><strong>To create and display a career profile and career card</strong> — with consent.</li>
                <li><strong>To give career guidance and recommendations</strong> — based on the subjects and grades you provide.</li>
                <li><strong>To let a school or teacher support its own learners</strong> — with consent and limited to that school.</li>
                <li><strong>To produce anonymised statistics</strong> (for example, the most-chosen careers) — using aggregated data that does not identify any individual.</li>
                <li><strong>To keep the service secure</strong> — detecting abuse, fraud and unauthorised access (legitimate interest).</li>
                <li><strong>To meet legal obligations</strong> — such as responding to a lawful request from a competent authority.</li>
            </ul>
        </section>

        <section id="children" class="guide-section">
            <h2>4. Children's data</h2>
            <p>
                Most of our users are learners under 18. We treat their data as sensitive.
            </p>
            <ul class="guide-list">
                <li>A career profile for a learner under 18 can only be created with the permission of a parent, guardian or authorised school representative. This is the consent checkbox on the <a href="create.php">profile form</a>.</li>
                <li>We ask for the minimum: we do not require a learner's home address, phone number or email address.</li>
                <li>A learner's photo and career card are <strong>private by default</strong>. They are only shown publicly if the guardian or school ticks the separate public-sharing consent box.</li>
                <li>A guardian or school can ask us to correct or delete a learner's data at any time (see <a href="#rights">Your rights</a>).</li>
            </ul>
        </section>

        <section class="guide-section">
            <h2>5. Cookies and sessions</h2>
            <p>
                We use one essential cookie - a PHP session cookie - to keep staff logged in, to protect forms
                against cross-site request forgery, and to apply simple anti-spam limits. It is removed when
                you close your browser or log out.
                We do not use advertising, analytics or social-media tracking cookies.
                We do keep our own simple count of page views - the page name, any search words, the
                referring website and a one-way hash of the visitor's IP address - so we know which career
                guides are useful and which pages need improving. These counts contain no names or contact
                details, are never sold, and are never shared with advertisers.
            </p>
        </section>

        <section id="share" class="guide-section">
            <h2>6. Who can see your information</h2>
            <ul class="guide-list">
                <li><strong>You</strong> — through your profile page and career card.</li>
                <li><strong>Your school</strong> — school staff can only see learners linked to their own school. They cannot see other schools' learners.</li>
                <li><strong>Site administrators</strong> — for support, moderation and producing reports.</li>
                <li><strong>Anyone</strong> — but only the public career card, and only where public-sharing consent was given. No other personal data is public.</li>
            </ul>
            <p>
                We do <strong>not</strong> sell personal data, and we do not share it with advertisers.
                We may share data with a hosting provider that stores it on our behalf under a duty of confidentiality,
                or where the law requires it.
            </p>
        </section>

        <section class="guide-section">
            <h2>7. How long we keep it</h2>
            <ul class="guide-list">
                <li><strong>Career profiles</strong> — kept while the learner is using the service, and for up to 24 months after the last activity, then deleted or anonymised.</li>
                <li><strong>Staff accounts</strong> — kept while the account is active, then deleted within 90 days of closure.</li>
                <li><strong>Server logs</strong> — kept for up to 90 days for security purposes.</li>
                <li><strong>Page-view counts</strong> - kept for up to 12 months, then deleted in bulk.</li>
                <li><strong>Consent records</strong> — kept for as long as the related profile exists, so we can show that consent was given.</li>
            </ul>
        </section>

        <section class="guide-section">
            <h2>8. How we protect it</h2>
            <ul class="guide-list">
                <li>Passwords are stored using one-way hashing — we never store them in plain text.</li>
                <li>School accounts are restricted to their own learners.</li>
                <li>Forms are protected against cross-site request forgery, and logins are rate-limited.</li>
                <li>Access to the admin area requires a login.</li>
                <li>Sensitive learner answers (for example the reason for choosing a career) are encrypted before they are stored, using AES-256-GCM with a key kept on the server.</li>
                <li>Database backups are encrypted before they are written to the backups folder.</li>
                <li>We keep the software updated and take regular backups.</li>
            </ul>
            <p class="guide-note">
                No system is perfectly secure. If a breach affects your data, we will notify affected users and the
                Office of the Data Protection Commissioner as required by law.
            </p>
        </section>

        <section id="rights" class="guide-section">
            <h2>9. Your rights</h2>
            <p>Under the Data Protection Act, 2019 you have the right to:</p>
            <ul class="guide-list">
                <li><strong>Be informed</strong> about how your data is used — this page does that.</li>
                <li><strong>Access</strong> a copy of the personal data we hold about you.</li>
                <li><strong>Correct</strong> data that is inaccurate, out of date or incomplete.</li>
                <li><strong>Delete</strong> your data where there is no lawful reason for us to keep it.</li>
                <li><strong>Object</strong> to processing, or ask us to restrict it.</li>
                <li><strong>Withdraw consent</strong> at any time — for example, withdraw permission to show a career card publicly.</li>
                <li><strong>Receive your data</strong> in a portable, machine-readable format.</li>
                <li><strong>Complain</strong> to the Office of the Data Protection Commissioner.</li>
            </ul>
            <p>
                To exercise any of these rights, email
                <a href="mailto:support@mycareerdream.co.ke">support@mycareerdream.co.ke</a> or call
                <a href="tel:+254726542434">0726542434</a>. We will respond within 30 days.
                We may ask for proof of identity, or proof of guardianship for a learner under 18.
            </p>
            <p>
                If you are not satisfied with our response, you may complain to the
                <strong>Office of the Data Protection Commissioner (Kenya)</strong> at
                <a href="https://www.odpc.go.ke" target="_blank" rel="noopener">www.odpc.go.ke</a>.
            </p>
        </section>

        <section class="guide-section">
            <h2>10. Public career cards</h2>
            <p>
                A career card shows a learner's name, dream career and a QR code. It is private unless the guardian
                or school gives separate public-sharing consent. Public consent can be withdrawn at any time by
                contacting us, after which the card is no longer publicly accessible.
            </p>
        </section>

        <section class="guide-section">
            <h2>11. Changes to this policy</h2>
            <p>
                We may update this policy as the service grows. The "last updated" date at the top will change,
                and significant changes will be announced on the site. Continued use after an update means you accept
                the revised policy.
            </p>
        </section>

        <section id="contact" class="guide-section">
            <h2>12. Contact us</h2>
            <div class="guide-faq">
                <h4>Privacy and data requests</h4>
                <p><a href="mailto:support@mycareerdream.co.ke">support@mycareerdream.co.ke</a> · <a href="tel:+254726542434">0726542434</a></p>
                <h4>General support</h4>
                <p><a href="support.php">Visit the support page</a> for manuals, FAQs and the help desk.</p>
                <h4>Supervisory authority</h4>
                <p>Office of the Data Protection Commissioner, Kenya — <a href="https://www.odpc.go.ke" target="_blank" rel="noopener">www.odpc.go.ke</a></p>
            </div>
        </section>

        <div class="guide-cta">
            <a class="guide-btn guide-btn-primary" href="index.php">BACK TO HOME</a>
            <a class="guide-btn guide-btn-outline" href="terms.php">TERMS OF USE</a>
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
