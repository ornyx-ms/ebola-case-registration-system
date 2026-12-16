<?php
require_once __DIR__ . '/_common.php'; require_case_manager();
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT); if(!$id){http_response_code(400);exit('Invalid case ID.');}
$stmt=$pdo->prepare('SELECT * FROM cases WHERE case_id=?'); $stmt->execute([$id]); $data=$stmt->fetch(); if(!$data){http_response_code(404);exit('Case record not found.');}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); foreach(['date_reported','age_years','sex','county','sub_county','case_status','brief_notes'] as $key) $data[$key]=trim((string)($_POST[$key]??''));
 if($data['age_years']!==''&&(!ctype_digit($data['age_years'])||(int)$data['age_years']>120))$errors[]='Age must be a whole number between 0 and 120.';
 if(!in_array($data['sex'],$sexOptions,true))$errors[]='Select a valid sex option.';
 if(!in_array($data['case_status'],$caseStatuses,true))$errors[]='Select a valid case status.';
 $date=DateTime::createFromFormat('Y-m-d',$data['date_reported']);if(!$date||$date->format('Y-m-d')!==$data['date_reported'])$errors[]='Enter a valid report date.';
 if(mb_strlen($data['county'])>100||mb_strlen($data['sub_county'])>100)$errors[]='County and sub-county must not exceed 100 characters.';
 if(!$errors){$up=$pdo->prepare('UPDATE cases SET date_reported=?,age_years=?,sex=?,county=?,sub_county=?,case_status=?,brief_notes=? WHERE case_id=?');$up->execute([$data['date_reported'],$data['age_years']===''?null:(int)$data['age_years'],$data['sex'],$data['county']===''?null:$data['county'],$data['sub_county']===''?null:$data['sub_county'],$data['case_status'],$data['brief_notes']===''?null:$data['brief_notes'],$id]);audit_case_action($pdo,'UPDATE',(int)$id,'Updated case record '.$data['case_code']);header('Location: view.php?id='.(int)$id.'&updated=1');exit;}
}
$page_title='Edit case';$asset_prefix='../';$nav_prefix='../';require __DIR__.'/../includes/header.php';
?>
<section class="page-banner">
  <div>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../dashboard.php">Dashboard</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <a href="index.php">Cases</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <a href="view.php?id=<?= (int)$id ?>"><?= h($data['case_code']) ?></a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <span>Edit</span>
    </nav>
    <h1>Edit case: <?= h($data['case_code']) ?></h1>
    <p class="muted">Update surveillance case fields while preserving audit history.</p>
  </div>
  <div class="heading-actions">
    <a class="button secondary" href="view.php?id=<?= (int)$id ?>">Back to record</a>
  </div>
</section>

<?php if($errors): ?>
  <div class="notice error">
    <strong>Please correct the following:</strong>
    <ul><?php foreach($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul>
  </div>
<?php endif; ?>

<section class="panel form-panel">
  <div class="panel-header">
    <div>
      <h2>Update case details</h2>
      <p class="muted small">Fields marked with * are required.</p>
    </div>
    <span class="pill <?= h(status_pill_class($data['case_status'])) ?>"><span class="pill-dot" aria-hidden="true"></span><?= h($data['case_status']) ?></span>
  </div>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
    <div class="form-grid">
      <div><label for="date_reported">Date reported *</label><input id="date_reported" name="date_reported" type="date" required value="<?= h($data['date_reported']) ?>"></div>
      <div><label for="case_status">Case status *</label><select id="case_status" name="case_status"><?php foreach($caseStatuses as $option): ?><option value="<?= h($option) ?>" <?= $data['case_status']===$option?'selected':'' ?>><?= h($option) ?></option><?php endforeach; ?></select></div>
      <div><label for="age_years">Age (years)</label><input id="age_years" name="age_years" type="number" min="0" max="120" value="<?= h($data['age_years']) ?>"></div>
      <div><label for="sex">Sex</label><select id="sex" name="sex"><?php foreach($sexOptions as $option): ?><option value="<?= h($option) ?>" <?= $data['sex']===$option?'selected':'' ?>><?= h($option) ?></option><?php endforeach; ?></select></div>
      <div><label for="county">County</label><input id="county" name="county" maxlength="100" value="<?= h($data['county']) ?>"></div>
      <div><label for="sub_county">Sub-county</label><input id="sub_county" name="sub_county" maxlength="100" value="<?= h($data['sub_county']) ?>"></div>
      <div class="full"><label for="brief_notes">Brief administrative notes</label><textarea id="brief_notes" name="brief_notes" rows="4"><?= h($data['brief_notes']) ?></textarea></div>
    </div>
    <div class="form-actions">
      <button type="submit">Save changes</button>
      <a class="button secondary" href="view.php?id=<?= (int)$id ?>">Cancel</a>
    </div>
  </form>
</section>
<?php require __DIR__.'/../includes/footer.php'; ?>
