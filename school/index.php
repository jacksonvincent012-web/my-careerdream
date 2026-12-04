<?php
require_once __DIR__ . '/../auth.php';
$target = (!empty($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'school')
    ? 'dashboard.php'
    : 'login.php';
header('Location: ' . $target);
exit;
