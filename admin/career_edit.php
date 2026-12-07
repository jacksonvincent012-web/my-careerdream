<?php
require '../auth.php';
requireAdminArea();
require_once '../career_catalog.php';
require_once '../content_store.php';

$name = trim((string)($_GET['name'] ?? ''));
$item = null;
foreach (careerCatalog($pdo) as $candidate) {
    if (careerKey($candidate['name']) === careerKey($name)) {
        $item = $candidate;
        break;
    }
}
if (!$item) {
    http_response_code(404);
    die('Career not found. <a href="careers.php">Back to careers</a>');
}

$msg = '';
$err = '';
$base = careerBaseContent($pdo, $item);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfCheck($_POST['csrf'] ?? '')) {
    $do = $_POST['do'] ?? 'save';

    if ($do === 'reset') {
        $pdo->prepare('DELETE FROM career_overrides WHERE career_name = ?')->execute([$item['name']]);
        auditLog($pdo, 'reset_career_override', 'career', null, $item['name']);
        $base = careerBaseContent($pdo, $item);
        $msg = 'Admin edits removed. The generated guide is showing again.';
    } else {
        $values = [];
        foreach (careerOverrideFields() as $field) {
            $values[$field] = trim((string)($_POST[$field] ?? ''));
        }
        $image = cleanImageRef($_POST['image'] ?? '');

        $limits = [
            'pathway' => 60,
            'summary' => 255,
            'required_subjects' => 255,
            'salary_range' => 120,
            'demand' => 120,
            'description' => 8000,
            'duties' => 8000,
            'skills' => 8000,
            'training' => 8000,
            'institutions' => 8000,
        ];
        $tooLong = null;
        foreach ($limits as $field => $max) {
            if (mb_strlen($values[$field]) > $max) {
                $tooLong = $field;
                break;
            }
        }

        if ($values['summary'] === '') {
            $err = 'A short summary is required - it is used in search results and the career list.';
        } elseif ($tooLong !== null) {
            $err = 'The ' . str_replace('_', ' ', $tooLong) . ' field is too long.';
        } elseif ($image === null) {
            $err = 'The image must be an images/... path or a full http(s) link.';
        } elseif ($image !== '' && !preg_match('#^(https?://|images/)#i', $image)) {
            $err = 'The image must be under images/ or a full http(s) link.';
        } else {
            $fields = array_merge(array_keys($values), ['image', 'updated_by']);
            $placeholders = implode(', ', array_fill(0, count($fields), '?'));
            $updates = implode(', ', array_map(fn($f) => "$f = VALUES($f)", $fields));

            $sql = 'INSERT INTO career_overrides (career_name, ' . implode(', ', $fields) . ')
                    VALUES (?, ' . $placeholders . ')
                    ON DUPLICATE KEY UPDATE ' . $updates;
            $params = array_merge([$item['name']], array_values($values), [$image, $_SESSION['user']['name'] ?? 'Admin']);
            $pdo->prepare($sql)->execute($params);

            auditLog($pdo, 'edit_career_override', 'career', null, $item['name']);
            $msg = 'Career guide updated.';
            $base = careerBaseContent($pdo, $item);
        }
    }
}

$override = careerOverride($pdo, $item['name']);
$preview = $base['image'] ?: careerImage($item['slug'] ?: $item['name']);

include '_header.php';
?>

<h2>Edit career: <?= e($item['name']) ?></h2>
<p class="hint">
    <a class="lnk" href="careers.php">&larr; Back to careers</a>
    &middot; <a class="lnk" href="../career.php?name=<?= urlencode($item['name']) ?>" target="_blank" rel="noopener">View public guide</a>
    &middot; Source: <?= e($item['source']) ?>
</p>

<?php if ($msg): ?><p class="ok"><?= e($msg) ?></p><?php endif; ?>
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>

<p class="hint">
    Every box starts with the current published text. Change what you need and save.
    Clearing a box removes that section from the public page. One item per line in the list boxes.
</p>

<form method="post" class="card">
    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
    <input type="hidden" name="do" value="save">

    <div class="row">
        <label>Career name<input value="<?= e($item['name']) ?>" readonly></label>
        <label>Pathway<input name="pathway" value="<?= e($base['pathway']) ?>" maxlength="60"></label>
    </div>

    <label>Summary (shown in the career list and search results)
        <input name="summary" value="<?= e($base['summary']) ?>" required maxlength="255">
    </label>

    <label>Overview
        <textarea name="description" rows="5" maxlength="8000"><?= e($base['description']) ?></textarea>
    </label>

    <label>Required subjects (separate with commas)
        <input name="required_subjects" value="<?= e($base['required_subjects']) ?>" maxlength="255">
    </label>

    <div class="row">
        <label>What you will do (one per line)
            <textarea name="duties" rows="5" maxlength="8000"><?= e($base['duties']) ?></textarea>
        </label>
        <label>Skills that matter (one per line)
            <textarea name="skills" rows="5" maxlength="8000"><?= e($base['skills']) ?></textarea>
        </label>
    </div>

    <div class="row">
        <label>Training pathway (one per line)
            <textarea name="training" rows="5" maxlength="8000"><?= e($base['training']) ?></textarea>
        </label>
        <label>Where to study in Kenya (one per line)
            <textarea name="institutions" rows="5" maxlength="8000"><?= e($base['institutions']) ?></textarea>
        </label>
    </div>

    <div class="row">
        <label>Salary range<input name="salary_range" value="<?= e($base['salary_range']) ?>" maxlength="120"></label>
        <label>Demand in Kenya<input name="demand" value="<?= e($base['demand']) ?>" maxlength="120"></label>
    </div>

    <label>Career photo path or link
        <input name="image" value="<?= e($base['image'] ?? '') ?>" maxlength="255"
               placeholder="images/careers/doctor.jpg or https://...">
    </label>
    <p class="hint">
        Current photo:
        <img src="<?= e($preview) ?>" alt="<?= e($item['name']) ?>" style="max-width:180px;border-radius:10px;vertical-align:middle;margin-left:8px">
    </p>

    <button class="btn" type="submit">SAVE CAREER GUIDE</button>
</form>

<?php if ($override): ?>
<form method="post" style="margin-top:12px"
      onsubmit="return confirm('Remove all admin edits and restore the generated guide?')">
    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
    <input type="hidden" name="do" value="reset">
    <button class="lnk" type="submit">Reset to generated content</button>
    <span class="hint">&middot; last edited <?= e($override['updated_at']) ?><?= $override['updated_by'] ? ' by ' . e($override['updated_by']) : '' ?></span>
</form>
<?php endif; ?>

</main>
</body>

</html>
