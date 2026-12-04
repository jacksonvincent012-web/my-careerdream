<?php require '../auth.php'; requireAdminArea();
$u = $_SESSION['user']; $sc = scopeSql();

// Approve / hide a profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfCheck($_POST['csrf'] ?? '')) {
  $st = ($_POST['act'] ?? '') === 'hide' ? 'hidden' : 'approved';
  $extra = $u['role'] === 'school' ? ' AND school_id=' . (int)$u['school_id'] : '';
  $pdo->prepare("UPDATE learners SET status=? WHERE learner_id=?$extra")->execute([$st, (int)$_POST['id']]);
  auditLog($pdo, $st === 'hidden' ? 'hide_profile' : 'approve_profile', 'learner', (int)$_POST['id'], null);
  header('Location: ' . $_SERVER['REQUEST_URI']); exit;
}

$where = ''; $args = [];
if (($q = trim($_GET['q'] ?? '')) !== '') { $where .= ' AND (l.full_name LIKE ? OR p.career_name LIKE ?)'; $args[] = "%$q%"; $args[] = "%$q%"; }
if (!empty($_GET['pathway'])) { $where .= ' AND p.pathway=?'; $args[] = $_GET['pathway']; }
if (!empty($_GET['guidance'])) { $where .= ' AND p.wants_guidance=1'; }
$page = max(1, (int)($_GET['page'] ?? 1)); $per = 50; $off = ($page - 1) * $per;

$s = $pdo->prepare("SELECT l.learner_id,l.learner_code,l.full_name,l.grade,l.status,p.career_name,p.pathway,p.profile_slug,p.wants_guidance,
  (SELECT lc.combo_code FROM learner_combinations lc WHERE lc.learner_id=l.learner_id ORDER BY lc.id DESC LIMIT 1) AS combo_code
  FROM career_profiles p JOIN learners l ON l.learner_id=p.learner_id WHERE 1=1 $sc $where
  ORDER BY p.created_at DESC LIMIT $per OFFSET $off");
$s->execute($args); $rows = $s->fetchAll();
include '_header.php'; ?>

<h2>Learners</h2>
<form class="filters" method="get">
    <input name="q" placeholder="Search name or career" value="<?= e($_GET['q'] ?? '') ?>">
    <select name="pathway">
        <option value="">All pathways</option>
        <?php foreach (['STEM', 'SOCIAL SCIENCES', 'ARTS & SPORTS', 'UNDECIDED'] as $p) echo '<option' . (($_GET['pathway'] ?? '') === $p ? ' selected' : '') . '>' . e($p) . '</option>'; ?>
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
                <a href="learner_edit.php?id=<?= (int)$r['learner_id'] ?>">Edit</a>
                <form method="post" style="display:inline">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                    <input type="hidden" name="id" value="<?= $r['learner_id'] ?>">
                    <button name="act" value="<?= $r['status'] === 'hidden' ? 'approve' : 'hide' ?>"
                        class="lnk"><?= $r['status'] === 'hidden' ? 'Approve' : 'Hide' ?></button>
                </form>
            </td>
        </tr>
        <?php endforeach; if (!$rows) echo '<tr><td colspan="8">No learners found.</td></tr>'; ?>
    </table>
</div>
<p>
    <?php if ($page > 1) echo '<a href="?' . e(http_build_query(array_merge($_GET, ['page' => $page - 1]))) . '">&larr; Previous</a> '; ?>
    <?php if (count($rows) === $per) echo '<a href="?' . e(http_build_query(array_merge($_GET, ['page' => $page + 1]))) . '">Next &rarr;</a>'; ?>
</p>
</main>
</body>

</html>