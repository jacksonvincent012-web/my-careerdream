<?php
require_once __DIR__ . '/../auth.php';

securityNoStore();

if (!empty($_SESSION['user'])) {
    $target = (($_SESSION['user']['role'] ?? '') === 'school') ? '/school/dashboard.php' : '/admin/dashboard.php';
    header('Location: ' . BASE_URL . $target);
    exit;
}

$err = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $token = is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '';

    if (!csrfCheck($token)) {
        $err = 'Your session expired. Please try again.';
    } elseif (($_SESSION['school_tries'] ?? 0) >= 5 && time() - ($_SESSION['school_last_try'] ?? 0) < 300) {
        $err = 'Too many attempts. Please wait 5 minutes and try again.';
    } elseif (loginAttemptBlocked($pdo, 'school', $email)) {
        $err = 'Too many failed attempts for this account or network. Please wait 15 minutes.';
    } else {
        $stmt = $pdo->prepare(
            "SELECT admin_id, name, password_hash, school_id
             FROM admin_users
             WHERE email = ? AND role = 'school'
             LIMIT 1"
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        $needsRehash = false;
        if ($user && verifyPassword($password, (string) $user['password_hash'], $needsRehash)) {
            if ($needsRehash) {
                $pdo->prepare('UPDATE admin_users SET password_hash = ? WHERE admin_id = ?')
                    ->execute([hashPassword($password), (int) $user['admin_id']]);
            }
            clearLoginFailures($pdo, 'school', $email);

            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id'        => (int) $user['admin_id'],
                'name'      => $user['name'],
                'role'      => 'school',
                'school_id' => (int) $user['school_id'],
            ];
            $_SESSION['_created'] = time();
            $_SESSION['_last'] = time();
            $_SESSION['_regen'] = time();
            $_SESSION['school_tries'] = 0;
            unset($_SESSION['school_last_try']);

            header('Location: ' . BASE_URL . '/school/dashboard.php');
            exit;
        }

        // Same work for unknown emails, so response time does not reveal accounts.
        if (!$user) {
            password_verify($password, DUMMY_PASSWORD_HASH);
        }

        recordLoginFailure($pdo, 'school', $email);
        $_SESSION['school_tries'] = (int) ($_SESSION['school_tries'] ?? 0) + 1;
        $_SESSION['school_last_try'] = time();
        $err = 'Wrong email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>School Login | My Career Dream</title>
    <link rel="stylesheet" href="../style.css?v=38">
    <style>
        .login-wrap {
            max-width: 430px;
        }

        .err {
            margin: 0 0 16px;
            padding: 11px 13px;
            border: 1px solid #f0b8b4;
            border-radius: 10px;
            background: #fdecea;
            color: #8a1c1c;
            font-weight: 600;
            font-size: .9rem;
        }

        .auth-links {
            margin: 0;
            text-align: center;
            font-size: .9rem;
        }

        .auth-links a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
        }

        .auth-links span {
            margin: 0 7px;
            color: #9ca3af;
        }

        .auth-note {
            margin: 14px 0 0;
            text-align: center;
            color: #6b7280;
            font-size: .8rem;
        }
    </style>
<link rel="stylesheet" href="../mobile.css?v=2">
</head>

<body class="login-page">
    <header class="top">
        <h1>School Portal</h1>
        <p>My Career Dream &middot; school and teacher access</p>
    </header>

    <main class="wrap login-wrap">
        <form method="post" class="card" autocomplete="on">
            <?php if ($err !== ''): ?>
            <p class="err" role="alert"><?= e($err) ?></p>
            <?php endif; ?>
            <?php if (($_GET['reset'] ?? '') === '1'): ?>
            <p class="ok" role="status">Password changed. Please sign in with your new password.</p>
            <?php endif; ?>

            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">

            <label>Email
                <input type="email" name="email" required autofocus autocomplete="username" inputmode="email"
                    value="<?= e($email) ?>">
            </label>

            <label>Password
                <input type="password" name="password" required autocomplete="current-password">
            </label>

            <button class="btn" type="submit">SCHOOL LOGIN</button>
        </form>

        <p class="auth-links">
            <a href="../forgot-password.php">Forgot password?</a>
            <span>&middot;</span>
            <a href="../admin/login.php">Administrator login</a>
            <span>&middot;</span>
            <a href="../create.php">Career form</a>
        </p>
        <p class="auth-note">Use the school account created by your administrator.</p>
    </main>
</body>

</html>
