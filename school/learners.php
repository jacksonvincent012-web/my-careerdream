<?php
require_once __DIR__ . '/../auth.php';
requireLogin(['school']);
$u = $_SESSION['user'];
$schoolId = (int)($u['school_id'] ?? 0);

// Approve / hide a learner profile (only within this school)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfCheck($_POST['csrf'] ?? '')) {
    $st = ($_POST['act'] ?? '') === 'hide' ? 'hidden' : 'approved';
    $pdo->prepare('UPDATE learners SET status = ? WHERE learner_id = ? AND school_id = ?')
        ->execute([$st, (int)($_POST['id'] ?? 0), $schoolId]);
    auditLog($pdo, $st === 'hidden' ? 'hide_profile' : 'approve_profile', 'learner', (int)($_POST['id'] ?? 0), null);
    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

$where = ' AND l.school_id = ?';
$args = [$schoolId];
if (($q = trim($_GET['q'] ?? '')) !== '') {
    $where .= ' AND (l.full_name LIKE ? OR p.career_name LIKE ? OR l.learner_code LIKE ?)';
    $args[] = "%$q%"; $args[] = "%$q%"; $args[] = "%$q%";
}
if (!empty($_GET['pathway'])) { $where .= ' AND p.pathway = ?'; $args[] = $_GET['pathway']; }
if (!empty($_GET['guidance'])) { $where .= ' AND p.wants_guidance = 1'; }

$page = max(1, (int)($_GET['page'] ?? 1));
$per = 50;
$off = ($page - 1) * $per;

$stmt = $pdo->prepare(
    "SELECT l.learner_id, l.learner_code, l.full_name, l.grade, l.status,
            p.career_name, p.pathway, p.profile_slug, p.wants_guidance,
            (SELECT lc.combo_code FROM learner_combinations lc WHERE lc.learner_id = l.learner_id ORDER BY lc.id DESC LIMIT 1) AS combo_code
     FROM career_profiles p JOIN learners l ON l.learner_id = p.learner_id
     WHERE 1=1 $where
     ORDER BY p.created_at DESC LIMIT $per OFFSET $off"
);
$stmt->execute($args);
$rows = $stmt->fetchAll();

include '_header.php';
?>

<h2>Learners</h2>
<p class="hint">Only learners linked to your school are shown. To add a learner, open
    <a class="lnk" href="../create.php" target="_blank" rel="noopener">the profile form</a> and select your school.</p>

<form class="filters" method="get">
    <input name="q" placeholder="Search name, code or career" value="<?= e($_GET['q'] ?? '') ?>">
    <select name="pathway">
        <option value="">All pathways</option>
        <?php foreach (['STEM', 'SOCIAL SCIENCES', 'ARTS & SPORTS', 'UNDECIDED'] as $p): ?>
            <option<?= ($_GET['pathway'] ?? '') === $p ? ' selected' : '' ?>><?= e($p) ?></option>
        <?php endforeach; ?>
    </select>
    <label class="check"><input type="checkbox" name="guidance" value="1"
            <?= !empty($_GET['guidance']) ? 'checked' : '' ?>> Guidance only</label>
    <button class="btn" style="width:auto;padding:10px 20px">Filter</button>
</form>

<div class="tablewrap">
    <table>
        <tr>
            <th>Code</th>
            <th>Name</th>
            <th>Grade</th>
            <th>Career</th>
            <th>Pathway</th>
            <th>Combination</th>
            <th>Status</th>
            <th></th>
        </tr>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= e($r['learner_code']) ?></td>
            <td><?= e($r['full_name']) ?><?= $r['wants_guidance'] ? ' <small>needs guidance</small>' : '' ?></td>
            <td><?= e($r['grade']) ?></td>
            <td><?= e($r['career_name']) ?></td>
            <td><?= e($r['pathway']) ?></td>
            <td><?= e($r['combo_code'] ?: '-') ?></td>
            <td><?= e($r['status']) ?></td>
            <td>
                <a href="../profile.php?s=<?= urlencode($r['profile_slug']) ?>" target="_blank">View</a>
                <form method="post" style="display:inline">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                    <input type="hidden" name="id" value="<?= (int)$r['learner_id'] ?>">
                    <button name="act" value="<?= $r['status'] === 'hidden' ? 'approve' : 'hide' ?>"
                        class="lnk"><?= $r['status'] === 'hidden' ? 'Approve' : 'Hide' ?></button>
                </form>
            </td>
        </tr>
        <?php endforeach; if (!$rows) echo '<tr><td colspan="8">No learners found.</td></tr>'; ?>
    </table>
</div>

<p>
    <?php if ($page > 1): ?><a href="?<?= e(http_build_query(array_merge($_GET, ['page' => $page - 1]))) ?>">&larr; Previous</a> <?php endif; ?>
    <?php if (count($rows) === $per): ?><a href="?<?= e(http_build_query(array_merge($_GET, ['page' => $page + 1]))) ?>">Next &rarr;</a><?php endif; ?>
</p>

<p><button type="button" class="btn" style="width:auto;padding:10px 20px" onclick="window.print()">Print list</button></p>

</main>
</body>

</html>
