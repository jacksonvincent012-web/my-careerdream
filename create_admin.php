<?php
if (PHP_SAPI !== 'cli') die('CLI only.');
require __DIR__ . '/db.php';
require_once __DIR__ . '/helper.php';

[$f, $name, $email, $pass] = $argv + [null, null, null, null];
if (!$email || !$pass) die("Usage: php create_admin.php \"Name\" email password\n");

$problem = passwordProblem($pass);
if ($problem !== null) {
    fwrite(STDERR, "Password rejected: $problem\n");
    exit(1);
}

$pdo->prepare("INSERT INTO admin_users (name,email,password_hash,role) VALUES (?,?,?, 'admin')")
    ->execute([$name, $email, hashPassword($pass)]);
echo "Admin created.\n";
