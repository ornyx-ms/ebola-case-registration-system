<?php
require_once __DIR__.'/_common.php';require_tracer();$contacts=$pdo->query('SELECT contact_id,contact_code,display_name FROM contacts ORDER BY display_name')->fetchAll();$cases=$pdo->query('SELECT case_id,case_code FROM cases ORDER BY created_at DESC')->fetchAll();$d=['contact_id'=>(string)($_GET['contact_id']??''),'case_id'=>'','referral_date'=>date('Y-m-d'),'destination'=>'','referral_reason'=>'','referral_status'=>'Pending'];$errors=[];$statuses=['Pending','Completed','Cancelled'];
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();foreach($d as $k=>$v)$d[$k]=trim((string)($_POST[$k]??$v));foreach(['contact_id'=>'contact','case_id'=>'case'] as $k=>$label){if($d[$k]!==''&&!ctype_digit($d[$k]))$errors[]='Invalid '.$label.' selection.';elseif($d[$k]!==''){$col=$k;$table=$k==='contact_id'?'contacts':'cases';$t=$pdo->prepare("SELECT $col FROM $table WHERE $col=?");$t->execute([(int)$d[$k]]);if(!$t->fetchColumn())$errors[]='Selected '.$label.' was not found.';}}if($d['contact_id']===''&&$d['case_id']==='')$errors[]='Select at least a contact or a case.';if(!valid_date($d['referral_date']))$errors[]='Enter a valid referral date.';if($d['destination']===''||mb_strlen($d['destination'])>150)$errors[]='Destination is required (maximum 150 characters).';if($d['referral_reason']===''||mb_strlen($d['referral_reason'])>255)$errors[]='Referral reason is required (maximum 255 characters).';if(!in_array($d['referral_status'],$statuses,true))$errors[]='Invalid referral status.';if(!$errors){$s=$pdo->prepare('INSERT INTO referrals (contact_id,case_id,referral_date,destination,referral_reason,referral_status,recorded_by) VALUES (?,?,?,?,?,?,?)');$s->execute([$d['contact_id']===''?null:(int)$d['contact_id'],$d['case_id']===''?null:(int)$d['case_id'],$d['referral_date'],$d['destination'],$d['referral_reason'],$d['referral_status'],(int)$_SESSION['user_id']]);$id=(int)$pdo->lastInsertId();audit_record($pdo,'CREATE','referrals',$id,'Created referral record');if($d['contact_id']!==''){header('Location: ../contacts/view.php?id='.(int)$d['contact_id']);}else{header('Location: index.php');}exit;}}
$page_title='Add referral';$asset_prefix='../';$nav_prefix='../';require __DIR__.'/../includes/header.php';?>
<section class="page-banner">
  <div>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../dashboard.php">Dashboard</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <a href="index.php">Referrals</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <span>Add referral</span>
    </nav>
    <h1>Add referral record</h1>
    <p class="muted">Record a referral destination, reason, and status for a contact or case.</p>
  </div>
  <div class="heading-actions">
    <a class="button secondary" href="index.php">Back to referrals</a>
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
      <h2>Referral details</h2>
      <p class="muted small">Select at least one contact or case. Fields marked with * are required.</p>
    </div>
  </div>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?=h(csrf_token())?>">
    <div class="form-grid">
      <div>
        <label for="contact_id">Contact (optional if case selected)</label>
        <select id="contact_id" name="contact_id">
          <option value="">No contact selected</option>
          <?php foreach($contacts as $c):?><option value="<?=$c['contact_id']?>" <?=$d['contact_id']===(string)$c['contact_id']?'selected':''?>><?=h($c['contact_code'].' — '.$c['display_name'])?></option><?php endforeach;?>
        </select>
      </div>
      <div>
        <label for="case_id">Case (optional if contact selected)</label>
        <select id="case_id" name="case_id">
          <option value="">No case selected</option>
          <?php foreach($cases as $c):?><option value="<?=$c['case_id']?>" <?=$d['case_id']===(string)$c['case_id']?'selected':''?>><?=h($c['case_code'])?></option><?php endforeach;?>
        </select>
      </div>
      <div>
        <label for="referral_date">Referral date *</label>
        <input id="referral_date" type="date" name="referral_date" required value="<?=h($d['referral_date'])?>">
      </div>
      <div>
        <label for="referral_status">Status</label>
        <select id="referral_status" name="referral_status">
          <?php foreach($statuses as $x):?><option <?=$d['referral_status']===$x?'selected':''?> value="<?=h($x)?>"><?=h($x)?></option><?php endforeach;?>
        </select>
      </div>
      <div class="full">
        <label for="destination">Destination *</label>
        <input id="destination" name="destination" maxlength="150" required placeholder="e.g. Regional Isolation Unit (Simulated)" value="<?=h($d['destination'])?>">
      </div>
      <div class="full">
        <label for="referral_reason">Referral reason *</label>
        <textarea id="referral_reason" name="referral_reason" maxlength="255" required rows="3" placeholder="Brief administrative reason for referral"><?=h($d['referral_reason'])?></textarea>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit">Save referral</button>
      <a class="button secondary" href="index.php">Cancel</a>
    </div>
  </form>
</section>
<?php require __DIR__.'/../includes/footer.php';?>