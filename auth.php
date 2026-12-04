<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helper.php';

/**
 * True when the request came in through a local address (localhost, a LAN IP
 * or a *.local hostname). Public tunnel hostnames such as *.trycloudflare.com
 * are deliberately NOT local, so the admin bypass can never leak publicly.
 */
function isLocalRequest(): bool {
  $host = strtolower($_SERVER['HTTP_HOST'] ?? '');
  $host = preg_replace('/:\d+$/', '', $host);
  $host = trim($host, '[]');

  if ($host === '') {
    return false;
  }
  if (in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
    return true;
  }
  if (preg_match('/^(10\.\d+\.\d+\.\d+|192\.168\.\d+\.\d+|172\.(1[6-9]|2\d|3[01])\.\d+\.\d+)$/', $host)) {
    return true;
  }
  return str_ends_with($host, '.local') || str_ends_with($host, '.localhost');
}

function requireLogin(array $roles = ['admin', 'school']) {
  $user = $_SESSION['user'] ?? null;

  // Admin bypass: local access only (localhost / LAN). Never over a public tunnel.
  if (
    (!$user || !in_array($user['role'] ?? '', $roles, true))
    && in_array('admin', $roles, true)
    && isLocalRequest()
  ) {
    $_SESSION['user'] = ['id' => 0, 'name' => 'Administrator', 'role' => 'admin', 'school_id' => null];
    $user = $_SESSION['user'];
  }

  if (!$user || !in_array($user['role'] ?? '', $roles, true)) {
    $login = in_array('admin', $roles, true) ? '/admin/login.php' : '/school/login.php';
    header('Location: ' . BASE_URL . $login);
    exit;
  }
}

// School accounts only see their own learners
function scopeSql() {
  return (($_SESSION['user']['role'] ?? '') === 'school')
    ? ' AND l.school_id = ' . (int)($_SESSION['user']['school_id'] ?? 0)
    : '';
}

/**
 * Admin pages: allow admins, but send school accounts to their own portal.
 */
function requireAdminArea() {
  requireLogin(['admin', 'school']);
  if (($_SESSION['user']['role'] ?? '') === 'school') {
    header('Location: ' . BASE_URL . '/school/dashboard.php');
    exit;
  }
}
