<?php
require_once __DIR__ . '/../auth.php';
requireLogin(['school']);
$u = $_SESSION['user'];
$schoolId = (int)($u['school_id'] ?? 0);

$school = null;
if ($schoolId) {
    $stmt = $pdo->prepare('SELECT * FROM schools WHERE school_id = ? LIMIT 1');
    $stmt->execute([$schoolId]);
    $school = $stmt->fetch() ?: null;
}

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfCheck($_POST['csrf'] ?? '')) {
    $current = (string)($_POST['current_password'] ?? '');
    $new = (string)($_POST['new_password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    $stmt = $pdo->prepare('SELECT password_hash FROM admin_users WHERE admin_id = ? AND role = ? LIMIT 1');
    $stmt->execute([(int)$u['id'], 'school']);
    $row = $stmt->fetch();

    $needsRehash = false;
    if (!$row || !verifyPassword($current, (string) $row['password_hash'], $needsRehash)) {
        $err = 'Your current password is not correct.';
    } elseif (passwordProblem($new) !== null) {
        $err = 'The new password must be at least 10 characters with a letter and a number.';
    } elseif ($new !== $confirm) {
        $err = 'The new passwords do not match.';
    } else {
        $pdo->prepare('UPDATE admin_users SET password_hash = ? WHERE admin_id = ?')
            ->execute([hashPassword($new), (int) $u['id']]);
        auditLog($pdo, 'change_password', 'admin_user', (int)$u['id'], null);
        $msg = 'Your password has been changed.';
    }
}

include '_header.php';
?>

<h2>Settings</h2>

<?php if ($msg): ?><p class="ok"><?= e($msg) ?></p><?php endif; ?>
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>

<div class="two">
    <section class="card">
        <h3>School details</h3>
        <?php if ($school): ?>
        <p><strong>Name:</strong> <?= e($school['school_name']) ?></p>
        <p><strong>County:</strong> <?= e($school['county'] ?: '—') ?></p>
        <p><strong>Sub-county:</strong> <?= e($school['subcounty'] ?: '—') ?></p>
        <p><strong>Type:</strong> <?= e($school['school_type'] ?: '—') ?></p>
        <p class="hint">To correct these details, contact the administrator at
            <a href="mailto:support@mycareerdream.co.ke">support@mycareerdream.co.ke</a>.</p>
        <?php else: ?>
        <p class="hint">No school record is linked to this account yet.</p>
        <?php endif; ?>
    </section>

    <section class="card">
        <h3>Change password</h3>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <label>Current password<input type="password" name="current_password" autocomplete="current-password" required></label>
            <label>New password<input type="password" name="new_password" minlength="8" autocomplete="new-password" required></label>
            <label>Confirm new password<input type="password" name="confirm_password" minlength="8" autocomplete="new-password" required></label>
            <button class="btn" type="submit">Update password</button>
        </form>
    </section>
</div>

<section class="card">
    <h3>Account</h3>
    <p><strong>Name:</strong> <?= e($u['name']) ?></p>
    <p><strong>Role:</strong> School account</p>
    <p class="hint">You can only see learners linked to your school. This is enforced on every page.</p>
</section>

</main>
</body>

</html>
