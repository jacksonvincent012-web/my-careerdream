<?php
require '../auth.php';

if (!empty($_SESSION['user'])) {
    header('Location: dashboard.php');
    exit;
}

securityNoStore();

$err = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!csrfCheck($_POST['csrf'] ?? '')) {
        $err = 'Session expired. Try again.';
    } elseif (($_SESSION['tries'] ?? 0) >= 5 && time() - ($_SESSION['last_try'] ?? 0) < 300) {
        $err = 'Too many attempts. Wait 5 minutes.';
    } elseif (loginAttemptBlocked($pdo, 'admin', $email)) {
        $err = 'Too many failed attempts for this account or network. Wait 15 minutes.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM admin_users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $u = $stmt->fetch();

        $needsRehash = false;
        if ($u && verifyPassword($password, (string) $u['password_hash'], $needsRehash)) {
            if ($needsRehash) {
                $pdo->prepare('UPDATE admin_users SET password_hash = ? WHERE admin_id = ?')
                    ->execute([hashPassword($password), (int) $u['admin_id']]);
            }
            clearLoginFailures($pdo, 'admin', $email);

            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $u['admin_id'],
                'name' => $u['name'],
                'role' => $u['role'],
                'school_id' => $u['school_id'] !== null ? (int) $u['school_id'] : null,
            ];
            $_SESSION['_created'] = time();
            $_SESSION['_last'] = time();
            $_SESSION['_regen'] = time();
            $_SESSION['tries'] = 0;

            header('Location: dashboard.php');
            exit;
        }

        // Same work for unknown emails, so response time does not reveal accounts.
        if (!$u) {
            password_verify($password, DUMMY_PASSWORD_HASH);
        }

        recordLoginFailure($pdo, 'admin', $email);
        $_SESSION['tries'] = ($_SESSION['tries'] ?? 0) + 1;
        $_SESSION['last_try'] = time();
        $err = 'Wrong email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Login | My Career Dream</title>
    <link rel="stylesheet" href="../style.css?v=38">
    <link rel="stylesheet" href="../mobile.css?v=2">
</head>

<body class="login-page">
    <header class="top">
        <h1>Portal Login</h1>
        <p>Admin, school and teacher access</p>
    </header>
    <form class="wrap" method="post" style="max-width:420px">
        <div class="card">
            <?php if ($err) echo '<p class="err" role="alert">' . e($err) . '</p>'; ?>
            <?php if (($_GET['reset'] ?? '') === '1') echo '<p class="ok" role="status">Password changed. Please sign in with your new password.</p>'; ?>
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <label>Email<input type="email" name="email" value="<?= e($email) ?>" autocomplete="username" required autofocus></label>
            <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
            <button class="btn" type="submit">LOGIN</button>
            <p style="text-align:center; margin:14px 0 0; font-size:.9rem;">
                <a href="../forgot-password.php" style="color: var(--primary); font-weight:700; text-decoration:none;">Forgot your password?</a>
            </p>
        </div>
    </form>
</body>

</html>
