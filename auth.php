<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helper.php';

/**
 * How the no-login admin bypass may be used:
 *
 *   LOCAL_ADMIN_BYPASS unset / 1  -> loopback only (the default, safe)
 *   LOCAL_ADMIN_BYPASS=lan        -> loopback and private LAN addresses
 *   LOCAL_ADMIN_BYPASS=0          -> disabled completely
 *
 * The bypass additionally requires a local Host header and refuses requests
 * that carry proxy forwarding headers. That stops an attacker from sending
 * "Host: localhost" to a public server and being treated as an administrator.
 */
function adminBypassMode(): string
{
  $mode = strtolower(trim((string) getenv('LOCAL_ADMIN_BYPASS')));
  if ($mode === '') {
    return 'loopback';
  }
  if (in_array($mode, ['0', 'off', 'false', 'no', 'disabled'], true)) {
    return 'off';
  }
  if ($mode === 'lan' || $mode === 'private') {
    return 'lan';
  }
  return 'loopback';
}

function isLocalRequest(): bool
{
  $mode = adminBypassMode();
  if ($mode === 'off') {
    return false;
  }

  // A request that passed through a proxy could be anyone. Never bypass then.
  foreach (['HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED_HOST', 'HTTP_X_REAL_IP', 'HTTP_CF_CONNECTING_IP', 'HTTP_FORWARDED'] as $header) {
    if (!empty($_SERVER[$header])) {
      return false;
    }
  }

  $remote = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
  if (!filter_var($remote, FILTER_VALIDATE_IP)) {
    return false;
  }
  if (!securityIsLocalHost((string) ($_SERVER['HTTP_HOST'] ?? ''))) {
    return false;
  }

  if (in_array($remote, ['127.0.0.1', '::1'], true)) {
    return true;
  }
  return $mode === 'lan' && securityIsPrivateIp($remote);
}

function requireLogin(array $roles = ['admin', 'school'])
{
  $user = $_SESSION['user'] ?? null;

  // Admin bypass: local access only. Never over a tunnel, proxy or the internet.
  if (
    (!$user || !in_array($user['role'] ?? '', $roles, true))
    && in_array('admin', $roles, true)
    && isLocalRequest()
  ) {
    global $pdo;
    $_SESSION['user'] = ['id' => 0, 'name' => 'Administrator', 'role' => 'admin', 'school_id' => null];
    $_SESSION['_local_admin'] = true;
    session_regenerate_id(true);
    $_SESSION['_regen'] = time();
    if (isset($pdo) && $pdo instanceof PDO) {
      auditLog($pdo, 'local_admin_bypass', 'admin_user', 0, (string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));
    }
    $user = $_SESSION['user'];
  }

  if (!$user || !in_array($user['role'] ?? '', $roles, true)) {
    $login = in_array('admin', $roles, true) ? '/admin/login.php' : '/school/login.php';
    header('Location: ' . BASE_URL . $login);
    exit;
  }

  securityNoStore();
}

// School accounts only see their own learners
function scopeSql()
{
  return (($_SESSION['user']['role'] ?? '') === 'school')
    ? ' AND l.school_id = ' . (int) ($_SESSION['user']['school_id'] ?? 0)
    : '';
}

/**
 * Admin pages: allow admins, but send school accounts to their own portal.
 */
function requireAdminArea()
{
  requireLogin(['admin', 'school']);
  if (($_SESSION['user']['role'] ?? '') === 'school') {
    header('Location: ' . BASE_URL . '/school/dashboard.php');
    exit;
  }
}
