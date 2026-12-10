<?php
header('Content-Type: text/html; charset=utf-8');
require 'helper.php';
require_once __DIR__ . '/analytics.php';
trackVisit();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Simple step-by-step guide on how to use the My Career Dream website.">
    <title>How to Use | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=38">
    <link rel="stylesheet" href="home.css?v=32">
    <link rel="stylesheet" href="mobile.css?v=2">
</head>
<body class="create-page guide-page">
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>How to use this website</p>
    </header>

    <main id="main" class="guide-wrap">
        <section class="guide-hero guide-hero--bold">
            <p class="guide-eyebrow">Help &amp; guidelines</p>
            <h2>How to use My Career Dream</h2>
            <p class="guide-summary">
                Follow these simple steps. You do not need any special skills — just click and read.
            </p>
            <div class="guide-quick">
                <a class="guide-quick-pill" href="#quick">Quick start</a>
                <a class="guide-quick-pill" href="#learner">For learners</a>
                <a class="guide-quick-pill" href="#teacher">For teachers &amp; schools</a>
                <a class="guide-quick-pill" href="#admin">For admins</a>
                <a class="guide-quick-pill" href="#faq">FAQ</a>
            </div>
        </section>

        <section id="quick" class="guide-section">
            <h2>Quick start (4 steps)</h2>
            <ol class="guide-steps-list">
                <li><strong>Discover</strong> — Play the <a href="quest.php">Career Escape Room</a> or take the <a href="quiz.php">career quiz</a>.</li>
                <li><strong>Explore</strong> — Read the <a href="careers.php">career guides</a>, open the <a href="career-toolkit.php">career toolkit</a> and <a href="compare.php">compare careers</a>, then choose <a href="subject-combinations.php">subject combinations</a> once you have created your profile.</li>
                <li><strong>Decide</strong> — <a href="create.php">Create your profile</a> and download your career card.</li>
                <li><strong>Get help</strong> — Visit <a href="support.php">support</a> or call <a href="tel:+254726542434">0726542434</a>.</li>
            </ol>
        </section>

        <section id="learner" class="guide-section">
            <h2>For learners (step by step)</h2>
            <h3 class="tk-sub">1. Create your career profile</h3>
            <p>Go to <a href="create.php">Get Started</a>. Enter your name, grade, and your county, sub-county and school, then the subjects and career you dream about. Click <strong>Save</strong>.</p>
            <h3 class="tk-sub">2. Get your career card</h3>
            <p>After saving, your profile page shows a digital card with your name, career, and a QR code. Click <strong>Download card</strong> or <strong>Share on WhatsApp</strong>.</p>
            <h3 class="tk-sub">3. Read career guides</h3>
            <p>Open <a href="careers.php">Career Guides</a>. Click any career to read what the work involves, subjects needed, the institutions you can apply to if you meet the entry requirements, and typical pay. See <a href="schools.php">study pathways</a> for the full list of institutions, colleges and schools.</p>
            <h3 class="tk-sub">4. Choose subject combinations</h3>
            <p>Open <a href="subject-combinations.php">Subject Combinations</a>. Pick a pathway (STEM, Social Sciences or Arts &amp; Sports Science) and browse combinations. Click a combination to see its careers and ask the advisor.</p>
            <h3 class="tk-sub">5. Ask the career advisor</h3>
            <p>On any combination page, scroll to <strong>Ask the career advisor</strong>. Type a question like "Tell me about Doctor" or click <strong>Rate my subjects</strong> to get career recommendations based on your grades.</p>
            <h3 class="tk-sub">6. Play the Career Escape Room</h3>
            <p>Open the <a href="quest.php">Career Escape Room</a>. Solve three career puzzles, collect the key digits and unlock the exit. Your discoveries also feed the advisor.</p>
            <h3 class="tk-sub">7. Use your phone</h3>
            <p>Open <a href="mobile.php">Mobile page</a> for a QR code that opens the site on your phone.</p>
        </section>

        <section id="find-school" class="guide-section">
            <h2>Finding your school</h2>
            <p>On the <a href="schools.php">Schools page</a>, scroll to <strong>Secondary schools by county</strong>.</p>
            <ol class="guide-steps-list">
                <li>Choose your <strong>county</strong> from the first list. Counties are grouped by region.</li>
                <li>Choose your <strong>sub-county</strong> from the second list.</li>
                <li>Type part of your school's name to filter the list, or scroll through all the schools in that sub-county.</li>
                <li>Select your school and press <strong>Enter</strong> (or click <strong>OPEN SCHOOL</strong>) to open its verified official website where available, otherwise its map pin.</li>
                <li>Use the <strong>Official website</strong> link on a card when shown. If a card shows <strong>Find info</strong> instead, that link searches for the school's own website or contact page.</li>
            </ol>
            <p>Every secondary school in Kenya is listed under its county and sub-county — no school is featured or
                ranked. The lists come from the Ministry of Education school records. Each school has a
                <strong>Location</strong> link (a map pin made from its recorded position). A direct
                <strong>Official website</strong> link is added only for schools whose website we have checked and
                verified; all others keep a clearly labelled <strong>Find info</strong> search link — we never guess
                or invent an official school website.
                If your school is missing, choose
                <strong>My school is not listed</strong> on the <a href="create.php">profile form</a> and type its name.</p>
        </section>

        <section id="institutions" class="guide-section">
            <h2>Institutions, colleges and universities</h2>
            <p>The <a href="schools.php">Schools page</a> includes a <strong>Study pathways</strong> section with three
                tabs. Use it to explore further study options:</p>
            <ul class="guide-list">
                <li><strong>Universities</strong> — all institutions are listed with their study areas, type and how to get in. Use the filters (study area, institution type, search) to narrow the list. Click a card to open that institution's <strong>course list</strong>.</li>
                <li><strong>Colleges</strong> — a short list of verified institutions in higher-learning colleges and technical institutes, plus a reference list of more names mentioned in educational listings.</li>
                <li><strong>Schools</strong> — the full directory of secondary schools is under <strong>Secondary schools by county</strong> below.</li>
            </ul>
            <p>Each university card keeps its <strong>Official website</strong> and <strong>Find info</strong> links, and each institution page lists courses where they could be verified from the official site.</p>
        </section>

        <section id="teacher" class="guide-section">
            <h2>For teachers &amp; schools</h2>
            <h3 class="tk-sub">1. Log in</h3>
            <p>Open <a href="school/login.php">School login</a> and sign in with the account your administrator created.
                School accounts only ever see their own learners.</p>
            <h3 class="tk-sub">2. Your school dashboard</h3>
            <p>The dashboard shows your learners, the careers and pathways they chose, learners by grade, and who has
                asked for guidance. Use <strong>Print this report</strong> for a clean paper copy.</p>
            <h3 class="tk-sub">3. Manage learners</h3>
            <p>Open <strong>Learners</strong> to search by name, code or career, filter by pathway or guidance request,
                view a learner's profile, or hide a profile from public view.</p>
            <h3 class="tk-sub">4. Add a learner</h3>
            <p>Open the <a href="create.php">profile form</a> and select your school. The learner then appears in your
                dashboard automatically.</p>
            <h3 class="tk-sub">5. Account settings</h3>
            <p>Use <strong>Settings</strong> to see your school details and change your password.</p>
            <h3 class="tk-sub">6. Onboard a new school</h3>
            <p>Go to <a href="schools.php">Schools</a> and submit a request, or register at
                <a href="school/register.php">School register</a>. An administrator will review it.</p>
        </section>

        <section id="admin" class="guide-section">
            <h2>For admins</h2>
            <p>Sign in at <a href="admin/login.php">Admin login</a>. From the dashboard you can:</p>
            <ul class="guide-list">
                <li>View career profiles, today's submissions, schools and counties.</li>
                <li>See bar graphs: most selected careers, pathways, students by grade, schools with enrolled students.</li>
                <li>Manage learners, schools and school requests.</li>
                <li>View analytics and audit logs, and export data.</li>
                <li>Use <strong>Teacher tools</strong> to print a report and open quick links.</li>
            </ul>
            <p>Admin bypass works only on localhost/LAN for quick local testing.</p>
        </section>

        <section id="faq" class="guide-section">
            <h2>Frequently asked questions</h2>
            <div class="guide-faq">
                <h4>Do I need to create a profile?</h4>
                <p>You do not need an account to use the discovery tools &mdash; the <a href="quiz.php">career quiz</a> and the <a href="quest.php">Career Escape Room</a>. You create a profile (through <a href="create.php">Get Started</a>) once you know the career you dream about &mdash; it saves your dream career and gives you a shareable card. To read the <a href="careers.php">career guides</a>, open the <a href="career-toolkit.php">career toolkit</a>, compare careers, or use the subject combinations and advisor, you need a profile first.</p>
                <h4>Is it free?</h4>
                <p>Yes — browsing, guides, toolkit, quiz, quest and combinations are all free.</p>
                <h4>Can I use it on my phone?</h4>
                <p>Yes. The site is mobile-friendly. Open <a href="mobile.php">Mobile page</a> for a QR code.</p>
                <h4>How do I print a page?</h4>
                <p>Press Ctrl+P (or Cmd+P). The print version removes menus and buttons automatically.</p>
                <h4>Where is my data stored?</h4>
                <p>In a secure database on the school/admin server. Admins can export it. Read the
                    <a href="privacy.php">Privacy Policy</a> for the full detail, including how to access, correct
                    or delete your data.</p>
                <h4>Can I delete my data?</h4>
                <p>Yes. A parent, guardian or school can ask us to correct or delete a learner's data at any time.
                    Email <a href="mailto:support@mycareerdream.co.ke">support@mycareerdream.co.ke</a> or call
                    <a href="tel:+254726542434">0726542434</a>.</p>
                <h4>I forgot my admin or school password. How do I reset it?</h4>
                <p>On the <a href="admin/login.php">admin login</a> or <a href="school/login.php">school login</a> page, click <strong>Forgot password?</strong> and enter the email address of your account. You will receive a secure reset link (valid for 60 minutes, usable once) &mdash; open it, choose a new password of at least 10 characters with at least one letter and one number, then sign in with the new password. If no email arrives on this local server (outgoing email may not be configured yet), ask the site administrator to retrieve the reset link from the server. Learner profiles do not have passwords &mdash; learners should ask their school or teacher for help; an administrator can also reset a school account from the admin panel under <strong>Schools</strong>.</p>
                <h4>Who do I contact for help?</h4>
                <p>Call <a href="tel:+254726542434">0726542434</a> or email <a href="mailto:support@mycareerdream.co.ke">support@mycareerdream.co.ke</a>.</p>
            </div>
        </section>

        <div class="guide-cta">
            <a class="guide-btn guide-btn-primary" href="index.php">BACK TO HOME</a>
            <a class="guide-btn guide-btn-outline" href="support.php">CONTACT SUPPORT</a>
        </div>
    </main>

    <footer class="guide-footer">My Future. My Choice. My Journey. &middot;
        <a href="privacy.php">Privacy Policy</a> &middot;
        <a href="terms.php">Terms of Use</a> &middot;
        <a href="support.php">Support</a></footer>
</body>
</html>
