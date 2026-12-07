<?php
require '../auth.php';
requireAdminArea();
require_once '../content_store.php';

$msg = '';
$err = '';
$form = [
    'name' => '', 'school' => '', 'career' => '', 'photo' => '', 'photo_alt' => '',
    'quote' => '', 'status' => 'published', 'sort_order' => 100,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfCheck($_POST['csrf'] ?? '')) {
    $do = $_POST['do'] ?? '';

    if ($do === 'create') {
        $form = [
            'name'       => trim((string)($_POST['name'] ?? '')),
            'school'     => trim((string)($_POST['school'] ?? '')),
            'career'     => trim((string)($_POST['career'] ?? '')),
            'photo'      => trim((string)($_POST['photo'] ?? '')),
            'photo_alt'  => trim((string)($_POST['photo_alt'] ?? '')),
            'quote'      => trim((string)($_POST['quote'] ?? '')),
            'status'     => ($_POST['status'] ?? '') === 'hidden' ? 'hidden' : 'published',
            'sort_order' => (int)($_POST['sort_order'] ?? 100),
        ];
        $photo = cleanImageRef($form['photo']);

        if ($form['name'] === '' || $form['quote'] === '') {
            $err = 'A learner name and a quote are required.';
        } elseif (mb_strlen($form['name']) > 80 || mb_strlen($form['school']) > 120
            || mb_strlen($form['career']) > 120 || mb_strlen($form['photo_alt']) > 255) {
            $err = 'One of the fields is too long.';
        } elseif ($photo === null) {
            $err = 'The photo must be an images/... path or a full http(s) link.';
        } elseif ($photo !== '' && $form['photo_alt'] === '') {
            $err = 'Please describe the photo in the alt text box for screen readers.';
        } else {
            $pdo->prepare(
                'INSERT INTO testimonials (name, school, career, photo, photo_alt, quote, status, sort_order)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute([
                $form['name'], $form['school'], $form['career'], $photo,
                $form['photo_alt'], $form['quote'], $form['status'], $form['sort_order'],
            ]);
            auditLog($pdo, 'add_testimonial', 'testimonial', (int)$pdo->lastInsertId(), $form['name']);
            $msg = 'Testimonial added.';
            $form = [
                'name' => '', 'school' => '', 'career' => '', 'photo' => '', 'photo_alt' => '',
                'quote' => '', 'status' => 'published', 'sort_order' => 100,
            ];
        }
    } elseif ($do === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare(
            "UPDATE testimonials SET status = IF(status = 'published', 'hidden', 'published')
             WHERE testimonial_id = ?"
        )->execute([$id]);
        auditLog($pdo, 'toggle_testimonial', 'testimonial', $id, null);
        $msg = 'Visibility updated.';
    } elseif ($do === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM testimonials WHERE testimonial_id = ?')->execute([$id]);
        auditLog($pdo, 'delete_testimonial', 'testimonial', $id, null);
        $msg = 'Testimonial deleted.';
    }
}

$rows = $pdo->query('SELECT * FROM testimonials ORDER BY sort_order, testimonial_id')->fetchAll();
$published = 0;
foreach ($rows as $r) {
    if ($r['status'] === 'published') {
        $published++;
    }
}

include '_header.php';
?>

<h2>Testimonials</h2>
<p class="hint">
    These appear on the public <a class="lnk" href="../testimonials.php" target="_blank" rel="noopener">Testimonials page</a>.
    Hidden items stay saved but are not shown. Smaller order numbers appear first.
</p>

<?php if ($msg): ?><p class="ok"><?= e($msg) ?></p><?php endif; ?>
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>

<div class="two">
    <form class="card" method="post">
        <h3>Add a testimonial</h3>
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <input type="hidden" name="do" value="create">

        <label>Learner name<input name="name" value="<?= e($form['name']) ?>" required maxlength="80"></label>
        <div class="row">
            <label>School<input name="school" value="<?= e($form['school']) ?>" maxlength="120"></label>
            <label>Career dream<input name="career" value="<?= e($form['career']) ?>" maxlength="120"></label>
        </div>
        <label>Quote<textarea name="quote" rows="4" required maxlength="600"><?= e($form['quote']) ?></textarea></label>

        <label>Photo path or link
            <input name="photo" value="<?= e($form['photo']) ?>" maxlength="255"
                   placeholder="images/pexels-...jpg or https://...">
        </label>
        <label>Photo description (alt text)
            <input name="photo_alt" value="<?= e($form['photo_alt']) ?>" maxlength="255"
                   placeholder="Kenyan learner smiling outside a school">
        </label>

        <div class="row">
            <label>Status
                <select name="status">
                    <option value="published"<?= $form['status'] === 'published' ? ' selected' : '' ?>>Published</option>
                    <option value="hidden"<?= $form['status'] === 'hidden' ? ' selected' : '' ?>>Hidden</option>
                </select>
            </label>
            <label>Order<input type="number" name="sort_order" value="<?= (int)$form['sort_order'] ?>" min="0" max="9999"></label>
        </div>

        <button class="btn" type="submit">ADD TESTIMONIAL</button>
    </form>

    <section class="card">
        <h3>How this works</h3>
        <p class="hint">
            <strong><?= count($rows) ?></strong> testimonial<?= count($rows) === 1 ? '' : 's' ?> saved,
            <strong><?= $published ?></strong> published.
        </p>
        <ul class="guide-list">
            <li>Only add a quote when the learner (or their guardian) has agreed to share it.</li>
            <li>Use a first name plus initial if the learner does not want a full name shown.</li>
            <li>Keep photos positive and relevant. Add alt text so screen readers can describe them.</li>
            <li>Hide a testimonial instead of deleting it if you may want it back later.</li>
        </ul>
    </section>
</div>

<div class="tablewrap">
    <table>
        <tr>
            <th>Learner</th>
            <th>Quote</th>
            <th>Career</th>
            <th>Order</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td>
                <?= e($r['name']) ?>
                <?php if ($r['school']): ?><br><small class="hint"><?= e($r['school']) ?></small><?php endif; ?>
            </td>
            <td style="max-width:340px"><?= e(mb_strimwidth($r['quote'], 0, 100, '...')) ?></td>
            <td><?= e($r['career'] ?: '-') ?></td>
            <td><?= (int)$r['sort_order'] ?></td>
            <td><?= $r['status'] === 'published' ? 'Published' : 'Hidden' ?></td>
            <td>
                <a class="lnk" href="testimonial_edit.php?id=<?= (int)$r['testimonial_id'] ?>">Edit</a>
                &middot;
                <form method="post" style="display:inline">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                    <input type="hidden" name="do" value="toggle">
                    <input type="hidden" name="id" value="<?= (int)$r['testimonial_id'] ?>">
                    <button class="lnk" type="submit"><?= $r['status'] === 'published' ? 'Hide' : 'Publish' ?></button>
                </form>
                &middot;
                <form method="post" style="display:inline"
                      onsubmit="return confirm('Delete this testimonial? This cannot be undone.')">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                    <input type="hidden" name="do" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$r['testimonial_id'] ?>">
                    <button class="lnk" type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; if (!$rows): ?>
        <tr><td colspan="6">No testimonials saved yet. Add the first one above.</td></tr>
        <?php endif; ?>
    </table>
</div>

<p class="hint" style="margin-top:12px">
    The public page falls back to the bundled sample quotes only if the database cannot be reached.
</p>

</main>
</body>

</html>
