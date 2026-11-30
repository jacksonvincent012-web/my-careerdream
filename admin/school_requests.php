<?php require '../auth.php'; requireLogin(['admin']);
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfCheck($_POST['csrf'] ?? '')) {
    $rid = (int)($_POST['id'] ?? 0);
    $r = $pdo->prepare('SELECT * FROM school_requests WHERE request_id=?');
    $r->execute([$rid]);
    $req = $r->fetch();
    if ($req && ($_POST['act'] ?? '') === 'approve') {
        $pdo->prepare('INSERT INTO schools (school_name,county,subcounty,school_type) VALUES (?,?,?,?)')
            ->execute([$req['school_name'], $req['county'], $req['subcounty'], $req['school_type']]);
        $pdo->prepare("UPDATE school_requests SET status='approved' WHERE request_id=?")->execute([$rid]);
        auditLog($pdo, 'approve_school_request', 'school_request', $rid, $req['school_name']);
        $msg = 'Request approved and school added.';
    } elseif ($req && ($_POST['act'] ?? '') === 'reject') {
        $pdo->prepare("UPDATE school_requests SET status='rejected' WHERE request_id=?")->execute([$rid]);
        auditLog($pdo, 'reject_school_request', 'school_request', $rid, $req['school_name']);
        $msg = 'Request rejected.';
    }
}
$rows = $pdo->query('SELECT * FROM school_requests ORDER BY created_at DESC')->fetchAll();
include '_header.php'; ?>
<h2>School onboarding requests</h2>
<?php if ($msg) echo '<p class="ok">' . e($msg) . '</p>'; ?>
<div class="tablewrap">
    <table>
        <tr>
            <th>School</th>
            <th>County</th>
            <th>Type</th>
            <th>Contact</th>
            <th>Status</th>
            <th></th>
        </tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['school_name']) ?></td>
                <td><?= e($r['county']) ?></td>
                <td><?= e($r['school_type']) ?></td>
                <td><?= e($r['contact_name']) ?><br><small><?= e($r['contact_email']) ?> <?= e($r['contact_phone']) ?></small></td>
                <td><?= e($r['status']) ?></td>
                <td>
                    <?php if ($r['status'] === 'pending'): ?>
                        <form method="post" style="display:inline">
                            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                            <input type="hidden" name="id" value="<?= $r['request_id'] ?>">
                            <button name="act" value="approve" class="lnk">Approve</button>
                            <button name="act" value="reject" class="lnk">Reject</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; if (!$rows) echo '<tr><td colspan="6">No requests yet.</td></tr>'; ?>
    </table>
</div>
</main>
</body>

</html>
