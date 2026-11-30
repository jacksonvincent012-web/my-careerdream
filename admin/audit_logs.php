<?php require '../auth.php'; requireLogin(['admin']);
$page = max(1, (int)($_GET['page'] ?? 1)); $per = 60; $off = ($page - 1) * $per;
$rows = $pdo->query("SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT $per OFFSET $off")->fetchAll();
$total = (int)$pdo->query('SELECT COUNT(*) FROM audit_logs')->fetchColumn();
include '_header.php'; ?>
<h2>Audit trail</h2>
<p class="hint">Compliance log of actions performed across the platform.</p>
<div class="tablewrap">
    <table>
        <tr>
            <th>When</th>
            <th>Actor</th>
            <th>Role</th>
            <th>Action</th>
            <th>Entity</th>
            <th>Details</th>
            <th>IP</th>
        </tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['created_at']) ?></td>
                <td><?= e($r['actor']) ?></td>
                <td><?= e($r['role']) ?></td>
                <td><?= e($r['action']) ?></td>
                <td><?= e($r['entity']) ?><?= $r['entity_id'] ? ' #' . (int)$r['entity_id'] : '' ?></td>
                <td><?= e($r['details']) ?></td>
                <td><?= e($r['ip']) ?></td>
            </tr>
        <?php endforeach; if (!$rows) echo '<tr><td colspan="7">No audit entries yet.</td></tr>'; ?>
    </table>
</div>
<p>
    <?php if ($page > 1) echo '<a href="?' . e(http_build_query(array_merge($_GET, ['page' => $page - 1]))) . '">&larr; Previous</a> '; ?>
    <?php if (count($rows) === $per) echo '<a href="?' . e(http_build_query(array_merge($_GET, ['page' => $page + 1]))) . '">Next &rarr;</a>'; ?>
</p>
</main>
</body>

</html>
