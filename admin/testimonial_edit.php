<?php
require '../auth.php';
requireAdminArea();
require_once '../content_store.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: testimonials.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM testimonials WHERE testimonial_id = ? LIMIT 1');
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) {
    http_response_code(404);
    die('Testimonial not found. <a href="testimonials.php">Back to testimonials</a>');
}

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfCheck($_POST['csrf'] ?? '')) {
    $name      = trim((string)($_POST['name'] ?? ''));
    $school    = trim((string)($_POST['school'] ?? ''));
    $career    = trim((string)($_POST['career'] ?? ''));
    $photo     = trim((string)($_POST['photo'] ?? ''));
    $photoAlt  = trim((string)($_POST['photo_alt'] ?? ''));
    $quote     = trim((string)($_POST['quote'] ?? ''));
    $status    = ($_POST['status'] ?? '') === 'hidden' ? 'hidden' : 'published';
    $sortOrder = (int)($_POST['sort_order'] ?? 100);
    $photoOk   = cleanImageRef($photo);

    if ($name === '' || $quote === '') {
        $err = 'A learner name and a quote are required.';
    } elseif (mb_strlen($name) > 80 || mb_strlen($school) > 120 || mb_strlen($career) > 120
        || mb_strlen($photoAlt) > 255) {
        $err = 'One of the fields is too long.';
    } elseif ($photoOk === null) {
        $err = 'The photo must be an images/... path or a full http(s) link.';
    } elseif ($photoOk !== '' && $photoAlt === '') {
        $err = 'Please describe the photo in the alt text box for screen readers.';
    } else {
        $pdo->prepare(
            'UPDATE testimonials SET name = ?, school = ?, career = ?, photo = ?, photo_alt = ?,
                    quote = ?, status = ?, sort_order = ? WHERE testimonial_id = ?'
        )->execute([$name, $school, $career, $photoOk, $photoAlt, $quote, $status, $sortOrder, $id]);

        auditLog($pdo, 'edit_testimonial', 'testimonial', $id, $name);
        $msg = 'Testimonial updated.';
        $stmt->execute([$id]);
        $row = $stmt->fetch();
    }
}

include '_header.php';
?>

<h2>Edit testimonial</h2>
<p class="hint">
    <a class="lnk" href="testimonials.php">&larr; Back to testimonials</a>
    &middot; <a class="lnk" href="../testimonials.php" target="_blank" rel="noopener">View public page</a>
</p>

<?php if ($msg): ?><p class="ok"><?= e($msg) ?></p><?php endif; ?>
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>

<form method="post" class="card">
    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">

    <label>Learner name<input name="name" value="<?= e($row['name']) ?>" required maxlength="80"></label>
    <div class="row">
        <label>School<input name="school" value="<?= e($row['school']) ?>" maxlength="120"></label>
        <label>Career dream<input name="career" value="<?= e($row['career']) ?>" maxlength="120"></label>
    </div>
    <label>Quote<textarea name="quote" rows="5" required maxlength="600"><?= e($row['quote']) ?></textarea></label>

    <label>Photo path or link
        <input name="photo" value="<?= e($row['photo']) ?>" maxlength="255"
               placeholder="images/pexels-...jpg or https://...">
    </label>
    <label>Photo description (alt text)
        <input name="photo_alt" value="<?= e($row['photo_alt']) ?>" maxlength="255"
               placeholder="Kenyan learner smiling outside a school">
    </label>

    <div class="row">
        <label>Status
            <select name="status">
                <option value="published"<?= $row['status'] === 'published' ? ' selected' : '' ?>>Published</option>
                <option value="hidden"<?= $row['status'] === 'hidden' ? ' selected' : '' ?>>Hidden</option>
            </select>
        </label>
        <label>Order<input type="number" name="sort_order" value="<?= (int)$row['sort_order'] ?>" min="0" max="9999"></label>
    </div>

    <?php if ($row['photo']): ?>
        <p class="hint">Current photo:</p>
        <img src="<?= preg_match('#^https?://#i', $row['photo']) ? e($row['photo']) : '../' . e(ltrim($row['photo'], '/')) ?>"
             alt="<?= e($row['photo_alt']) ?>" style="max-width:220px;border-radius:10px">
    <?php endif; ?>

    <button class="btn" type="submit">SAVE CHANGES</button>
</form>

<p class="hint">Added <?= e($row['created_at']) ?><?php if ($row['updated_at'] !== $row['created_at']): ?>
    &middot; last updated <?= e($row['updated_at']) ?><?php endif; ?>.</p>

</main>
</body>

</html>
