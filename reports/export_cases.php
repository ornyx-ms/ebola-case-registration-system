<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/database.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="ebola_surveillance_cases.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['Case code', 'Date reported', 'Age (years)', 'Sex', 'County', 'Sub-county', 'Case status']);
$stmt = $pdo->query("
    SELECT case_code, date_reported, age_years, sex, county, sub_county, case_status
    FROM cases
    ORDER BY date_reported DESC, case_id DESC
");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($out, $row);
}
fclose($out);
exit;
