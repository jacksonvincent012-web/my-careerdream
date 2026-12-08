<?php
require '../auth.php';
requireAdminArea();
require_once '../content_store.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: scholarships.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM scholarships WHERE scholarship_id = ? LIMIT 1');
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) {
    http_response_code(404);
    die('Scholarship not found. <a href="scholarships.php">Back to scholarships</a>');
}

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfCheck($_POST['csrf'] ?? '')) {
    $name        = trim((string)($_POST['name'] ?? ''));
    $provider    = trim((string)($_POST['provider'] ?? ''));
    $level       = trim((string)($_POST['level'] ?? ''));
    $eligibility = trim((string)($_POST['eligibility'] ?? ''));
    $deadline    = trim((string)($_POST['deadline'] ?? ''));
    $url         = trim((string)($_POST['url'] ?? ''));
    $status      = ($_POST['status'] ?? '') === 'hidden' ? 'hidden' : 'published';
    $sortOrder   = (int)($_POST['sort_order'] ?? 100);
    $link        = cleanLink($url);
    $image       = cleanImageRef($_POST['image'] ?? '') ?? (string)($row['image'] ?? '');

    if ($name === '') {
        $err = 'A scholarship name is required.';
    } elseif (mb_strlen($name) > 160 || mb_strlen($provider) > 160 || mb_strlen($level) > 60
        || mb_strlen($deadline) > 80 || mb_strlen($eligibility) > 2000) {
        $err = 'One of the fields is too long.';
    } elseif ($link === null) {
        $err = 'The link must be a full http(s) address, for example https://www.helb.co.ke.';
    } else {
        $pdo->prepare(
            'UPDATE scholarships SET name = ?, provider = ?, level = ?, eligibility = ?, deadline = ?,
                    url = ?, image = ?, status = ?, sort_order = ? WHERE scholarship_id = ?'
        )->execute([$name, $provider, $level, $eligibility, $deadline, $link, $image, $status, $sortOrder, $id]);

        auditLog($pdo, 'edit_scholarship', 'scholarship', $id, $name);
        $msg = 'Scholarship updated.';
        $stmt->execute([$id]);
        $row = $stmt->fetch();
    }
}

include '_header.php';
?>

<h2>Edit scholarship</h2>
<p class="hint">
    <a class="lnk" href="scholarships.php">&larr; Back to scholarships</a>
    &middot; <a class="lnk" href="../scholarships.php" target="_blank" rel="noopener">View public page</a>
</p>

<?php if ($msg): ?><p class="ok"><?= e($msg) ?></p><?php endif; ?>
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>

<form method="post" class="card">
    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">

    <label>Name<input name="name" value="<?= e($row['name']) ?>" required maxlength="160"></label>
    <label>Provider<input name="provider" value="<?= e($row['provider']) ?>" maxlength="160"></label>

    <div class="row">
        <label>Level<input name="level" value="<?= e($row['level']) ?>" maxlength="60"></label>
        <label>Deadline<input name="deadline" value="<?= e($row['deadline']) ?>" maxlength="80"></label>
    </div>

    <label>Who qualifies<textarea name="eligibility" rows="4" maxlength="2000"><?= e($row['eligibility']) ?></textarea></label>
    <label>Official link<input type="url" name="url" value="<?= e($row['url']) ?>" maxlength="255"></label>
    <label>Scholarship image (path like images/students/student-01.jpg or an https:// URL)<input name="image" maxlength="255" value="<?= e($row['image'] ?? '') ?>"></label>

    <div class="row">
        <label>Status
            <select name="status">
                <option value="published"<?= $row['status'] === 'published' ? ' selected' : '' ?>>Published</option>
                <option value="hidden"<?= $row['status'] === 'hidden' ? ' selected' : '' ?>>Hidden</option>
            </select>
        </label>
        <label>Order<input type="number" name="sort_order" value="<?= (int)$row['sort_order'] ?>" min="0" max="9999"></label>
    </div>

    <button class="btn" type="submit">SAVE CHANGES</button>
</form>

<p class="hint">Added <?= e($row['created_at']) ?><?php if ($row['updated_at'] !== $row['created_at']): ?>
    &middot; last updated <?= e($row['updated_at']) ?><?php endif; ?>.</p>

</main>
</body>

</html>
