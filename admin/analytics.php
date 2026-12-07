<?php require '../auth.php'; requireAdminArea();
$sc = scopeSql();
$from = " FROM career_profiles p JOIN learners l ON l.learner_id=p.learner_id WHERE 1=1 $sc";

$total = (int)$pdo->query("SELECT COUNT(*)" . $from)->fetchColumn();
$guidance = (int)$pdo->query("SELECT COUNT(*)" . $from . " AND p.wants_guidance=1")->fetchColumn();
$counties = (int)$pdo->query("SELECT COUNT(DISTINCT l.county)" . $from)->fetchColumn();
$paths = $pdo->query("SELECT p.pathway n, COUNT(*) c" . $from . " GROUP BY p.pathway ORDER BY c DESC")->fetchAll();
$careers = $pdo->query("SELECT p.career_name n, COUNT(*) c" . $from . " GROUP BY p.career_name ORDER BY c DESC LIMIT 10")->fetchAll();
$countyRows = $pdo->query("SELECT l.county n, COUNT(*) c" . $from . " AND l.county IS NOT NULL AND l.county <> '' GROUP BY l.county ORDER BY c DESC LIMIT 10")->fetchAll();
$genderRows = $pdo->query("SELECT l.gender n, COUNT(*) c" . $from . " GROUP BY l.gender ORDER BY c DESC")->fetchAll();
$schoolRows = $pdo->query("SELECT s.school_name n, COUNT(l.learner_id) c FROM schools s LEFT JOIN learners l ON l.school_id=s.school_id GROUP BY s.school_id ORDER BY c DESC LIMIT 10")->fetchAll();
$maxPath = max(1, ...array_column($paths ?: [['c' => 1]], 'c'));
$maxCareer = max(1, ...array_column($careers ?: [['c' => 1]], 'c'));
$maxCounty = max(1, ...array_column($countyRows ?: [['c' => 1]], 'c'));
include '_header.php'; ?>
<h2>Analytics</h2>
<div class="stats">
    <div><b><?= $total ?></b><span>Profiles</span></div>
    <div><b><?= $guidance ?></b><span>Need guidance</span></div>
    <div><b><?= $counties ?></b><span>Counties</span></div>
    <div><b><?= (int)$pdo->query('SELECT COUNT(*) FROM schools')->fetchColumn() ?></b><span>Schools</span></div>
</div>

<div class="two">
    <section class="card">
        <h3>Career pathways</h3>
        <?php foreach ($paths as $p): $pc = $total ? round($p['c'] / $total * 100) : 0; ?>
            <div class="bar"><span><?= e($p['n']) ?></span><i style="width:<?= $pc ?>%"></i><em><?= $p['c'] ?> (<?= $pc ?>%)</em></div>
        <?php endforeach; if (!$paths) echo '<p class="hint">No profiles yet.</p>'; ?>
    </section>
    <section class="card">
        <h3>Gender distribution</h3>
        <?php foreach ($genderRows as $g): $gc = $total ? round($g['c'] / $total * 100) : 0; ?>
            <div class="bar"><span><?= e($g['n'] ?: 'Not specified') ?></span><i style="width:<?= $gc ?>%"></i><em><?= $g['c'] ?></em></div>
        <?php endforeach; if (!$genderRows) echo '<p class="hint">No data yet.</p>'; ?>
    </section>
</div>

<div class="two">
    <section class="card">
        <h3>Top careers</h3>
        <?php foreach ($careers as $c): ?>
            <div class="bar"><span><?= e($c['n']) ?></span><i style="width:<?= round($c['c'] / $maxCareer * 100) ?>%"></i><em><?= $c['c'] ?></em></div>
        <?php endforeach; if (!$careers) echo '<p class="hint">No profiles yet.</p>'; ?>
    </section>
    <section class="card">
        <h3>Top counties</h3>
        <?php foreach ($countyRows as $c): ?>
            <div class="bar"><span><?= e($c['n']) ?></span><i style="width:<?= round($c['c'] / $maxCounty * 100) ?>%"></i><em><?= $c['c'] ?></em></div>
        <?php endforeach; if (!$countyRows) echo '<p class="hint">No county data yet.</p>'; ?>
    </section>
</div>

<section class="card">
    <h3>Learners by school</h3>
    <?php foreach ($schoolRows as $s): $sc2 = max(1, $schoolRows[0]['c'] ?: 1); ?>
        <div class="bar"><span><?= e($s['n']) ?></span><i style="width:<?= round($s['c'] / $sc2 * 100) ?>%"></i><em><?= $s['c'] ?></em></div>
    <?php endforeach; if (!$schoolRows) echo '<p class="hint">No schools yet.</p>'; ?>
</section>
<p style="margin-top:14px"><a class="guide-btn guide-btn-outline" href="export.php">Export profiles (CSV)</a>
<a class="guide-btn guide-btn-outline" href="traffic.php">Public site traffic</a></p>
</main>
</body>

</html>
