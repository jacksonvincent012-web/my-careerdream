<?php header('Content-Type: text/html; charset=utf-8'); require '../db.php'; require '../helper.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfCheck($_POST['csrf'] ?? '')) {
    if (!throttle('school_request', 3, 3600)) {
        $msg = 'Too many requests from this session. Please wait an hour and try again.';
    } elseif (trim($_POST['school_name'] ?? '') !== '' && trim($_POST['contact_name'] ?? '') !== '') {
        $pdo->prepare('INSERT INTO school_requests (school_name,county,subcounty,school_type,contact_name,contact_email,contact_phone) VALUES (?,?,?,?,?,?,?)')
            ->execute([trim($_POST['school_name']), trim($_POST['county']), trim($_POST['subcounty']), trim($_POST['school_type']), trim($_POST['contact_name']), trim($_POST['contact_email']), trim($_POST['contact_phone'])]);
        auditLog($pdo, 'submit_school_request', 'school_request', (int)$pdo->lastInsertId(), trim($_POST['school_name']));
        $msg = 'Your onboarding request has been submitted. An administrator will review it and contact you.';
    } else {
        $msg = 'School name and contact name are required.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Onboard Your Institution | My Career Dream</title>
    <link rel="stylesheet" href="../style.css?v=36">
<link rel="stylesheet" href="../mobile.css?v=2">
</head>

<body class="create-page">
    <header class="top">
        <h1>MY CAREER DREAM</h1>
        <p>Onboard your institution</p>
    </header>
    <main class="wrap">
        <div class="card">
            <h2>School onboarding request</h2>
            <p class="hint">Submit your institution details. An administrator will review the request and create your school login.</p>
            <?php if ($msg): ?><p class="ok"><?= e($msg) ?></p><?php endif; ?>
            <form method="post">
                <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                <label>School name<input name="school_name" required></label>
                <div class="row">
                    <label>County<input name="county"></label>
                    <label>Sub-county<input name="subcounty"></label>
                </div>
                <label>School type<select name="school_type">
                        <option>Junior School</option>
                        <option>Primary</option>
                        <option>Secondary</option>
                        <option>Senior School</option>
                    </select></label>
                <label>Contact person<input name="contact_name" required></label>
                <div class="row">
                    <label>Contact email<input type="email" name="contact_email"></label>
                    <label>Contact phone<input name="contact_phone"></label>
                </div>
                <button class="btn" type="submit">SUBMIT REQUEST</button>
            </form>
        </div>
        <p class="hint" style="text-align:center;margin-top:14px">
            Already have a login? <a href="login.php">School login</a>
        </p>
    </main>
</body>

</html>
