<?php
require '../auth.php';
requireLogin();
header('Location: dashboard.php');
exit;
