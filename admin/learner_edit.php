<?php
require '../auth.php';
requireAdminArea();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: learners.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT l.*, p.career_name, p.career_reason, p.pathway, p.future_vision, p.inspiration,
            p.wants_guidance, p.public_consent, p.profile_slug
     FROM learners l LEFT JOIN career_profiles p ON p.learner_id = l.learner_id
     WHERE l.learner_id = ? LIMIT 1'
);
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) {
    http_response_code(404);
    die('Learner not found. <a href="learners.php">Back to learners</a>');
}

// Sensitive learner answers are stored encrypted; read them back through the decryptor.
$row['career_reason'] = piiDecrypt((string) ($row['career_reason'] ?? ''));
$row['future_vision'] = piiDecrypt((string) ($row['future_vision'] ?? ''));
$row['inspiration'] = piiDecrypt((string) ($row['inspiration'] ?? ''));

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfCheck($_POST['csrf'] ?? '')) {
    $fullName = trim((string)($_POST['full_name'] ?? ''));
    $preferred = trim((string)($_POST['preferred_name'] ?? ''));
    $gender = in_array($_POST['gender'] ?? '', ['Male', 'Female', 'Other'], true) ? $_POST['gender'] : $row['gender'];
    $age = (int)($_POST['age'] ?? 0);
    $grade = trim((string)($_POST['grade'] ?? ''));
    $county = trim((string)($_POST['county'] ?? ''));
    $subcounty = trim((string)($_POST['subcounty'] ?? ''));
    $status = in_array($_POST['status'] ?? '', ['approved', 'hidden'], true) ? $_POST['status'] : $row['status'];
    $career = trim((string)($_POST['career_name'] ?? ''));
    $pathway = in_array($_POST['pathway'] ?? '', ['STEM', 'SOCIAL SCIENCES', 'ARTS & SPORTS', 'UNDECIDED'], true)
        ? $_POST['pathway'] : $row['pathway'];
    $reason = trim((string)($_POST['career_reason'] ?? ''));
    $guidance = !empty($_POST['wants_guidance']) ? 1 : 0;

    if ($fullName === '' || $career === '' || $grade === '') {
        $err = 'Name, grade and career are required.';
    } elseif ($age < 3 || $age > 100) {
        $err = 'Please enter a valid age.';
    } else {
        $pdo->beginTransaction();
        $pdo->prepare(
            'UPDATE learners SET full_name = ?, preferred_name = ?, gender = ?, age = ?, grade = ?,
                    county = ?, subcounty = ?, status = ? WHERE learner_id = ?'
        )->execute([$fullName, $preferred, $gender, $age, $grade, $county, $subcounty, $status, $id]);

        $pdo->prepare(
            'UPDATE career_profiles SET career_name = ?, pathway = ?, career_reason = ?, wants_guidance = ?
             WHERE learner_id = ?'
        )->execute([$career, $pathway, piiEncrypt($reason), $guidance, $id]);

        $pdo->commit();
        auditLog($pdo, 'edit_learner', 'learner', $id, $career);
        $msg = 'Learner updated.';

        $stmt->execute([$id]);
        $row = $stmt->fetch();
    }
}

include '_header.php';
?>

<h2>Edit learner</h2>
<p class="hint">
    <a class="lnk" href="learners.php">&larr; Back to learners</a>
    <?php if (!empty($row['profile_slug'])): ?>
        &middot; <a class="lnk" href="../profile.php?s=<?= urlencode($row['profile_slug']) ?>" target="_blank">View profile</a>
        &middot; <a class="lnk" href="../card.php?s=<?= urlencode($row['profile_slug']) ?>" target="_blank">View career card</a>
    <?php endif; ?>
</p>

<?php if ($msg): ?><p class="ok"><?= e($msg) ?></p><?php endif; ?>
<?php if ($err): ?><p class="err"><?= e($err) ?></p><?php endif; ?>

<form method="post" class="card">
    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">

    <h3>Learner details</h3>
    <label>Full name<input name="full_name" value="<?= e($row['full_name']) ?>" required maxlength="150"></label>
    <label>Preferred name<input name="preferred_name" value="<?= e($row['preferred_name']) ?>" maxlength="80"></label>
    <div class="row">
        <label>Gender
            <select name="gender">
                <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                    <option<?= $row['gender'] === $g ? ' selected' : '' ?>><?= e($g) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Age<input type="number" name="age" min="3" max="100" value="<?= (int)$row['age'] ?>" required></label>
    </div>
    <div class="row">
        <label>Grade<input name="grade" value="<?= e($row['grade']) ?>" required maxlength="40"></label>
        <label>Status
            <select name="status">
                <option value="approved"<?= $row['status'] === 'approved' ? ' selected' : '' ?>>Approved</option>
                <option value="hidden"<?= $row['status'] === 'hidden' ? ' selected' : '' ?>>Hidden</option>
            </select>
        </label>
    </div>
    <div class="row">
        <label>County<input name="county" value="<?= e($row['county']) ?>" maxlength="60"></label>
        <label>Sub-county<input name="subcounty" value="<?= e($row['subcounty']) ?>" maxlength="60"></label>
    </div>

    <h3>Career profile</h3>
    <label>Career<input name="career_name" value="<?= e($row['career_name'] ?? '') ?>" required maxlength="120"></label>
    <label>Pathway
        <select name="pathway">
            <?php foreach (['STEM', 'SOCIAL SCIENCES', 'ARTS & SPORTS', 'UNDECIDED'] as $p): ?>
                <option<?= ($row['pathway'] ?? '') === $p ? ' selected' : '' ?>><?= e($p) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Reason<textarea name="career_reason" rows="4" maxlength="800"><?= e($row['career_reason'] ?? '') ?></textarea></label>
    <label class="check"><input type="checkbox" name="wants_guidance" value="1"
            <?= !empty($row['wants_guidance']) ? 'checked' : '' ?>> Learner has asked for guidance</label>

    <p class="hint">Learner code: <strong><?= e($row['learner_code']) ?></strong> (cannot be changed).</p>

    <button class="btn" type="submit">SAVE CHANGES</button>
</form>

</main>
</body>

</html>
