<?php require '../auth.php'; requireAdminArea();
$sc = scopeSql();
$from = " FROM career_profiles p JOIN learners l ON l.learner_id=p.learner_id WHERE 1=1 $sc";
$total   = (int)$pdo->query("SELECT COUNT(*)" . $from)->fetchColumn();
$today   = (int)$pdo->query("SELECT COUNT(*)" . $from . " AND DATE(p.created_at)=CURDATE()")->fetchColumn();
$guidance= (int)$pdo->query("SELECT COUNT(*)" . $from . " AND p.wants_guidance=1")->fetchColumn();
$counties= (int)$pdo->query("SELECT COUNT(DISTINCT l.county)" . $from)->fetchColumn();
$schools = $_SESSION['user']['role'] === 'admin' ? (int)$pdo->query('SELECT COUNT(*) FROM schools')->fetchColumn() : 1;
$careers = $pdo->query("SELECT p.career_name n, COUNT(*) c" . $from . " GROUP BY p.career_name ORDER BY c DESC LIMIT 10")->fetchAll();
$paths   = $pdo->query("SELECT p.pathway n, COUNT(*) c" . $from . " GROUP BY p.pathway ORDER BY c DESC")->fetchAll();
$maxC = max(1, ...array_column($careers ?: [['c' => 1]], 'c'));
$grades = $pdo->query("SELECT l.grade AS g, COUNT(*) AS c" . $from . " GROUP BY l.grade ORDER BY l.grade")->fetchAll();
$maxG = max(1, ...array_column($grades ?: [['c' => 1]], 'c'));
$enrolledSchools = $pdo->query("SELECT COALESCE(s.school_name, l.school_other) AS g, COUNT(*) AS c FROM career_profiles p JOIN learners l ON l.learner_id=p.learner_id LEFT JOIN schools s ON s.school_id = l.school_id WHERE 1=1 $sc GROUP BY COALESCE(s.school_name, l.school_other) ORDER BY c DESC LIMIT 12")->fetchAll();
$maxS = max(1, ...array_column($enrolledSchools ?: [['c' => 1]], 'c'));
include '_header.php'; ?>

<h2>Dashboard</h2>
<div class="stats">
    <div><b><?= $total ?></b><span>Career profiles</span></div>
    <div><b><?= $today ?></b><span>Today</span></div>
    <div><b><?= $schools ?></b><span>Schools</span></div>
    <div><b><?= $counties ?></b><span>Counties</span></div>
    <div class="warn"><b><?= $guidance ?></b><span>Needs guidance</span></div>
</div>

<div class="two">
    <section class="card">
        <h3>Most selected careers</h3>
        <?php foreach ($careers as $c): ?>
        <div class="bar"><span><?= e($c['n']) ?></span>
            <i style="width:<?= round($c['c'] / $maxC * 100) ?>%"></i><em><?= $c['c'] ?></em>
        </div>
        <?php endforeach; if (!$careers) echo '<p class="hint">No profiles yet.</p>'; ?>
    </section>
    <section class="card">
        <h3>Career pathways</h3>
        <?php foreach ($paths as $p): $pc = $total ? round($p['c'] / $total * 100) : 0; ?>
        <div class="bar"><span><?= e($p['n']) ?></span><i style="width:<?= $pc ?>%"></i><em><?= $pc ?>%</em></div>
        <?php endforeach; ?>
        <p class="hint">Descriptive data only. It shows what learners chose, not what is "best".</p>
    </section>
</div>

<div class="two">
    <section class="card">
        <h3>Students enrolled by grade</h3>
        <?php foreach ($grades as $g): ?>
        <div class="bar"><span><?= e($g['g']) ?: 'Ungraded' ?></span><i style="width:<?= round((int)$g['c'] / $maxG * 100) ?>%"></i><em><?= (int)$g['c'] ?></em></div>
        <?php endforeach; if (!$grades) echo '<p class="hint">No profiles yet.</p>'; ?>
    </section>
    <section class="card">
        <h3>Schools with enrolled students</h3>
        <?php foreach ($enrolledSchools as $s): ?>
        <div class="bar"><span><?= e($s['g']) ?></span><i style="width:<?= round((int)$s['c'] / $maxS * 100) ?>%"></i><em><?= (int)$s['c'] ?></em></div>
        <?php endforeach; if (!$enrolledSchools) echo '<p class="hint">No profiles yet.</p>'; ?>
    </section>
</div>

<div class="two">
    <section class="card">
        <h3>Teacher tools</h3>
        <p class="hint">Quick links and a clean print view for classroom use.</p>
        <p><button type="button" class="btn" onclick="window.print()">Print this report</button></p>
        <p class="hint">
            <a class="lnk" href="../career-toolkit.php">Career toolkit</a> &middot;
            <a class="lnk" href="../subject-combinations.php">Subject combinations</a> &middot;
            <a class="lnk" href="../careers.php">Career guides</a>
        </p>
    </section>
</div>
</main>
</body>

</html>