<?php
require_once __DIR__ . '/_common.php'; require_case_manager();
$errors = [];
$data = ['date_reported'=>date('Y-m-d'),'age_years'=>'','sex'=>'Not recorded','county'=>'','sub_county'=>'','case_status'=>'Suspected','brief_notes'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(); foreach ($data as $key=>$value) $data[$key] = trim((string)($_POST[$key] ?? $value));
    if ($data['age_years'] !== '' && (!ctype_digit($data['age_years']) || (int)$data['age_years'] > 120)) $errors[]='Age must be a whole number between 0 and 120.';
    if (!in_array($data['sex'], $sexOptions, true)) $errors[]='Select a valid sex option.';
    if (!in_array($data['case_status'], $caseStatuses, true)) $errors[]='Select a valid case status.';
    $date=DateTime::createFromFormat('Y-m-d',$data['date_reported']); if (!$date || $date->format('Y-m-d')!==$data['date_reported']) $errors[]='Enter a valid report date.';
    if (mb_strlen($data['county'])>100 || mb_strlen($data['sub_county'])>100) $errors[]='County and sub-county must not exceed 100 characters.';
    if (!$errors) {
        $caseCode='EBL-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $stmt=$pdo->prepare('INSERT INTO cases (case_code,date_reported,age_years,sex,county,sub_county,case_status,brief_notes,registered_by) VALUES (?,?,?,?,?,?,?,?,?)');
        $stmt->execute([$caseCode,$data['date_reported'],$data['age_years']===''?null:(int)$data['age_years'],$data['sex'],$data['county']===''?null:$data['county'],$data['sub_county']===''?null:$data['sub_county'],$data['case_status'],$data['brief_notes']===''?null:$data['brief_notes'],(int)$_SESSION['user_id']]);
        $newId=(int)$pdo->lastInsertId(); audit_case_action($pdo,'CREATE',$newId,'Created case record '.$caseCode);
        header('Location: view.php?id='.$newId.'&created=1'); exit;
    }
}
$page_title='Register a case'; $asset_prefix='../'; $nav_prefix='../'; require __DIR__ . '/../includes/header.php';
?>
<section class="page-banner">
  <div>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../dashboard.php">Dashboard</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <a href="index.php">Cases</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <span>Register</span>
    </nav>
    <h1>Register a case</h1>
    <p class="muted">Register a new surveillance case record.</p>
  </div>
  <div class="heading-actions">
    <a class="button secondary" href="index.php">Back to cases</a>
  </div>
</section>

<?php if ($errors): ?>
  <div class="notice error">
    <strong>Please correct the following:</strong>
    <ul><?php foreach($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>

<section class="panel form-panel">
  <div class="panel-header">
    <div>
      <h2>Case details</h2>
      <p class="muted small">Fields marked with * are required. A unique case code is generated automatically.</p>
    </div>
  </div>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
    <div class="form-grid">
      <div><label for="date_reported">Date reported *</label><input id="date_reported" name="date_reported" type="date" required value="<?= h($data['date_reported']) ?>"></div>
      <div><label for="case_status">Case status *</label><select id="case_status" name="case_status" required><?php foreach($caseStatuses as $option): ?><option value="<?= h($option) ?>" <?= $data['case_status']===$option?'selected':'' ?>><?= h($option) ?></option><?php endforeach; ?></select></div>
      <div><label for="age_years">Age (years)</label><input id="age_years" name="age_years" type="number" min="0" max="120" placeholder="0 – 120" value="<?= h($data['age_years']) ?>"></div>
      <div><label for="sex">Sex</label><select id="sex" name="sex"><?php foreach($sexOptions as $option): ?><option value="<?= h($option) ?>" <?= $data['sex']===$option?'selected':'' ?>><?= h($option) ?></option><?php endforeach; ?></select></div>
      <div><label for="county">County</label><input id="county" name="county" maxlength="100" placeholder="e.g. Kajiado" value="<?= h($data['county']) ?>"></div>
      <div><label for="sub_county">Sub-county</label><input id="sub_county" name="sub_county" maxlength="100" placeholder="e.g. Kajiado North" value="<?= h($data['sub_county']) ?>"></div>
      <div class="full"><label for="brief_notes">Brief administrative notes</label><textarea id="brief_notes" name="brief_notes" rows="4" placeholder="Administrative surveillance summary (no real patient names)"><?= h($data['brief_notes']) ?></textarea></div>
    </div>
    <div class="form-actions">
      <button type="submit">Save case</button>
      <a class="button secondary" href="index.php">Cancel</a>
    </div>
  </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
