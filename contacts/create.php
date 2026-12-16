<?php
require_once __DIR__.'/_common.php'; require_contact_manager();
$errors=[];$cases=$pdo->query("SELECT case_id,case_code FROM cases ORDER BY created_at DESC")->fetchAll();
$d=['display_name'=>'','age_years'=>'','sex'=>'Not recorded','phone_number'=>'','location_description'=>'','identification_date'=>date('Y-m-d'),'follow_up_status'=>'Identified','case_id'=>'','exposure_date'=>'','exposure_description'=>'','exposure_location'=>''];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();foreach($d as $k=>$v)$d[$k]=trim((string)($_POST[$k]??$v));
 if($d['display_name']===''||mb_strlen($d['display_name'])>120)$errors[]='Display name is required (maximum 120 characters).';
 if($d['age_years']!==''&&(!ctype_digit($d['age_years'])||(int)$d['age_years']>120))$errors[]='Age must be between 0 and 120.';
 if(!in_array($d['sex'],$sexOptions,true))$errors[]='Select a valid sex option.';
 if(!valid_date($d['identification_date']))$errors[]='Enter a valid identification date.';
 $contactStatuses=['Identified','Under follow-up','Completed','Referred','Lost to follow-up'];if(!in_array($d['follow_up_status'],$contactStatuses,true))$errors[]='Select a valid follow-up status.';
 if(mb_strlen($d['phone_number'])>30||mb_strlen($d['location_description'])>180)$errors[]='Phone or location is too long.';
 if($d['case_id']!=='') { if(!ctype_digit($d['case_id']))$errors[]='Select a valid case.'; else { $cs=$pdo->prepare('SELECT case_id FROM cases WHERE case_id=?');$cs->execute([(int)$d['case_id']]);if(!$cs->fetchColumn())$errors[]='Selected case was not found.'; } if($d['exposure_description']===''||mb_strlen($d['exposure_description'])>255)$errors[]='Describe the exposure (maximum 255 characters) when linking a case.'; if($d['exposure_date']!==''&&!valid_date($d['exposure_date']))$errors[]='Enter a valid exposure date.';if(mb_strlen($d['exposure_location'])>180)$errors[]='Exposure location must not exceed 180 characters.'; }
 if(!$errors){$pdo->beginTransaction();try{$code='CON-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(3)));$ins=$pdo->prepare('INSERT INTO contacts (contact_code,display_name,age_years,sex,phone_number,location_description,identification_date,follow_up_status,registered_by) VALUES (?,?,?,?,?,?,?,?,?)');$ins->execute([$code,$d['display_name'],$d['age_years']===''?null:(int)$d['age_years'],$d['sex'],$d['phone_number']===''?null:$d['phone_number'],$d['location_description']===''?null:$d['location_description'],$d['identification_date'],$d['follow_up_status'],(int)$_SESSION['user_id']]);$id=(int)$pdo->lastInsertId();if($d['case_id']!==''){$ex=$pdo->prepare('INSERT INTO exposures (case_id,contact_id,exposure_date,exposure_description,location_description,recorded_by) VALUES (?,?,?,?,?,?)');$ex->execute([(int)$d['case_id'],$id,$d['exposure_date']===''?null:$d['exposure_date'],$d['exposure_description'],$d['exposure_location']===''?null:$d['exposure_location'],(int)$_SESSION['user_id']]);}audit_record($pdo,'CREATE','contacts',$id,'Created contact '.$code);$pdo->commit();header('Location: view.php?id='.$id.'&created=1');exit;}catch(Throwable $e){$pdo->rollBack();$errors[]='The contact could not be saved. Check that the database is available and the selected user/case exists.';}}
}
$page_title='Register contact';$asset_prefix='../';$nav_prefix='../';require __DIR__.'/../includes/header.php';
?>
<section class="page-banner">
  <div>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../dashboard.php">Dashboard</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <a href="index.php">Contacts</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <span>Register</span>
    </nav>
    <h1>Register a contact</h1>
    <p class="muted">Enter contact-tracing information and optional exposure details.</p>
  </div>
  <div class="heading-actions">
    <a class="button secondary" href="index.php">Back to contacts</a>
  </div>
</section>

<?php if($errors):?>
  <div class="notice error">
    <strong>Please correct the following:</strong>
    <ul><?php foreach($errors as $e):?><li><?=h($e)?></li><?php endforeach;?></ul>
  </div>
<?php endif;?>

<section class="panel form-panel">
  <div class="panel-header">
    <div>
      <h2>Contact details</h2>
      <p class="muted small">Fields marked with * are required. A unique contact code is generated automatically.</p>
    </div>
  </div>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>">
    <div class="form-grid">
      <div><label for="display_name">Display name *</label><input id="display_name" name="display_name" maxlength="120" required placeholder="Contact display name" value="<?=h($d['display_name'])?>"></div>
      <div><label for="identification_date">Identification date *</label><input id="identification_date" type="date" name="identification_date" required value="<?=h($d['identification_date'])?>"></div>
      <div><label for="age_years">Age (years)</label><input id="age_years" type="number" name="age_years" min="0" max="120" placeholder="0 – 120" value="<?=h($d['age_years'])?>"></div>
      <div><label for="sex">Sex</label><select id="sex" name="sex"><?php foreach($sexOptions as $x):?><option <?=$d['sex']===$x?'selected':''?> value="<?=h($x)?>"><?=h($x)?></option><?php endforeach;?></select></div>
      <div><label for="phone_number">Phone number</label><input id="phone_number" name="phone_number" maxlength="30" placeholder="Phone number" value="<?=h($d['phone_number'])?>"></div>
      <div><label for="location_description">Location description</label><input id="location_description" name="location_description" maxlength="180" placeholder="Area or neighbourhood" value="<?=h($d['location_description'])?>"></div>
      <div><label for="follow_up_status">Follow-up status</label><select id="follow_up_status" name="follow_up_status"><?php foreach(['Identified','Under follow-up','Completed','Referred','Lost to follow-up'] as $x):?><option <?=$d['follow_up_status']===$x?'selected':''?> value="<?=h($x)?>"><?=h($x)?></option><?php endforeach;?></select></div>

      <div class="full form-section-divider">
        <h3>Initial case / exposure link (optional)</h3>
        <p class="muted small">A contact can be linked to more than one case through separate exposure records. Leave this section blank if no exposure is being recorded now.</p>
      </div>

      <div><label for="case_id">Related case</label><select id="case_id" name="case_id"><option value="">No case selected</option><?php foreach($cases as $c):?><option value="<?=$c['case_id']?>" <?=$d['case_id']===(string)$c['case_id']?'selected':''?>><?=h($c['case_code'])?></option><?php endforeach;?></select></div>
      <div><label for="exposure_date">Exposure date</label><input id="exposure_date" type="date" name="exposure_date" value="<?=h($d['exposure_date'])?>"></div>
      <div class="full"><label for="exposure_description">Exposure description (required if a case is selected)</label><textarea id="exposure_description" name="exposure_description" maxlength="255" rows="3" placeholder="Brief description of how the contact was exposed"><?=h($d['exposure_description'])?></textarea></div>
      <div class="full"><label for="exposure_location">Exposure location</label><input id="exposure_location" name="exposure_location" maxlength="180" placeholder="Location where exposure occurred" value="<?=h($d['exposure_location'])?>"></div>
    </div>
    <div class="form-actions">
      <button type="submit">Save contact</button>
      <a class="button secondary" href="index.php">Cancel</a>
    </div>
  </form>
</section>
<?php require __DIR__.'/../includes/footer.php'; ?>