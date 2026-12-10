<?php require 'db.php'; require 'helper.php';
$comboSets = [
    require __DIR__ . '/stem_combinations_data.php',
    require __DIR__ . '/social_sciences_combinations_data.php',
    require __DIR__ . '/subject_combinations_data.php',
];
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrfCheck($_POST['csrf'] ?? '')) die('Invalid request. <a href="create.php">Go back</a>');
if (!empty($_POST['website'])) die('OK'); // bot caught
if (!throttle('profile_submit', 5, 900)) die('Too many submissions from this session. Please wait a few minutes and try again. <a href="create.php">Go back</a>');
if (trim($_POST['county'] ?? '') === '') die('County is required. <a href="create.php">Go back</a>');
if (empty($_POST['guardian_consent'])) die('Guardian or school consent is required. <a href="create.php">Go back</a>');
if (empty($_POST['privacy_accept'])) die('Please accept the Privacy Policy and Terms of Use. <a href="create.php">Go back</a>');

// One career profile per learner: a student who already created one cannot create another.
$learnerEmail = strtolower(trim((string) ($_POST['email'] ?? '')));
if ($learnerEmail !== '' && !filter_var($learnerEmail, FILTER_VALIDATE_EMAIL)) {
    die('Please enter a valid email address, or leave the email field blank. <a href="create.php">Go back</a>');
}
$emailCheck = $learnerEmail;
$existingProfile = null;
if ($emailCheck !== '') {
    $stmt = $pdo->prepare(
        "SELECT p.profile_slug AS profile_slug
         FROM career_profiles p
         JOIN learners l ON l.learner_id = p.learner_id
         WHERE LOWER(TRIM(l.email)) = LOWER(TRIM(?))
         ORDER BY p.profile_id DESC
         LIMIT 1"
    );
    $stmt->execute([$emailCheck]);
    $existingProfile = $stmt->fetch();
}
if (!$existingProfile) {
    $nameCountyStmt = $pdo->prepare(
        "SELECT p.profile_slug AS profile_slug
         FROM career_profiles p
         JOIN learners l ON l.learner_id = p.learner_id
         WHERE LOWER(TRIM(l.full_name)) = LOWER(TRIM(?))
           AND LOWER(TRIM(COALESCE(l.county, ''))) = LOWER(TRIM(?))
         ORDER BY p.profile_id DESC
         LIMIT 1"
    );
    $nameCountyStmt->execute([trim((string) ($_POST['full_name'] ?? '')), trim((string) ($_POST['county'] ?? ''))]);
    $existingProfile = $nameCountyStmt->fetch();
}
if ($existingProfile) {
    die('You already have a career profile. Open it from the share link we sent you, or contact support if you think you are a new learner. <a href="create.php">Go back</a>');
}

try {
  $photo = savePhoto($_FILES['photo']);
  $career = ($_POST['career'] === '__other') ? trim($_POST['career_other']) : $_POST['career'];
  if ($career === '') throw new Exception('Please enter a career.');
  if (mb_strlen($career) > 100) throw new Exception('Career name is too long.');
  if (mb_strlen((string) ($_POST['reason'] ?? '')) > 2000) throw new Exception('The reason is too long.');
  if (mb_strlen((string) ($_POST['future'] ?? '')) > 2000) throw new Exception('The future plan is too long.');
  if (mb_strlen((string) ($_POST['inspiration'] ?? '')) > 100) throw new Exception('The inspiration is too long.');
  $pathways = ['STEM','SOCIAL SCIENCES','ARTS & SPORTS','UNDECIDED'];
  $pathway = in_array($_POST['pathway'], $pathways) ? $_POST['pathway'] : 'UNDECIDED';
  $school_id = ctype_digit($_POST['school_id'] ?? '') ? (int) $_POST['school_id'] : null;

  $pdo->beginTransaction();
  $pdo->prepare('INSERT INTO learners (full_name,preferred_name,gender,age,grade,school_id,school_other,county,subcounty,photo_file,email)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?)')
      ->execute([trim($_POST['full_name']), trim($_POST['preferred_name']), $_POST['gender'], (int)$_POST['age'],
                 trim($_POST['grade']), $school_id, trim($_POST['school_other'] ?? ''), trim($_POST['county']), trim($_POST['subcounty']), $photo, $learnerEmail !== '' ? $learnerEmail : null]);
  $lid = $pdo->lastInsertId();
  $comboCode = strtoupper(trim((string)($_POST['combination_code'] ?? '')));
  auditLog($pdo, 'create_profile', 'learner', $lid, $career . ' | ' . $comboCode);
  $pdo->prepare('UPDATE learners SET learner_code=? WHERE learner_id=?')->execute([sprintf('MCD26-%05d', $lid), $lid]);

  $slug = makeSlug($_POST['full_name'], $pdo);
  $pdo->prepare('INSERT INTO career_profiles (learner_id,career_name,career_reason,pathway,future_vision,inspiration,profile_slug,public_consent,guardian_consent,wants_guidance)
                 VALUES (?,?,?,?,?,?,?,?,?,?)')
      ->execute([$lid, $career, piiEncrypt(trim($_POST['reason'] ?? '')), $pathway, piiEncrypt(trim($_POST['future'] ?? '')), piiEncrypt(trim($_POST['inspiration'] ?? '')), $slug,
                 !empty($_POST['public_consent'])?1:0, 1, !empty($_POST['wants_guidance'])?1:0]);

  if (preg_match('/^(ST|SS|AS)\d{4}$/', $comboCode)) {
    foreach ($comboSets as $set) {
      foreach ($set['combinations'] as $row) {
        if ($row['code'] === $comboCode) {
          $pdo->prepare('INSERT INTO learner_combinations (learner_id,combo_code,pathway,track,subjects) VALUES (?,?,?,?,?)')
              ->execute([$lid, $row['code'], $set['pathway'], $row['track'], $row['subjects']]);
          break 2;
        }
      }
    }
  }

  foreach (($_POST['subjects'] ?? []) as $s) $pdo->prepare('INSERT INTO learner_subjects (learner_id,subject) VALUES (?,?)')->execute([$lid, $s]);
  foreach (($_POST['skills'] ?? []) as $s)   $pdo->prepare('INSERT INTO learner_skills (learner_id,skill) VALUES (?,?)')->execute([$lid, $s]);
  $pdo->commit();
  header('Location: share.php?s=' . urlencode($slug)); exit;
} catch (Throwable $ex) {
  if ($pdo->inTransaction()) $pdo->rollBack();
  error_log('My Career Dream: profile submit failed - ' . $ex->getMessage());
  die('Your profile could not be saved right now. Please try again in a moment. <a href="create.php">Go back</a>');
}
