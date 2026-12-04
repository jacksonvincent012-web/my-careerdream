<?php
header('Content-Type: text/html; charset=utf-8');
require 'config.php';
require_once __DIR__ . '/lib/phpqrcode/qrlib.php';

/* ---------------------------------------------------------------
   Find this machine's LAN IPv4 address(es).
   The UDP "connect" sends no packets - it just makes Windows pick
   the interface it would use to reach the internet.
   --------------------------------------------------------------- */
function mcd_lan_ips(): array
{
    $found = [];

    if (function_exists('socket_create')) {
        $sock = @socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
        if ($sock) {
            if (@socket_connect($sock, '8.8.8.8', 53)) {
                $name = '';
                if (@socket_getsockname($sock, $name) && filter_var($name, FILTER_VALIDATE_IP)) {
                    $found[] = $name;
                }
            }
            @socket_close($sock);
        }
    }

    $host = @gethostname();
    if ($host) {
        foreach ((array)@gethostbynamel($host) as $ip) {
            $found[] = $ip;
        }
    }

    if (!empty($_SERVER['SERVER_ADDR'])) {
        $found[] = $_SERVER['SERVER_ADDR'];
    }

    $lan = [];
    foreach ($found as $ip) {
        if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            continue;
        }
        if (str_starts_with($ip, '127.') || str_starts_with($ip, '169.254.')) {
            continue;
        }
        // private ranges only
        $isPrivate = str_starts_with($ip, '10.')
            || str_starts_with($ip, '192.168.')
            || preg_match('/^172\.(1[6-9]|2[0-9]|3[01])\./', $ip);
        if ($isPrivate && !in_array($ip, $lan, true)) {
            $lan[] = $ip;
        }
    }

    return $lan;
}

$path = rtrim((string)parse_url(BASE_URL, PHP_URL_PATH), '/');
$port = (int)($_SERVER['SERVER_PORT'] ?? 80);
$portPart = ($port && $port !== 80) ? ':' . $port : '';

$lanIps = mcd_lan_ips();
$primaryIp = $lanIps[0] ?? '127.0.0.1';
$siteUrl = 'http://' . $primaryIp . $portPart . $path . '/';

/* Allow an explicit address to be shown instead (e.g. a public tunnel URL). */
$override = trim((string)($_GET['u'] ?? ''));
if ($override !== '' && preg_match('#^https?://#i', $override)) {
    $siteUrl = rtrim($override, '/') . '/';
}

/* ------------------- QR image endpoint ------------------- */
if (isset($_GET['qr'])) {
    $target = trim((string)($_GET['u'] ?? ''));
    if ($target === '' || !preg_match('#^https?://#i', $target)) {
        $target = $siteUrl;
    }
    header('Content-Type: image/png');
    header('Cache-Control: no-store');
    QRcode::png($target, false, QR_ECLEVEL_M, 9, 2);
    exit;
}

$h = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$openedViaLocalhost = in_array(
    strtolower((string)parse_url(BASE_URL, PHP_URL_HOST)),
    ['localhost', '127.0.0.1', '::1'],
    true
);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Open on phone | My Career Dream</title>
    <?php include __DIR__ . '/_meta.php'; ?>
    <link rel="stylesheet" href="style.css?v=37">
    <style>
        .mob-wrap {
            max-width: 860px;
            margin: 0 auto;
            padding: 40px 20px 70px;
        }

        .mob-card {
            background: rgba(255, 255, 255, 0.96);
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 24px 60px rgba(2, 6, 23, 0.45);
            text-align: center;
        }

        .mob-card h1 {
            margin: 0 0 8px;
            font-size: 26px;
            color: #0f172a;
        }

        .mob-card .mob-sub {
            margin: 0 0 24px;
            color: #475569;
            font-size: 14px;
        }

        .mob-qr {
            display: inline-block;
            padding: 16px;
            background: #fff;
            border: 2px solid #1E2E8A;
            border-radius: 16px;
            line-height: 0;
        }

        .mob-qr img {
            display: block;
            width: 260px;
            height: 260px;
        }

        .mob-url {
            display: block;
            margin: 22px auto 0;
            max-width: 520px;
            padding: 14px 18px;
            background: #0f172a;
            color: #93c5fd;
            border-radius: 10px;
            font-size: 19px;
            font-weight: 700;
            letter-spacing: .3px;
            word-break: break-all;
            user-select: all;
        }

        .mob-note {
            margin: 16px auto 0;
            max-width: 520px;
            font-size: 13px;
            color: #475569;
            line-height: 1.6;
        }

        .mob-diag {
            margin-top: 26px;
            text-align: left;
            background: #f1f5f9;
            border: 1px solid #dbe3ef;
            border-radius: 14px;
            padding: 18px 20px;
        }

        .mob-diag h2 {
            margin: 0 0 12px;
            font-size: 14px;
            letter-spacing: .8px;
            text-transform: uppercase;
            color: #1E2E8A;
        }

        .mob-diag table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        .mob-diag td {
            padding: 7px 0;
            border-bottom: 1px solid #e2e8f0;
            color: #0f172a;
            vertical-align: top;
        }

        .mob-diag tr:last-child td {
            border-bottom: 0;
        }

        .mob-diag td:first-child {
            color: #64748b;
            width: 46%;
        }

        .mob-ok {
            color: #1E2E8A;
            font-weight: 700;
        }

        .mob-warn {
            color: #b45309;
            font-weight: 700;
        }

        .mob-alt {
            margin-top: 14px;
            font-size: 13px;
            color: #475569;
        }

        .mob-alt a {
            color: #1E2E8A;
            font-weight: 600;
        }
    </style>
<link rel="stylesheet" href="mobile.css?v=2">
</head>

<body class="create-page">
    <header class="site-header">
        <div class="site-header-inner">
            <a class="brand" href="index.php"><span class="brand-mark">MCD</span><span class="brand-name">MY CAREER DREAM</span></a>
            <nav class="site-nav" aria-label="Primary">
                <a href="index.php">Home</a>
                <a href="careers.php">Career Guides</a>
                <a href="career-toolkit.php">Toolkit</a>
                <a href="support.php">Support</a>
            </nav>
        </div>
    </header>

    <main class="mob-wrap">
        <section class="mob-card">
            <h1>Open on your phone</h1>
            <p class="mob-sub">Scan this code with your phone camera. Both devices must be on the same Wi-Fi.</p>

            <div class="mob-qr">
                <img src="mobile.php?qr=1&amp;u=<?= $h(urlencode($siteUrl)) ?>" alt="QR code linking to <?= $h($siteUrl) ?>">
            </div>

            <code class="mob-url"><?= $h($siteUrl) ?></code>

            <p class="mob-note">
                If the page does not load, check that your phone is on the same Wi-Fi as this computer
                (not mobile data) and that the router is not isolating devices.
            </p>

            <div class="mob-diag">
                <h2>Connection diagnostics</h2>
                <table>
                    <tr>
                        <td>Computer address (LAN)</td>
                        <td><strong><?= $h($primaryIp) ?></strong></td>
                    </tr>
                    <tr>
                        <td>Apache port</td>
                        <td><strong><?= $h($port) ?></strong></td>
                    </tr>
                    <tr>
                        <td>App folder</td>
                        <td><strong><?= $h($path === '' ? '/' : $path . '/') ?></strong></td>
                    </tr>
                    <tr>
                        <td>All detected LAN addresses</td>
                        <td><strong><?= $lanIps ? $h(implode(', ', $lanIps)) : 'none detected' ?></strong></td>
                    </tr>
                    <tr>
                        <td>You opened this via</td>
                        <td>
                            <?php if ($openedViaLocalhost): ?>
                                <span class="mob-warn">localhost</span>
                                <br><span style="color:#64748b;font-size:12.5px;">Correct for this PC, but your phone cannot use "localhost". Use the address above.</span>
                            <?php else: ?>
                                <span class="mob-ok">Network address</span>
                                <br><span style="color:#64748b;font-size:12.5px;">If you can read this, your phone can reach the server.</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>

                <?php if (count($lanIps) > 1): ?>
                    <p class="mob-alt">Other addresses to try if the first one fails:
                        <?php foreach (array_slice($lanIps, 1) as $i => $ip): ?>
                            <?= $i ? ' | ' : '' ?><a href="http://<?= $h($ip) ?><?= $h($portPart . $path) ?>/"><?= $h($ip) ?></a>
                        <?php endforeach; ?>
                    </p>
                <?php endif; ?>
            </div>
        </section>
    </main>
</body>

</html>
