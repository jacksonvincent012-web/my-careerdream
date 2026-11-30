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
    <link rel="stylesheet" href="style.css?v=33">
    <link rel="stylesheet" href="home.css?v=31">
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page landing-page">
    <header class="site-header">
        <div class="site-header-inner">
            <a class="brand" href="index.php">
                <span class="brand-mark">MCD</span>
                <span class="brand-name">MY CAREER DREAM</span>
            </a>
            <nav class="site-nav" aria-label="Primary">
                <a href="index.php">Home</a>
                <a href="careers.php">Career Guides</a>
                <a href="subject-combinations.php">Combinations</a>
                <a href="career-toolkit.php">Toolkit</a>
                <a href="schools.php">Schools</a>
                <a href="support.php">Support</a>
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

    <main class="landing-main">
        <section class="module-section">
            <div class="section-heading">
                <p class="guide-eyebrow">Your journey</p>
                <h2>Your path, step by step</h2>
                <p>Follow the steps from first exploration to your final career choice.</p>
            </div>
            <div class="module-grid">
                <a class="module-card" href="career-toolkit.php">
                    <span class="module-step">STEP 1</span>
                    <span class="module-icon">&#128214;</span>
                    <h3>Explore the toolkit</h3>
                    <p>Start with the 11 guidance steps, from early learning to career assessment.</p>
                </a>
                <a class="module-card" href="quest.php">
                    <span class="module-step">STEP 2</span>
                    <span class="module-icon">&#127918;</span>
                    <h3>Play Career Quest</h3>
                    <p>Unlock real subject combinations in a timed game — your choices reveal your direction.</p>
                </a>
                <a class="module-card" href="quiz.php">
                    <span class="module-step">STEP 3</span>
                    <span class="module-icon">&#10067;</span>
                    <h3>Take the career quiz</h3>
                    <p>Answer five short questions to discover careers that match your interests.</p>
                </a>
                <a class="module-card" href="careers.php">
                    <span class="module-step">STEP 4</span>
                    <span class="module-icon">&#128218;</span>
                    <h3>Read career guides</h3>
                    <p>See duties, subjects, skills, training, pay and institutions for every career.</p>
                </a>
                <a class="module-card" href="subject-combinations.php">
                    <span class="module-step">STEP 5</span>
                    <span class="module-icon">&#128203;</span>
                    <h3>Choose combinations</h3>
                    <p>Browse <?= $combinationCount ?> combinations across the three senior school pathways.</p>
                </a>
                <a class="module-card" href="career-map.php">
                    <span class="module-step">STEP 6</span>
                    <span class="module-icon">&#128506;</span>
                    <h3>See the pathway map</h3>
                    <p>Understand how subjects and careers connect across all three pathways.</p>
                </a>
                <a class="module-card" href="create.php">
                    <span class="module-step">STEP 7</span>
                    <span class="module-icon">&#127919;</span>
                    <h3>Create your profile</h3>
                    <p>Save your dream career and generate a shareable digital career card.</p>
                </a>
                <a class="module-card" href="schools.php">
                    <span class="module-step">STEP 8</span>
                    <span class="module-icon">&#127979;</span>
                    <h3>Find a school</h3>
                    <p>Browse schools and faculties, and the programmes that lead to your career.</p>
                </a>
                <a class="module-card" href="support.php">
                    <span class="module-step">STEP 9</span>
                    <span class="module-icon">&#128222;</span>
                    <h3>Get support</h3>
                    <p>FAQs, manuals, training videos and helpdesk contacts whenever you need help.</p>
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
                <p>Use the navigation bar above to explore all sections.</p>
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
        <p class="footer-copy">&copy; Copyright 2026 - All rights reserved - My Career Dream</p>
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
