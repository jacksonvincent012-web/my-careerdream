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
$token = '';
$row = null;

/** Look up a still-valid reset token row (joined with its account), or null. */
function validPasswordResetRow(PDO $pdo, string $token): ?array
{
    if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
        return null;
    }
    $stmt = $pdo->prepare(
        'SELECT pr.id AS token_id, pr.admin_id, au.email, au.role
         FROM password_resets pr
         JOIN admin_users au ON au.admin_id = pr.admin_id
         WHERE pr.token_hash = ? AND pr.used_at IS NULL AND pr.expires_at > NOW()
         LIMIT 1'
    );
    $stmt->execute([hash('sha256', $token)]);
    $found = $stmt->fetch();
    return $found ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = trim((string) ($_POST['token'] ?? ''));
    $new = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['password_confirm'] ?? '');

    if (!csrfCheck((string) ($_POST['csrf'] ?? ''))) {
        $err = 'Your session expired. Please open the reset link from your email again and retry.';
    } elseif (!throttle('pwreset_submit', 5, 600)) {
        $err = 'Too many attempts. Please wait a few minutes and try again.';
    } elseif ($new !== $confirm) {
        $err = 'The two passwords do not match. Please type the new password again twice.';
        $row = validPasswordResetRow($pdo, $token);
    } elseif (($problem = passwordProblem($new)) !== null) {
        $err = $problem;
        $row = validPasswordResetRow($pdo, $token);
    } else {
        // Consume the token and change the password atomically.
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare(
                'SELECT pr.id AS token_id, pr.admin_id, au.email, au.role
                 FROM password_resets pr
                 JOIN admin_users au ON au.admin_id = pr.admin_id
                 WHERE pr.token_hash = ? AND pr.used_at IS NULL AND pr.expires_at > NOW()
                 LIMIT 1 FOR UPDATE'
            );
            $stmt->execute([hash('sha256', $token)]);
            $locked = $stmt->fetch();

            if (!$locked) {
                $pdo->rollBack();
                $err = 'This reset link is invalid, expired, or has already been used. Please request a new link.';
            } else {
                $adminId = (int) $locked['admin_id'];
                $pdo->prepare('UPDATE admin_users SET password_hash = ? WHERE admin_id = ?')
                    ->execute([hashPassword($new), $adminId]);
                // Single use: burn this token and every other open token for the account.
                $pdo->prepare('UPDATE password_resets SET used_at = NOW() WHERE admin_id = ? AND used_at IS NULL')
                    ->execute([$adminId]);
                $pdo->commit();

                clearLoginFailures($pdo, 'admin', (string) $locked['email']);
                clearLoginFailures($pdo, 'school', (string) $locked['email']);
                try {
                    auditLog($pdo, 'password_reset_completed', 'admin_user', $adminId, (string) $locked['role']);
                } catch (Throwable $e) {
                    // Ignore audit failures; the password is already changed.
                }

                $login = (($locked['role'] ?? '') === 'school') ? '/school/login.php' : '/admin/login.php';
                header('Location: ' . BASE_URL . $login . '?reset=1');
                exit;
            }
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $err = 'Something went wrong. Please try again, or request a new reset link.';
        }
    }
} else {
    $token = trim((string) ($_GET['token'] ?? ''));
    $row = validPasswordResetRow($pdo, $token);
}

$linkBad = ($row === null);
if ($linkBad && $err === '') {
    $err = 'This reset link is invalid, expired, or has already been used.';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="referrer" content="no-referrer">
    <title>Set a new password | My Career Dream</title>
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
        <h1>Set a new password</h1>
        <p>Admin and school account password reset</p>
    </header>

    <main class="wrap" style="max-width:420px">
        <?php if ($linkBad): ?>
            <div class="card">
                <p class="err" role="alert"><?= e($err) ?></p>
                <p style="margin:0 0 14px; color:#374151; font-size:.95rem;">
                    Reset links last for 60 minutes and can be used once. Request a fresh link to continue.
                </p>
                <p style="text-align:center; margin:0;">
                    <a class="btn" style="display:inline-block; text-decoration:none;" href="forgot-password.php">REQUEST A NEW LINK</a>
                </p>
            </div>
        <?php else: ?>
            <form method="post" class="card" autocomplete="off">
                <?php if ($err !== ''): ?>
                    <p class="err" role="alert"><?= e($err) ?></p>
                <?php endif; ?>
                <p style="margin:0 0 14px; color:#374151; font-size:.95rem;">
                    Choose a new password for <strong><?= e((string) ($row['email'] ?? '')) ?></strong>.
                    Use at least 10 characters, including at least one letter and one number.
                </p>

                <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                <input type="hidden" name="token" value="<?= e($token) ?>">

                <label>New password
                    <input type="password" name="password" required autofocus autocomplete="new-password">
                </label>

                <label>Repeat new password
                    <input type="password" name="password_confirm" required autocomplete="new-password">
                </label>

                <button class="btn" type="submit">CHANGE PASSWORD</button>
            </form>
        <?php endif; ?>

        <p class="auth-links">
            <a href="admin/login.php">Administrator login</a>
            &middot;
            <a href="school/login.php">School login</a>
        </p>
        <p class="auth-note">After changing your password, sign in with the new one.</p>
    </main>
</body>

</html>
