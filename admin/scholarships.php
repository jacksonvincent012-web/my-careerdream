<?php
require '../auth.php';
requireAdminArea();
require_once '../content_store.php';

$msg = '';
$err = '';
$form = [
    'name' => '', 'provider' => '', 'level' => '', 'eligibility' => '',
    'deadline' => '', 'url' => '', 'image' => '', 'status' => 'published', 'sort_order' => 100,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfCheck($_POST['csrf'] ?? '')) {
    $do = $_POST['do'] ?? '';

    if ($do === 'create') {
        $form = [
            'name'        => trim((string)($_POST['name'] ?? '')),
            'provider'    => trim((string)($_POST['provider'] ?? '')),
            'level'       => trim((string)($_POST['level'] ?? '')),
            'eligibility' => trim((string)($_POST['eligibility'] ?? '')),
            'deadline'    => trim((string)($_POST['deadline'] ?? '')),
            'url'         => trim((string)($_POST['url'] ?? '')),
            'image'       => cleanImageRef($_POST['image'] ?? '') ?? '',
            'status'      => ($_POST['status'] ?? '') === 'hidden' ? 'hidden' : 'published',
            'sort_order'  => (int)($_POST['sort_order'] ?? 100),
        ];
        $link = cleanLink($form['url']);

        if ($form['name'] === '') {
            $err = 'A scholarship name is required.';
        } elseif (mb_strlen($form['name']) > 160 || mb_strlen($form['provider']) > 160
            || mb_strlen($form['level']) > 60 || mb_strlen($form['deadline']) > 80
            || mb_strlen($form['eligibility']) > 2000) {
            $err = 'One of the fields is too long.';
        } elseif ($link === null) {
            $err = 'The link must be a full http(s) address, for example https://www.helb.co.ke.';
        } else {
            $pdo->prepare(
                'INSERT INTO scholarships (name, provider, level, eligibility, deadline, url, image, status, sort_order)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute([
                $form['name'], $form['provider'], $form['level'], $form['eligibility'],
                $form['deadline'], $link, $form['image'], $form['status'], $form['sort_order'],
            ]);
            auditLog($pdo, 'add_scholarship', 'scholarship', (int)$pdo->lastInsertId(), $form['name']);
            $msg = 'Scholarship added.';
            $form = [
                'name' => '', 'provider' => '', 'level' => '', 'eligibility' => '',
                'deadline' => '', 'url' => '', 'image' => '', 'status' => 'published', 'sort_order' => 100,
            ];
        }
    } elseif ($do === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare(
            "UPDATE scholarships SET status = IF(status = 'published', 'hidden', 'published')
             WHERE scholarship_id = ?"
        )->execute([$id]);
        auditLog($pdo, 'toggle_scholarship', 'scholarship', $id, null);
        $msg = 'Visibility updated.';
    } elseif ($do === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM scholarships WHERE scholarship_id = ?')->execute([$id]);
        auditLog($pdo, 'delete_scholarship', 'scholarship', $id, null);
        $msg = 'Scholarship deleted.';
    }
}

$rows = $pdo->query('SELECT * FROM scholarships ORDER BY sort_order, scholarship_id')->fetchAll();
$published = 0;
foreach ($rows as $r) {
    if ($r['status'] === 'published') {
        $published++;
    }
}
$levels = $pdo->query(
    "SELECT DISTINCT level FROM scholarships WHERE level <> '' ORDER BY level"
)->fetchAll(PDO::FETCH_COLUMN);

include '_header.php';
?>

<h2>Scholarships</h2>
<p class="hint">
    These appear on the public <a class="lnk" href="../scholarships.php" target="_blank" rel="noopener">Scholarships page</a>.
    Update the deadline every year, and hide anything that is no longer open. Smaller order numbers appear first.
</p>

<?php if ($msg): ?><p class="ok"><?= e($msg) ?></p><?php endif; ?>
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>

<div class="two">
    <form class="card" method="post">
        <h3>Add a scholarship</h3>
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <input type="hidden" name="do" value="create">

        <label>Name<input name="name" value="<?= e($form['name']) ?>" required maxlength="160"
                          placeholder="Equity Wings to Fly"></label>
        <label>Provider<input name="provider" value="<?= e($form['provider']) ?>" maxlength="160"
                              placeholder="Equity Group Foundation"></label>

        <div class="row">
            <label>Level
                <input name="level" value="<?= e($form['level']) ?>" maxlength="60" list="levels"
                       placeholder="Secondary school">
                <datalist id="levels">
                    <?php foreach ($levels as $l): ?><option value="<?= e($l) ?>"><?php endforeach; ?>
                    <option value="Secondary school">
                    <option value="University / College">
                    <option value="Postgraduate">
                    <option value="Secondary / University">
                </datalist>
            </label>
            <label>Deadline<input name="deadline" value="<?= e($form['deadline']) ?>" maxlength="80"
                                 placeholder="Annual (check website)"></label>
        </div>

        <label>Who qualifies<textarea name="eligibility" rows="3" maxlength="2000"
                                      placeholder="Needy students with strong academic performance."><?= e($form['eligibility']) ?></textarea></label>
        <label>Official link<input type="url" name="url" value="<?= e($form['url']) ?>" maxlength="255"
                                   placeholder="https://..."></label>

        <div class="row">
            <label>Status
                <select name="status">
                    <option value="published"<?= $form['status'] === 'published' ? ' selected' : '' ?>>Published</option>
                    <option value="hidden"<?= $form['status'] === 'hidden' ? ' selected' : '' ?>>Hidden</option>
                </select>
            </label>
            <label>Order<input type="number" name="sort_order" value="<?= (int)$form['sort_order'] ?>" min="0" max="9999"></label>
        </div>

        <button class="btn" type="submit">ADD SCHOLARSHIP</button>
    </form>

    <section class="card">
        <h3>How this works</h3>
        <p class="hint">
            <strong><?= count($rows) ?></strong> scholarship<?= count($rows) === 1 ? '' : 's' ?> saved,
            <strong><?= $published ?></strong> published.
        </p>
        <ul class="guide-list">
            <li>Only list real, current opportunities and link to the official provider page.</li>
            <li>Say whether it is a scholarship, bursary or loan. Loans must be repaid.</li>
            <li>If a deadline has passed, hide the entry so learners do not waste time applying.</li>
            <li>Check every link before publishing - broken links frustrate learners.</li>
        </ul>
    </section>
</div>

<div class="tablewrap">
    <table>
        <tr>
            <th>Scholarship</th>
            <th>Provider</th>
            <th>Level</th>
            <th>Deadline</th>
            <th>Order</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td><a class="lnk" href="../scholarships.php"><?= e($r['name']) ?></a></td>
            <td><?= e($r['provider'] ?: '-') ?></td>
            <td><?= e($r['level'] ?: '-') ?></td>
            <td><?= e($r['deadline'] ?: '-') ?></td>
            <td><?= (int)$r['sort_order'] ?></td>
            <td><?= $r['status'] === 'published' ? 'Published' : 'Hidden' ?></td>
            <td>
                <a class="lnk" href="scholarship_edit.php?id=<?= (int)$r['scholarship_id'] ?>">Edit</a>
                &middot;
                <form method="post" style="display:inline">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                    <input type="hidden" name="do" value="toggle">
                    <input type="hidden" name="id" value="<?= (int)$r['scholarship_id'] ?>">
                    <button class="lnk" type="submit"><?= $r['status'] === 'published' ? 'Hide' : 'Publish' ?></button>
                </form>
                &middot;
                <form method="post" style="display:inline"
                      onsubmit="return confirm('Delete this scholarship? This cannot be undone.')">
                    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                    <input type="hidden" name="do" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$r['scholarship_id'] ?>">
                    <button class="lnk" type="submit">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; if (!$rows): ?>
        <tr><td colspan="7">No scholarships saved yet. Add the first one above.</td></tr>
        <?php endif; ?>
    </table>
</div>

<p class="hint" style="margin-top:12px">
    The public page falls back to the bundled sample list only if the database cannot be reached.
</p>

</main>
</body>

</html>
