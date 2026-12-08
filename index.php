<?php header('Content-Type: text/html; charset=utf-8'); require 'db.php'; require 'helper.php';

$careerCount = (int)$pdo->query('SELECT COUNT(*) FROM careers')->fetchColumn();
$profileCount = (int)$pdo->query('SELECT COUNT(*) FROM career_profiles')->fetchColumn();
$schoolCount = (int)$pdo->query('SELECT COUNT(*) FROM schools')->fetchColumn();
$countyCount = (int)$pdo->query('SELECT COUNT(DISTINCT county) FROM learners')->fetchColumn();
$combinationCount = 0;
foreach ([require __DIR__ . '/stem_combinations_data.php', require __DIR__ . '/social_sciences_combinations_data.php', require __DIR__ . '/subject_combinations_data.php'] as $set) {
    $combinationCount += count($set['combinations']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="My Career Dream helps Kenyan learners discover careers, choose subject combinations and build a shareable career profile.">
    <title>My Career Dream | My Future, My Choice, My Journey</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=38">
    <link rel="stylesheet" href="home.css?v=32">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page landing-page">
    <a class="skip-link" href="#main">Skip to content</a>
    <header class="site-header">
        <div class="site-header-inner">
            <a class="brand" href="index.php">
                <span class="brand-mark"><img src="images/logo-64.png" alt="My Career Dream logo"></span>
                <span class="brand-name">MY CAREER DREAM</span>
            </a>
            <nav class="site-nav" aria-label="Primary">
                <a href="index.php">Home</a>
                <a href="careers.php">Career Guides</a>
                <a href="subject-combinations.php">Combinations</a>
                <a href="career-toolkit.php">Toolkit</a>
                <a href="schools.php">Schools</a>
                <a href="support.php">Support</a> <a href="help.php">Help</a>
            </nav>
            <div class="site-header-actions">
                <a class="btn ghost" href="school/login.php">School Login</a>
                <a class="btn primary" href="create.php">Get Started</a>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <p class="hero-eyebrow">Kenyan learners &middot; Career discovery &middot; 2026</p>
            <h1>Discover your dream career.</h1>
            <p class="hero-lead">
                Create your career profile, explore subject combinations, generate a digital career card and share
                your journey with your parent, teacher or school.
            </p>

            <div class="hero-stats">
                <div><b><?= $careerCount ?></b><span>Career guides</span></div>
                <div><b><?= $combinationCount ?></b><span>Subject combinations</span></div>
                <div><b><?= $profileCount ?></b><span>Career profiles</span></div>
                <div><b><?= $schoolCount ?></b><span>Schools onboarded</span></div>
            </div>
        </div>
    </section>

    <main id="main" class="landing-main">
        <section class="module-section">
            <div class="section-heading">
                <p class="guide-eyebrow">How it works</p>
                <h2>Just 4 simple steps</h2>
                <p>From discovering your interests to holding your career card.</p>
            </div>
            <div class="module-grid">
                <a class="module-card" href="quiz.php">
                    <span class="module-step">STEP 1</span>
                    <span class="module-icon">&#127918;</span>
                    <h3>Discover</h3>
                    <p>Play the Career Escape Room or take the quiz to find careers that fit you.</p>
                </a>
                <a class="module-card" href="careers.php">
                    <span class="module-step">STEP 2</span>
                    <span class="module-icon">&#128218;</span>
                    <h3>Explore</h3>
                    <p>Read career guides and see which subjects and combinations lead there.</p>
                </a>
                <a class="module-card" href="create.php">
                    <span class="module-step">STEP 3</span>
                    <span class="module-icon">&#127919;</span>
                    <h3>Decide</h3>
                    <p>Pick your path, create your profile and download your career card.</p>
                </a>
                <a class="module-card" href="support.php">
                    <span class="module-step">STEP 4</span>
                    <span class="module-icon">&#128222;</span>
                    <h3>Get help</h3>
                    <p>Toolkit, schools, manuals and the help desk — whenever you need them.</p>
                </a>
            </div>
        </section>
        <section class="impact-section">
            <div class="impact-grid">
                <div>
                    <h2>Empowering learners through career guidance</h2>
                    <p>
                        My Career Dream helps learners understand their interests, choose the right pathway and subjects,
                        and connect with their school. Every profile created builds a clearer picture of the careers
                        Kenyan learners are choosing.
                    </p>
    
                </div>
                <div class="impact-stats">
                    <div><b><?= $profileCount ?></b><span>Career profiles</span></div>
                    <div><b><?= $careerCount ?></b><span>Career guides</span></div>
                    <div><b><?= $countyCount ?></b><span>Counties reached</span></div>
                    <div><b><?= $schoolCount ?></b><span>Schools onboarded</span></div>
                </div>
            </div>
        </section>

        <section class="support-section">
            <div class="section-heading">
                <p class="guide-eyebrow">Support &amp; training</p>
                <h2>Help when you need it</h2>
                <p>Comprehensive support services to ensure successful use of My Career Dream across your institution.</p>
            </div>
            <div class="support-grid">
                <div class="support-card">
                    <h3>Training videos</h3>
                    <p>Step-by-step guides for learners, parents and teachers.</p>
                    <a href="support.php#videos">Read more &rarr;</a>
                </div>
                <div class="support-card">
                    <h3>24/7 help desk</h3>
                    <p>Round-the-clock support for technical assistance.</p>
                    <a href="support.php#helpdesk">Read more &rarr;</a>
                </div>
                <div class="support-card">
                    <h3>Manuals</h3>
                    <p>Detailed guides for navigating and troubleshooting.</p>
                    <a href="support.php#manuals">Read more &rarr;</a>
                </div>
            </div>
        </section>


    </main>

    <footer class="site-footer">
        <div class="footer-grid">
            <div>
                <h3>My Career Dream</h3>
                <p>Empowering Kenya's learners through career guidance, pathway planning and shareable career profiles.</p>
                <div class="footer-social">
                    <a href="#" aria-label="Facebook">&#128101;</a>
                    <a href="#" aria-label="Twitter">&#128172;</a>
                    <a href="#" aria-label="LinkedIn">&#128206;</a>
                </div>
            </div>
            <div>
                <h3>Quick links</h3>
                <ul>
                    <li><a href="careers.php">Career guides</a></li>
                    <li><a href="subject-combinations.php">Subject combinations</a></li>
                    <li><a href="career-toolkit.php">Career toolkit</a></li>
                    <li><a href="scholarships.php">Scholarships</a></li>
                    <li><a href="testimonials.php">Testimonials</a></li>
                    <li><a href="compare.php">Compare careers</a></li>
                </ul>
            </div>
            <div>
                <h3>Help</h3>
                <p>Visit the Support page for manuals, FAQs and helpdesk contacts.</p>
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

    <script>
        const backgrounds = [
            "images/pexels-kisii-35994427.jpg",
            "images/pexels-nairobi-athletics-9142229.jpg",
            "images/pexels-nairobi-35839372.jpg",
            "images/pexels-kishumundu-9223236.jpg",
            "images/pexels-kenya-scouts-18283970.jpg"
        ];
        backgrounds.forEach(src => { const img = new Image(); img.src = src; });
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
