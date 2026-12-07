<?php
require '../auth.php';
requireAdminArea();

$total   = (int)$pdo->query('SELECT COUNT(*) FROM page_views')->fetchColumn();
$today   = (int)$pdo->query('SELECT COUNT(*) FROM page_views WHERE DATE(created_at) = CURDATE()')->fetchColumn();
$week    = (int)$pdo->query('SELECT COUNT(*) FROM page_views WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)')->fetchColumn();
$month   = (int)$pdo->query('SELECT COUNT(*) FROM page_views WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)')->fetchColumn();
$visitors = (int)$pdo->query('SELECT COUNT(DISTINCT ip_hash) FROM page_views WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) AND ip_hash IS NOT NULL')->fetchColumn();

// Views per day for the last 14 days, including days with zero views.
$rows = $pdo->query(
    "SELECT DATE(created_at) d, COUNT(*) c FROM page_views
     WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 13 DAY)
     GROUP BY DATE(created_at) ORDER BY d"
)->fetchAll();
$byDay = [];
foreach ($rows as $r) {
    $byDay[$r['d']] = (int)$r['c'];
}
$days = [];
for ($i = 13; $i >= 0; $i--) {
    $day = date('Y-m-d', strtotime("-$i day"));
    $days[] = ['d' => $day, 'c' => $byDay[$day] ?? 0];
}
$maxDay = max(1, ...array_column($days, 'c'));

$pages = $pdo->query(
    'SELECT page n, COUNT(*) c FROM page_views GROUP BY page ORDER BY c DESC LIMIT 10'
)->fetchAll();
$maxPage = max(1, ...array_column($pages ?: [['c' => 1]], 'c'));

$careers = $pdo->query(
    "SELECT career n, COUNT(*) c FROM page_views
     WHERE career IS NOT NULL AND career <> '' GROUP BY career ORDER BY c DESC LIMIT 10"
)->fetchAll();
$maxCareer = max(1, ...array_column($careers ?: [['c' => 1]], 'c'));

$searches = $pdo->query(
    "SELECT query n, COUNT(*) c FROM page_views
     WHERE query IS NOT NULL AND query <> '' GROUP BY query ORDER BY c DESC LIMIT 10"
)->fetchAll();
$maxSearch = max(1, ...array_column($searches ?: [['c' => 1]], 'c'));

$referrers = $pdo->query(
    "SELECT referrer n, COUNT(*) c FROM page_views
     WHERE referrer IS NOT NULL AND referrer <> '' GROUP BY referrer ORDER BY c DESC LIMIT 8"
)->fetchAll();
$maxRef = max(1, ...array_column($referrers ?: [['c' => 1]], 'c'));

include '_header.php';
?>

<h2>Traffic</h2>
<p class="hint">Page views on the public site. Admin and school pages are not counted, and IP
    addresses are stored only as a one-way hash.</p>

<div class="stats">
    <div><b><?= $today ?></b><span>Views today</span></div>
    <div><b><?= $week ?></b><span>Last 7 days</span></div>
    <div><b><?= $month ?></b><span>Last 30 days</span></div>
    <div><b><?= $visitors ?></b><span>Visitors (7 days)</span></div>
    <div><b><?= $total ?></b><span>All time</span></div>
</div>

<section class="card">
    <h3>Views per day (last 14 days)</h3>
    <?php foreach ($days as $d): ?>
    <div class="bar"><span><?= e(date('d M', strtotime($d['d']))) ?></span>
        <i style="width:<?= round($d['c'] / $maxDay * 100) ?>%"></i><em><?= $d['c'] ?></em>
    </div>
    <?php endforeach; ?>
</section>

<div class="two">
    <section class="card">
        <h3>Most visited pages</h3>
        <?php foreach ($pages as $p): ?>
        <div class="bar"><span><?= e($p['n']) ?></span>
            <i style="width:<?= round((int)$p['c'] / $maxPage * 100) ?>%"></i><em><?= (int)$p['c'] ?></em>
        </div>
        <?php endforeach; if (!$pages) echo '<p class="hint">No traffic recorded yet.</p>'; ?>
    </section>

    <section class="card">
        <h3>Most viewed careers</h3>
        <?php foreach ($careers as $c): ?>
        <div class="bar"><span><?= e($c['n']) ?></span>
            <i style="width:<?= round((int)$c['c'] / $maxCareer * 100) ?>%"></i><em><?= (int)$c['c'] ?></em>
        </div>
        <?php endforeach; if (!$careers) echo '<p class="hint">No career views yet.</p>'; ?>
    </section>
</div>

<div class="two">
    <section class="card">
        <h3>Top searches</h3>
        <?php foreach ($searches as $s): ?>
        <div class="bar"><span><?= e($s['n']) ?></span>
            <i style="width:<?= round((int)$s['c'] / $maxSearch * 100) ?>%"></i><em><?= (int)$s['c'] ?></em>
        </div>
        <?php endforeach; if (!$searches) echo '<p class="hint">No searches recorded yet.</p>'; ?>
    </section>

    <section class="card">
        <h3>Where visitors come from</h3>
        <?php foreach ($referrers as $r): ?>
        <div class="bar"><span><?= e($r['n']) ?></span>
            <i style="width:<?= round((int)$r['c'] / $maxRef * 100) ?>%"></i><em><?= (int)$r['c'] ?></em>
        </div>
        <?php endforeach; if (!$referrers) echo '<p class="hint">No external referrers yet.</p>'; ?>
        <p class="hint">Direct visits are not listed.</p>
    </section>
</div>

<section class="card">
    <h3>Privacy note</h3>
    <p class="hint">
        This page stores page names, search words, referrer domains and a hashed visitor identifier.
        It does not store names, emails, raw IP addresses or anything that identifies a learner.
        See <a class="lnk" href="../privacy.php" target="_blank" rel="noopener">the privacy policy</a>.
    </p>
</section>

<p style="margin-top:14px"><a class="guide-btn guide-btn-outline" href="analytics.php">Learner analytics</a></p>

</main>
</body>

</html>
