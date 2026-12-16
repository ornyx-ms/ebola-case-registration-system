<?php
require_once __DIR__.'/_common.php';require_contact_manager();$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);if(!$id){http_response_code(400);exit('Invalid contact ID.');}$s=$pdo->prepare('SELECT * FROM contacts WHERE contact_id=?');$s->execute([$id]);$d=$s->fetch();if(!$d){http_response_code(404);exit('Contact not found.');}$errors=[];$statuses=['Identified','Under follow-up','Completed','Referred','Lost to follow-up'];
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();foreach(['display_name','age_years','sex','phone_number','location_description','identification_date','follow_up_status'] as $k)$d[$k]=trim((string)($_POST[$k]??''));if($d['display_name']===''||mb_strlen($d['display_name'])>120)$errors[]='Display name is required (maximum 120 characters).';if($d['age_years']!==''&&(!ctype_digit($d['age_years'])||(int)$d['age_years']>120))$errors[]='Age must be between 0 and 120.';if(!in_array($d['sex'],$sexOptions,true))$errors[]='Invalid sex option.';if(!valid_date($d['identification_date']))$errors[]='Invalid identification date.';if(!in_array($d['follow_up_status'],$statuses,true))$errors[]='Invalid follow-up status.';if(mb_strlen($d['phone_number'])>30||mb_strlen($d['location_description'])>180)$errors[]='Phone or location is too long.';if(!$errors){$u=$pdo->prepare('UPDATE contacts SET display_name=?,age_years=?,sex=?,phone_number=?,location_description=?,identification_date=?,follow_up_status=? WHERE contact_id=?');$u->execute([$d['display_name'],$d['age_years']===''?null:(int)$d['age_years'],$d['sex'],$d['phone_number']===''?null:$d['phone_number'],$d['location_description']===''?null:$d['location_description'],$d['identification_date'],$d['follow_up_status'],$id]);audit_record($pdo,'UPDATE','contacts',$id,'Updated contact '.$d['contact_code']);header('Location: view.php?id='.$id.'&updated=1');exit;}}
$page_title='Edit contact';$asset_prefix='../';$nav_prefix='../';require __DIR__.'/../includes/header.php';?>
<section class="page-banner">
  <div>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../dashboard.php">Dashboard</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <a href="index.php">Contacts</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <a href="view.php?id=<?=$id?>"><?=h($d['contact_code'])?></a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <span>Edit</span>
    </nav>
    <h1>Edit contact: <?=h($d['contact_code'])?></h1>
    <p class="muted">Update contact profile and follow-up status.</p>
  </div>
  <div class="heading-actions">
    <a class="button secondary" href="view.php?id=<?=$id?>">Back to record</a>
  </div>
</section>

<?php if($errors):?>
  <div class="notice error">
    <strong>Please correct the following:</strong>
    <ul><?php foreach($errors as $x):?><li><?=h($x)?></li><?php endforeach;?></ul>
  </div>
<?php endif;?>

<section class="panel form-panel">
  <div class="panel-header">
    <div>
      <h2>Update contact details</h2>
      <p class="muted small">Fields marked with * are required.</p>
    </div>
    <span class="pill <?=h(status_pill_class($d['follow_up_status']))?>"><span class="pill-dot" aria-hidden="true"></span><?=h($d['follow_up_status'])?></span>
  </div>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>">
    <div class="form-grid">
      <div><label for="display_name">Display name *</label><input id="display_name" name="display_name" maxlength="120" required value="<?=h($d['display_name'])?>"></div>
      <div><label for="identification_date">Identification date *</label><input id="identification_date" type="date" name="identification_date" required value="<?=h($d['identification_date'])?>"></div>
      <div><label for="age_years">Age</label><input id="age_years" type="number" min="0" max="120" name="age_years" value="<?=h($d['age_years'])?>"></div>
      <div><label for="sex">Sex</label><select id="sex" name="sex"><?php foreach($sexOptions as $x):?><option <?=$d['sex']===$x?'selected':''?> value="<?=h($x)?>"><?=h($x)?></option><?php endforeach;?></select></div>
      <div><label for="phone_number">Phone number</label><input id="phone_number" name="phone_number" maxlength="30" value="<?=h($d['phone_number'])?>"></div>
      <div><label for="location_description">Location</label><input id="location_description" name="location_description" maxlength="180" value="<?=h($d['location_description'])?>"></div>
      <div><label for="follow_up_status">Follow-up status</label><select id="follow_up_status" name="follow_up_status"><?php foreach($statuses as $x):?><option <?=$d['follow_up_status']===$x?'selected':''?> value="<?=h($x)?>"><?=h($x)?></option><?php endforeach;?></select></div>
    </div>
    <div class="form-actions">
      <button type="submit">Save changes</button>
      <a class="button secondary" href="view.php?id=<?=$id?>">Cancel</a>
    </div>
  </form>
</section>
<?php require __DIR__.'/../includes/footer.php';?>