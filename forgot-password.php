<?php
require_once __DIR__ . '/auth.php';

securityNoStore();

if (!empty($_SESSION['user'])) {
    $target = (($_SESSION['user']['role'] ?? '') === 'school') ? '/school/dashboard.php' : '/admin/dashboard.php';
    header('Location: ' . BASE_URL . $target);
    exit;
}

ensurePasswordResetsTable($pdo);

$err = '';
$notice = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));

    if (!csrfCheck((string) ($_POST['csrf'] ?? ''))) {
        $err = 'Your session expired. Please try again.';
    } elseif (!throttle('pwreset', 3, 600)) {
        $err = 'Too many requests. Please wait a few minutes and try again.';
    } elseif ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Case-insensitive lookup so "User@School.ke" still finds the account.
        $stmt = $pdo->prepare('SELECT admin_id, name, email, role FROM admin_users WHERE LOWER(email) = LOWER(?) LIMIT 1');
        $stmt->execute([$email]);
        $account = $stmt->fetch();

        if ($account) {
            // At most 3 reset links per account per hour.
            $countStmt = $pdo->prepare(
                'SELECT COUNT(*) FROM password_resets WHERE admin_id = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)'
            );
            $countStmt->execute([(int) $account['admin_id']]);
            if ((int) $countStmt->fetchColumn() < 3) {
                // Invalidate any earlier unused links, then issue a fresh one.
                $pdo->prepare('UPDATE password_resets SET used_at = NOW() WHERE admin_id = ? AND used_at IS NULL')
                    ->execute([(int) $account['admin_id']]);
                $token = bin2hex(random_bytes(32));
                // Expiry computed by MySQL (not PHP) so PHP/MySQL timezone differences cannot expire links early.
                $pdo->prepare('INSERT INTO password_resets (admin_id, token_hash, expires_at, ip_hash) VALUES (?,?, DATE_ADD(NOW(), INTERVAL 1 HOUR),?)')
                    ->execute([(int) $account['admin_id'], hash('sha256', $token), loginIpHash()]);
                $url = BASE_URL . '/reset-password.php?token=' . $token;
                sendPasswordResetEmail($account, $url);
                try {
                    auditLog($pdo, 'password_reset_requested', 'admin_user', (int) $account['admin_id'], (string) $account['role']);
                } catch (Throwable $e) {
                    // Never block the reset flow because the audit log is unavailable.
                }
            }
        } else {
            // Same amount of work for unknown emails, so timing does not reveal accounts.
            hash('sha256', bin2hex(random_bytes(32)));
        }

        // Identical message whether or not the email has an account.
        $notice = 'If an account exists for that email address, a password reset link has been sent to it. '
            . 'The link is valid for 60 minutes and can be used once. Please also check your spam folder.';
    } else {
        $notice = 'If an account exists for that email address, a password reset link has been sent to it. '
            . 'The link is valid for 60 minutes and can be used once. Please also check your spam folder.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Forgot password | My Career Dream</title>
    <link rel="stylesheet" href="style.css?v=38">
    <link rel="stylesheet" href="mobile.css?v=2">
    <style>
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
</head>

<body class="login-page">
    <header class="top">
        <h1>Forgot password</h1>
        <p>Admin and school account password reset</p>
    </header>

    <main class="wrap" style="max-width:420px">
        <form method="post" class="card" autocomplete="on">
            <p style="margin:0 0 14px; color:#374151; font-size:.95rem;">
                Enter the email address of your admin or school account. We will send you a secure
                link to choose a new password.
            </p>

            <?php if ($err !== ''): ?>
                <p class="err" role="alert"><?= e($err) ?></p>
            <?php endif; ?>
            <?php if ($notice !== ''): ?>
                <p class="ok" role="status"><?= e($notice) ?></p>
            <?php endif; ?>

            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">

            <label>Email
                <input type="email" name="email" required autofocus autocomplete="username" inputmode="email"
                    value="<?= e($email) ?>">
            </label>

            <button class="btn" type="submit">SEND RESET LINK</button>
        </form>

        <p class="auth-links">
            <a href="admin/login.php">Administrator login</a>
            <span>&middot;</span>
            <a href="school/login.php">School login</a>
        </p>
        <p class="auth-note">
            Learner profiles do not have passwords. Learners: please ask your school or teacher for help.
            On this local server, outgoing email may not be configured yet &mdash; if no email arrives,
            ask the site administrator to retrieve the reset link from the server.
        </p>
    </main>
</body>

</html>
