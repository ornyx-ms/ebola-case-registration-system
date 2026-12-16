<?php
require_once __DIR__.'/_common.php';require_tracer();$contacts=$pdo->query('SELECT contact_id,contact_code,display_name FROM contacts ORDER BY display_name')->fetchAll();$cases=$pdo->query('SELECT case_id,case_code FROM cases ORDER BY created_at DESC')->fetchAll();$d=['contact_id'=>(string)($_GET['contact_id']??''),'case_id'=>'','exposure_date'=>date('Y-m-d'),'exposure_description'=>'','location_description'=>''];$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();foreach($d as $k=>$v)$d[$k]=trim((string)($_POST[$k]??$v));foreach(['contact_id'=>'contact','case_id'=>'case'] as $k=>$label){if(!ctype_digit($d[$k]))$errors[]='Select a valid '.$label.'.';else{$t=$pdo->prepare('SELECT '.($k==='contact_id'?'contact_id':'case_id').' FROM '.($k==='contact_id'?'contacts':'cases').' WHERE '.($k==='contact_id'?'contact_id':'case_id').'=?');$t->execute([(int)$d[$k]]);if(!$t->fetchColumn())$errors[]='Selected '.$label.' was not found.';}}if($d['exposure_date']!==''&&!valid_date($d['exposure_date']))$errors[]='Invalid exposure date.';if($d['exposure_description']===''||mb_strlen($d['exposure_description'])>255)$errors[]='Exposure description is required (maximum 255 characters).';if(mb_strlen($d['location_description'])>180)$errors[]='Location must not exceed 180 characters.';if(!$errors){$s=$pdo->prepare('INSERT INTO exposures (case_id,contact_id,exposure_date,exposure_description,location_description,recorded_by) VALUES (?,?,?,?,?,?)');$s->execute([(int)$d['case_id'],(int)$d['contact_id'],$d['exposure_date']===''?null:$d['exposure_date'],$d['exposure_description'],$d['location_description']===''?null:$d['location_description'],(int)$_SESSION['user_id']]);$id=(int)$pdo->lastInsertId();audit_record($pdo,'CREATE','exposures',$id,'Created exposure record');header('Location: ../contacts/view.php?id='.(int)$d['contact_id']);exit;}}
$page_title='Add exposure';$asset_prefix='../';$nav_prefix='../';require __DIR__.'/../includes/header.php';?>
<section class="page-banner">
  <div>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../dashboard.php">Dashboard</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <a href="index.php">Exposures</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <span>Add exposure</span>
    </nav>
    <h1>Add exposure record</h1>
    <p class="muted">Link a registered contact to a surveillance case exposure event.</p>
  </div>
  <div class="heading-actions">
    <a class="button secondary" href="index.php">Back to exposures</a>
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
      <h2>Exposure details</h2>
      <p class="muted small">Fields marked with * are required.</p>
    </div>
  </div>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>">
    <div class="form-grid">
      <div>
        <label for="contact_id">Contact *</label>
        <select id="contact_id" name="contact_id" required>
          <option value="">Select contact</option>
          <?php foreach($contacts as $c):?><option value="<?=$c['contact_id']?>" <?=$d['contact_id']===(string)$c['contact_id']?'selected':''?>><?=h($c['contact_code'].' — '.$c['display_name'])?></option><?php endforeach;?>
        </select>
      </div>
      <div>
        <label for="case_id">Related case *</label>
        <select id="case_id" name="case_id" required>
          <option value="">Select case</option>
          <?php foreach($cases as $c):?><option value="<?=$c['case_id']?>" <?=$d['case_id']===(string)$c['case_id']?'selected':''?>><?=h($c['case_code'])?></option><?php endforeach;?>
        </select>
      </div>
      <div>
        <label for="exposure_date">Exposure date</label>
        <input id="exposure_date" type="date" name="exposure_date" value="<?=h($d['exposure_date'])?>">
      </div>
      <div>
        <label for="location_description">Location description</label>
        <input id="location_description" name="location_description" maxlength="180" placeholder="Where exposure occurred" value="<?=h($d['location_description'])?>">
      </div>
      <div class="full">
        <label for="exposure_description">Exposure description *</label>
        <textarea id="exposure_description" name="exposure_description" maxlength="255" required rows="3" placeholder="Describe the nature of contact or exposure"><?=h($d['exposure_description'])?></textarea>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit">Save exposure</button>
      <a class="button secondary" href="index.php">Cancel</a>
    </div>
  </form>
</section>
<?php require __DIR__.'/../includes/footer.php';?>