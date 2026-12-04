<?php require '../auth.php'; requireAdminArea();
$sc = scopeSql();
$pathway = trim((string)($_GET['pathway'] ?? ''));
$county = trim((string)($_GET['county'] ?? ''));

$sql = "SELECT l.learner_code, l.full_name, l.preferred_name, l.gender, l.age, l.grade, l.county, l.subcounty, l.status,
               p.career_name, p.pathway, p.profile_slug, p.wants_guidance, p.created_at
        FROM career_profiles p JOIN learners l ON l.learner_id=p.learner_id WHERE 1=1 $sc";
$params = [];
if ($pathway !== '') { $sql .= ' AND p.pathway = ?'; $params[] = $pathway; }
if ($county !== '') { $sql .= ' AND l.county = ?'; $params[] = $county; }
$sql .= ' ORDER BY p.created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="career-profiles-export.csv"');
$out = fopen('php://output', 'w');
fputcsv($out, array_keys($rows[0] ?? ['learner_code' => '']));
foreach ($rows as $row) {
    fputcsv($out, $row);
}
fclose($out);
exit;
