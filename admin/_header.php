<?php $u = $_SESSION['user']; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Dashboard | My Career Dream</title>
    <link rel="stylesheet" href="../style.css?v=37">
    <link rel="stylesheet" href="../mobile.css?v=2">
    <script>
        const backgrounds = [
            "../images/pexels-kisii-35994427.jpg",
            "../images/pexels-nairobi-athletics-9142229.jpg",
            "../images/pexels-nairobi-35839372.jpg",
            "../images/pexels-kishumundu-9223236.jpg",
            "../images/pexels-kenya-scouts-18283970.jpg"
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
</head>

<body class="create-page">
    <nav class="adm-nav">
        <b>MY CAREER DREAM</b>
        <a href="dashboard.php">Dashboard</a>
        <a href="analytics.php">Analytics</a>
        <a href="learners.php">Learners</a>
        <?php if ($u['role'] === 'admin'): ?><a href="traffic.php">Traffic</a><a href="careers.php">Career editor</a><a href="security.php">Security</a><a href="testimonials.php">Testimonials</a><a href="scholarships.php">Scholarships</a><a href="schools.php">Schools</a><a href="school_requests.php">Onboarding</a><a href="audit_logs.php">Audit log</a><?php endif; ?>
        <a href="../careers.php">Career Guides</a>
        <span class="grow"></span>
        <small><?= e($u['name']) ?> (<?= e($u['role']) ?>)</small>
        <a href="logout.php">Logout</a>
    </nav>
    <main class="adm">