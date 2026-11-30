<?php
if (PHP_SAPI !== 'cli') die('CLI only.');
require __DIR__ . '/db.php';
[$f, $name, $email, $pass] = $argv + [null, null, null, null];
if (!$email || !$pass) die("Usage: php create_admin.php \"Name\" email password\n");
$pdo->prepare("INSERT INTO admin_users (name,email,password_hash,role) VALUES (?,?,?, 'admin')")
    ->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
echo "Admin created.\n";