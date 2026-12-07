<?php
require '../auth.php';
requireAdminArea();
require_once '../career_catalog.php';
require_once '../career_directory.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfCheck($_POST['csrf'] ?? '') && ($_POST['do'] ?? '') === 'refresh') {
    careerDirectory($pdo, true);
    auditLog($pdo, 'refresh_career_cache', 'career', null, null);
    $msg = 'Career list cache rebuilt.';
}

$q = trim((string)($_GET['q'] ?? ''));
$editedOnly = isset($_GET['edited']) && $_GET['edited'] === '1';

$catalog = careerCatalog($pdo);
$overrides = [];
foreach ($pdo->query('SELECT career_name, updated_at, updated_by FROM career_overrides') as $row) {
    $overrides[careerKey((string)$row['career_name'])] = $row;
}

$filtered = [];
foreach ($catalog as $item) {
    $key = careerKey($item['name']);
    $isEdited = isset($overrides[$key]);
    if ($editedOnly && !$isEdited) {
        continue;
    }
    if ($q !== '') {
        $haystack = $item['name'] . ' ' . $item['pathway'] . ' ' . $item['source'];
        if (stripos($haystack, $q) === false) {
            continue;
        }
    }
    $item['edited'] = $isEdited ? $overrides[$key] : null;
    $filtered[] = $item;
}

$perPage = 40;
$total = count($filtered);
$pages = max(1, (int)ceil($total / $perPage));
$page = min($pages, max(1, (int)($_GET['page'] ?? 1)));
$items = array_slice($filtered, ($page - 1) * $perPage, $perPage);

$query = function (array $changes = []) use ($q, $editedOnly): string {
    $params = array_merge([
        'q' => $q,
        'edited' => $editedOnly ? '1' : '',
    ], $changes);
    $params = array_filter($params, fn($v) => $v !== '');
    return 'careers.php' . ($params ? '?' . http_build_query($params) : '');
};

include '_header.php';
?>

<h2>Career guides</h2>
<p class="hint">
    <strong><?= count($catalog) ?></strong> careers in the catalogue,
    <strong><?= count($overrides) ?></strong> with admin edits.
    Edits replace the generated text on the public guide and in the career list.
    Resetting a career restores the original generated content.
</p>

<?php if ($msg): ?><p class="ok"><?= e($msg) ?></p><?php endif; ?>

<form method="post" style="margin:10px 0">
    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
    <input type="hidden" name="do" value="refresh">
    <button class="lnk" type="submit">Rebuild the public career list cache</button>
    <span class="hint">&middot; do this after changing the toolkit data files or the careers table</span>
</form>

<form class="card" method="get" action="careers.php" style="display:flex;gap:12px;flex-wrap:wrap;align-items:end">
    <label style="flex:1;min-width:220px">Search
        <input name="q" value="<?= e($q) ?>" placeholder="Career, pathway or source">
    </label>
    <label class="check" style="margin-bottom:6px">
        <input type="checkbox" name="edited" value="1"<?= $editedOnly ? ' checked' : '' ?>> Edited only
    </label>
    <button class="btn" type="submit">FILTER</button>
    <?php if ($q !== '' || $editedOnly): ?>
        <a class="lnk" href="careers.php">Clear</a>
    <?php endif; ?>
</form>

<div class="tablewrap" style="margin-top:14px">
    <table>
        <tr>
            <th>Career</th>
            <th>Pathway</th>
            <th>Source</th>
            <th>Edited</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($items as $item): $key = careerKey($item['name']); ?>
        <tr>
            <td><strong><?= e($item['name']) ?></strong></td>
            <td><?= e($item['pathway']) ?></td>
            <td><?= e($item['source']) ?></td>
            <td>
                <?php if ($item['edited']): ?>
                    <?= e(date('d M Y', strtotime($item['edited']['updated_at']))) ?>
                    <?php if ($item['edited']['updated_by']): ?>
                        <br><small class="hint"><?= e($item['edited']['updated_by']) ?></small>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="hint">No</span>
                <?php endif; ?>
            </td>
            <td>
                <a class="lnk" href="career_edit.php?name=<?= urlencode($item['name']) ?>">Edit</a>
                &middot;
                <a class="lnk" href="../career.php?name=<?= urlencode($item['name']) ?>" target="_blank" rel="noopener">View</a>
            </td>
        </tr>
        <?php endforeach; if (!$items): ?>
        <tr><td colspan="5">No careers match that search.</td></tr>
        <?php endif; ?>
    </table>
</div>

<?php if ($pages > 1): ?>
<p class="hint" style="margin-top:14px">
    <?php if ($page > 1): ?><a class="lnk" href="<?= e($query(['page' => $page - 1])) ?>">&larr; Previous</a><?php endif; ?>
    &nbsp; Page <?= $page ?> of <?= $pages ?> &nbsp;
    <?php if ($page < $pages): ?><a class="lnk" href="<?= e($query(['page' => $page + 1])) ?>">Next &rarr;</a><?php endif; ?>
</p>
<?php endif; ?>

</main>
</body>

</html>
