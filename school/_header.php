<?php
$u = $_SESSION['user'];
$schoolName = 'Your school';
$schoolRow = null;
if (!empty($u['school_id'])) {
    $stmt = $pdo->prepare('SELECT * FROM schools WHERE school_id = ? LIMIT 1');
    $stmt->execute([(int)$u['school_id']]);
    $schoolRow = $stmt->fetch() ?: null;
    if ($schoolRow) {
        $schoolName = $schoolRow['school_name'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>School Portal | My Career Dream</title>
    <link rel="stylesheet" href="../style.css?v=38">
    <link rel="stylesheet" href="../mobile.css?v=2">
    <script>
        const backgrounds = [
            "../images/pexels-kisii-35994427.jpg",
            "../images/pexels-nairobi-athletics-9142229.jpg",
            "../images/pexels-nairobi-35839372.jpg",
            "../images/pexels-kishumundu-9223236.jpg",
            "../images/pexels-kenya-scouts-18283970.jpg"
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
</head>

<body class="create-page">
    <nav class="adm-nav">
        <b>MY CAREER DREAM</b>
        <span class="adm-school"><?= e($schoolName) ?></span>
        <a href="dashboard.php">Dashboard</a>
        <a href="learners.php">Learners</a>
        <a href="settings.php">Settings</a>
        <a href="../careers.php">Career Guides</a>
        <a href="../subject-combinations.php">Combinations</a>
        <span class="grow"></span>
        <small><?= e($u['name']) ?> (school)</small>
        <a href="../admin/logout.php">Logout</a>
    </nav>
    <main class="adm">
