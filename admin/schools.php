<?php require '../auth.php'; requireLogin(['admin']);
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfCheck($_POST['csrf'] ?? '')) {
  if (($_POST['do'] ?? '') === 'school' && trim($_POST['school_name']) !== '') {
    $pdo->prepare('INSERT INTO schools (school_name,county,subcounty,school_type) VALUES (?,?,?,?)')
        ->execute([trim($_POST['school_name']), trim($_POST['county']), trim($_POST['subcounty']), trim($_POST['school_type'])]);
    auditLog($pdo, 'add_school', 'school', (int)$pdo->lastInsertId(), trim($_POST['school_name']));
    $msg = 'School added.';
  }
  if (($_POST['do'] ?? '') === 'user' && mb_strlen((string)($_POST['password'] ?? '')) >= 10) {
    $pwProblem = passwordProblem((string)($_POST['password'] ?? ''));
    if ($pwProblem !== null) {
      $msg = 'Password must be at least 10 characters with a letter and a number.';
    } else {
      try {
        $pdo->prepare("INSERT INTO admin_users (name,email,password_hash,role,school_id) VALUES (?,?,?, 'school', ?)")
            ->execute([trim($_POST['name']), trim($_POST['email']), hashPassword((string)($_POST['password'] ?? '')), (int)($_POST['school_id'] ?? 0)]);
        auditLog($pdo, 'create_school_login', 'admin_user', (int)$pdo->lastInsertId(), trim($_POST['email']));
        $msg = 'School login created.';
      } catch (PDOException $e) { $msg = 'That email already exists.'; }
    }
  } elseif (($_POST['do'] ?? '') === 'user') $msg = 'Password must be at least 10 characters with a letter and a number.';

  if (($_POST['do'] ?? '') === 'reset_password') {
    $adminId = (int)($_POST['admin_id'] ?? 0);
    $newPass = (string)($_POST['new_password'] ?? '');
    if (passwordProblem($newPass) !== null) {
      $msg = 'The new password must be at least 10 characters with a letter and a number.';
    } else {
      $pdo->prepare("UPDATE admin_users SET password_hash = ? WHERE admin_id = ? AND role = 'school'")
          ->execute([hashPassword($newPass), $adminId]);
      auditLog($pdo, 'reset_school_password', 'admin_user', $adminId, null);
      $msg = 'Password reset. Share the new password with the school.';
    }
  }
}
$schools = $pdo->query('SELECT s.*, (SELECT COUNT(*) FROM learners l WHERE l.school_id=s.school_id) n FROM schools s ORDER BY school_name')->fetchAll();
$accounts = $pdo->query("SELECT a.admin_id, a.name, a.email, s.school_name
                         FROM admin_users a LEFT JOIN schools s ON s.school_id = a.school_id
                         WHERE a.role = 'school' ORDER BY a.name")->fetchAll();
include '_header.php'; ?>

<h2>Schools</h2>
<?php if ($msg) echo '<p class="ok">' . e($msg) . '</p>'; ?>
<div class="two">
    <form class="card" method="post">
        <h3>Add school</h3>
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>"><input type="hidden" name="do" value="school">
        <label>School name<input name="school_name" required></label>
        <div class="row"><label>County<input name="county"></label><label>Sub-county<input name="subcounty"></label>
        </div>
        <label>Type<select name="school_type">
                <option>Junior School</option>
                <option>Primary</option>
                <option>Secondary</option>
                <option>Senior School</option>
            </select></label>
        <button class="btn">Add school</button>
    </form>

    <form class="card" method="post">
        <h3>Create school / teacher login</h3>
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>"><input type="hidden" name="do" value="user">
        <label>School<select name="school_id"
                required><?php foreach ($schools as $s) echo '<option value="' . $s['school_id'] . '">' . e($s['school_name']) . '</option>'; ?></select></label>
        <label>Name<input name="name" required></label>
        <label>Email<input type="email" name="email" required></label>
        <label>Password (8+ characters)<input type="password" name="password" required minlength="8"></label>
        <button class="btn">Create login</button>
    </form>
</div>

<div class="tablewrap">
    <table>
        <tr>
            <th>School</th>
            <th>County</th>
            <th>Type</th>
            <th>Learners</th>
        </tr>
        <?php foreach ($schools as $s) echo '<tr><td>' . e($s['school_name']) . '</td><td>' . e($s['county']) . '</td><td>' . e($s['school_type']) . '</td><td>' . $s['n'] . '</td></tr>'; ?>
    </table>
</div>

<section class="card">
    <h3>School logins</h3>
    <p class="hint">If a school loses its password, set a new one here and share it with them.</p>
    <div class="tablewrap">
        <table>
            <tr><th>Name</th><th>Email</th><th>School</th><th>Reset password</th></tr>
            <?php foreach ($accounts as $a): ?>
            <tr>
                <td><?= e($a['name']) ?></td>
                <td><?= e($a['email']) ?></td>
                <td><?= e($a['school_name'] ?: '—') ?></td>
                <td>
                    <form method="post" style="display:flex;gap:8px;align-items:center">
                        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                        <input type="hidden" name="do" value="reset_password">
                        <input type="hidden" name="admin_id" value="<?= (int)$a['admin_id'] ?>">
                        <input type="password" name="new_password" minlength="8" placeholder="New password" required
                               style="max-width:180px">
                        <button class="lnk" type="submit">Reset</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; if (!$accounts) echo '<tr><td colspan="4">No school logins yet.</td></tr>'; ?>
        </table>
    </div>
</section>
</main>
</body>

</html>