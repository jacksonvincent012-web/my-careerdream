<?php require '../auth.php';
if (!empty($_SESSION['user'])) { header('Location: dashboard.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrfCheck($_POST['csrf'] ?? '')) $err = 'Session expired. Try again.';
  elseif (($_SESSION['tries'] ?? 0) >= 5 && time() - ($_SESSION['last_try'] ?? 0) < 300) $err = 'Too many attempts. Wait 5 minutes.';
  else {
    $s = $pdo->prepare('SELECT * FROM admin_users WHERE email=?');
    $s->execute([trim($_POST['email'] ?? '')]); $u = $s->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
      session_regenerate_id(true);
      $_SESSION['user'] = ['id' => $u['admin_id'], 'name' => $u['name'], 'role' => $u['role'], 'school_id' => $u['school_id']];
      $_SESSION['tries'] = 0;
      header('Location: dashboard.php'); exit;
    }
    $_SESSION['tries'] = ($_SESSION['tries'] ?? 0) + 1; $_SESSION['last_try'] = time();
    $err = 'Wrong email or password.';
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login | My Career Dream</title>
    <link rel="stylesheet" href="../style.css?v=36">
<link rel="stylesheet" href="../mobile.css?v=2">
</head>

<body class="login-page">
    <header class="top">
        <h1>Portal Login</h1>
        <p>Admin, school and teacher access</p>
    </header>
    <form class="wrap" method="post" style="max-width:420px">
        <div class="card">
            <?php if ($err) echo '<p class="err">' . e($err) . '</p>'; ?>
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <label>Email<input type="email" name="email" required autofocus></label>
            <label>Password<input type="password" name="password" required></label>
            <button class="btn" type="submit">LOGIN</button>
        </div>
    </form>
</body>

</html>