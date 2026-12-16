<?php
require_once __DIR__.'/_common.php';require_tracer();$contacts=$pdo->query('SELECT contact_id,contact_code,display_name FROM contacts ORDER BY display_name')->fetchAll();$d=['contact_id'=>(string)($_GET['contact_id']??''),'follow_up_date'=>date('Y-m-d'),'follow_up_outcome'=>'Completed','notes'=>''];$outcomes=['Completed','Not reached','Unavailable','Referred'];$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();foreach($d as $k=>$v)$d[$k]=trim((string)($_POST[$k]??$v));if(!ctype_digit($d['contact_id']))$errors[]='Select a contact.';else{$s=$pdo->prepare('SELECT contact_id FROM contacts WHERE contact_id=?');$s->execute([(int)$d['contact_id']]);if(!$s->fetchColumn())$errors[]='Contact not found.';}if(!valid_date($d['follow_up_date']))$errors[]='Enter a valid follow-up date.';if(!in_array($d['follow_up_outcome'],$outcomes,true))$errors[]='Select a valid outcome.';if(mb_strlen($d['notes'])>500)$errors[]='Notes must not exceed 500 characters.';if(!$errors){$s=$pdo->prepare('INSERT INTO follow_ups (contact_id,follow_up_date,follow_up_outcome,notes,recorded_by) VALUES (?,?,?,?,?)');$s->execute([(int)$d['contact_id'],$d['follow_up_date'],$d['follow_up_outcome'],$d['notes']===''?null:$d['notes'],(int)$_SESSION['user_id']]);$id=(int)$pdo->lastInsertId();audit_record($pdo,'CREATE','follow_ups',$id,'Created follow-up record');header('Location: ../contacts/view.php?id='.(int)$d['contact_id']);exit;}}
$page_title='Add follow-up';$asset_prefix='../';$nav_prefix='../';require __DIR__.'/../includes/header.php';?>
<section class="page-banner">
  <div>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../dashboard.php">Dashboard</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <a href="index.php">Follow-ups</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <span>Add follow-up</span>
    </nav>
    <h1>Add follow-up record</h1>
    <p class="muted">Log a contact-tracing follow-up visit and its outcome.</p>
  </div>
  <div class="heading-actions">
    <a class="button secondary" href="index.php">Back to follow-ups</a>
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
      <h2>Follow-up details</h2>
      <p class="muted small">Fields marked with * are required.</p>
    </div>
  </div>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>">
    <div class="form-grid">
      <div class="full">
        <label for="contact_id">Contact *</label>
        <select id="contact_id" name="contact_id" required>
          <option value="">Select contact</option>
          <?php foreach($contacts as $c):?><option value="<?=$c['contact_id']?>" <?=$d['contact_id']===(string)$c['contact_id']?'selected':''?>><?=h($c['contact_code'].' — '.$c['display_name'])?></option><?php endforeach;?>
        </select>
      </div>
      <div>
        <label for="follow_up_date">Follow-up date *</label>
        <input id="follow_up_date" type="date" name="follow_up_date" required value="<?=h($d['follow_up_date'])?>">
      </div>
      <div>
        <label for="follow_up_outcome">Outcome *</label>
        <select id="follow_up_outcome" name="follow_up_outcome">
          <?php foreach($outcomes as $x):?><option <?=$d['follow_up_outcome']===$x?'selected':''?> value="<?=h($x)?>"><?=h($x)?></option><?php endforeach;?>
        </select>
      </div>
      <div class="full">
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes" maxlength="500" rows="4" placeholder="Administrative follow-up observations"><?=h($d['notes'])?></textarea>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit">Save follow-up</button>
      <a class="button secondary" href="index.php">Cancel</a>
    </div>
  </form>
</section>
<?php require __DIR__.'/../includes/footer.php';?>