<?php
require_once __DIR__ . '/../auth.php';
requireLogin(['school']);
$u = $_SESSION['user'];
$schoolId = (int)($u['school_id'] ?? 0);

$school = null;
if ($schoolId) {
    $stmt = $pdo->prepare('SELECT * FROM schools WHERE school_id = ? LIMIT 1');
    $stmt->execute([$schoolId]);
    $school = $stmt->fetch() ?: null;
}

$from = ' FROM career_profiles p JOIN learners l ON l.learner_id = p.learner_id WHERE l.school_id = ?';
$args = [$schoolId];

$totalStmt = $pdo->prepare('SELECT COUNT(*)' . $from);
$totalStmt->execute($args);
$total = (int)$totalStmt->fetchColumn();

$todayStmt = $pdo->prepare('SELECT COUNT(*)' . $from . ' AND DATE(p.created_at) = CURDATE()');
$todayStmt->execute($args);
$today = (int)$todayStmt->fetchColumn();

$guidStmt = $pdo->prepare('SELECT COUNT(*)' . $from . ' AND p.wants_guidance = 1');
$guidStmt->execute($args);
$guidance = (int)$guidStmt->fetchColumn();

$comboStmt = $pdo->prepare('SELECT COUNT(*) FROM learner_combinations lc JOIN learners l ON l.learner_id = lc.learner_id WHERE l.school_id = ?');
$comboStmt->execute($args); $combos = (int)$comboStmt->fetchColumn();

$careerStmt = $pdo->prepare('SELECT p.career_name n, COUNT(*) c' . $from . ' GROUP BY p.career_name ORDER BY c DESC LIMIT 10');
$careerStmt->execute($args); $careers = $careerStmt->fetchAll();

$pathStmt = $pdo->prepare('SELECT p.pathway n, COUNT(*) c' . $from . ' GROUP BY p.pathway ORDER BY c DESC');
$pathStmt->execute($args); $paths = $pathStmt->fetchAll();

$gradeStmt = $pdo->prepare('SELECT l.grade g, COUNT(*) c' . $from . ' GROUP BY l.grade ORDER BY l.grade');
$gradeStmt->execute($args); $grades = $gradeStmt->fetchAll();

$recentStmt = $pdo->prepare(
    'SELECT l.full_name, l.grade, p.career_name, p.pathway, p.profile_slug, p.wants_guidance, p.created_at
     FROM career_profiles p JOIN learners l ON l.learner_id = p.learner_id
     WHERE l.school_id = ? ORDER BY p.created_at DESC LIMIT 6'
);
$recentStmt->execute($args); $recent = $recentStmt->fetchAll();

$maxC = max(1, ...array_column($careers ?: [['c' => 1]], 'c'));
$maxG = max(1, ...array_column($grades ?: [['c' => 1]], 'c'));

include '_header.php';
?>

<h2><?= e($school['school_name'] ?? 'School dashboard') ?></h2>
<p class="hint">
    <?= $school ? e(trim(($school['county'] ?? '') . (($school['subcounty'] ?? '') ? ' · ' . $school['subcounty'] : ''))) : 'No school is linked to this account yet. Contact the administrator.' ?>
</p>

<?php if (!$schoolId): ?>
    <section class="card">
        <h3>Account not linked</h3>
        <p>This school account is not linked to a school record. Ask the administrator to link it under
            <strong>Admin → Schools</strong>.</p>
    </section>
<?php else: ?>

<div class="stats">
    <div><b><?= $total ?></b><span>Learner profiles</span></div>
    <div><b><?= $today ?></b><span>Added today</span></div>
    <div><b><?= $combos ?></b><span>Combinations chosen</span></div>
    <div class="warn"><b><?= $guidance ?></b><span>Need guidance</span></div>
</div>

<div class="two">
    <section class="card">
        <h3>Most chosen careers</h3>
        <?php foreach ($careers as $c): ?>
        <div class="bar"><span><?= e($c['n']) ?></span>
            <i style="width:<?= round((int)$c['c'] / $maxC * 100) ?>%"></i><em><?= (int)$c['c'] ?></em>
        </div>
        <?php endforeach; if (!$careers) echo '<p class="hint">No learner profiles yet.</p>'; ?>
    </section>
    <section class="card">
        <h3>Pathways chosen</h3>
        <?php foreach ($paths as $p): $pc = $total ? round((int)$p['c'] / $total * 100) : 0; ?>
        <div class="bar"><span><?= e($p['n']) ?></span><i style="width:<?= $pc ?>%"></i><em><?= $pc ?>%</em></div>
        <?php endforeach; if (!$paths) echo '<p class="hint">No pathway data yet.</p>'; ?>
        <p class="hint">Descriptive only — it shows what learners chose, not what is "best".</p>
    </section>
</div>

<div class="two">
    <section class="card">
        <h3>Learners by grade</h3>
        <?php foreach ($grades as $g): ?>
        <div class="bar"><span><?= e($g['g']) ?: 'Ungraded' ?></span>
            <i style="width:<?= round((int)$g['c'] / $maxG * 100) ?>%"></i><em><?= (int)$g['c'] ?></em>
        </div>
        <?php endforeach; if (!$grades) echo '<p class="hint">No learner profiles yet.</p>'; ?>
    </section>
    <section class="card">
        <h3>Teacher tools</h3>
        <p class="hint">Print a clean copy for a staff meeting or career day.</p>
        <p><button type="button" class="btn" onclick="window.print()">Print this report</button></p>
        <p class="hint">
            <a class="lnk" href="learners.php">All learners</a> &middot;
            <a class="lnk" href="../career-toolkit.php">Career toolkit</a> &middot;
            <a class="lnk" href="../subject-combinations.php">Subject combinations</a>
        </p>
    </section>
</div>

<section class="card">
    <h3>Latest profiles</h3>
    <div class="tablewrap">
        <table>
            <tr><th>Name</th><th>Grade</th><th>Career</th><th>Pathway</th><th>Added</th><th></th></tr>
            <?php foreach ($recent as $r): ?>
            <tr>
                <td><?= e($r['full_name']) ?><?= $r['wants_guidance'] ? ' <small>needs guidance</small>' : '' ?></td>
                <td><?= e($r['grade']) ?></td>
                <td><?= e($r['career_name']) ?></td>
                <td><?= e($r['pathway']) ?></td>
                <td><?= e(date('d M Y', strtotime($r['created_at']))) ?></td>
                <td><a href="../profile.php?s=<?= urlencode($r['profile_slug']) ?>" target="_blank">View</a></td>
            </tr>
            <?php endforeach; if (!$recent) echo '<tr><td colspan="6">No learner profiles yet. Share the profile link with your learners.</td></tr>'; ?>
        </table>
    </div>
</section>

<?php endif; ?>
</main>
</body>

</html>
