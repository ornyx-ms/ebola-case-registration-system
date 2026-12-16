<?php
require_once __DIR__.'/_common.php';$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);if(!$id){http_response_code(400);exit('Invalid contact ID.');}$s=$pdo->prepare('SELECT * FROM contacts WHERE contact_id=?');$s->execute([$id]);$c=$s->fetch();if(!$c){http_response_code(404);exit('Contact not found.');}
$e=$pdo->prepare('SELECT x.*,cs.case_code FROM exposures x JOIN cases cs ON cs.case_id=x.case_id WHERE x.contact_id=? ORDER BY x.created_at DESC');$e->execute([$id]);$exposures=$e->fetchAll();
$f=$pdo->prepare('SELECT * FROM follow_ups WHERE contact_id=? ORDER BY follow_up_date DESC,follow_up_id DESC');$f->execute([$id]);$followups=$f->fetchAll();
$r=$pdo->prepare('SELECT * FROM referrals WHERE contact_id=? ORDER BY referral_date DESC,referral_id DESC');$r->execute([$id]);$referrals=$r->fetchAll();
$page_title='Contact details';$asset_prefix='../';$nav_prefix='../';require __DIR__.'/../includes/header.php';?>
<?php if(isset($_GET['created'])):?><div class="notice success">Contact record saved successfully.</div><?php endif;?>
<?php if(isset($_GET['updated'])):?><div class="notice success">Contact record updated successfully.</div><?php endif;?>

<section class="page-banner">
  <div>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../dashboard.php">Dashboard</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <a href="index.php">Contacts</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <span><?=h($c['contact_code'])?></span>
    </nav>
    <h1><?=h($c['contact_code'])?></h1>
    <p class="muted">Contact record: <?=h($c['display_name'])?></p>
  </div>
  <div class="heading-actions">
    <a class="button secondary" href="index.php">Back to contacts</a>
    <?php if (in_array($_SESSION['role'] ?? '', ['Health Officer','Contact Tracer'], true)): ?>
      <a class="button teal" href="edit.php?id=<?=$id?>">Edit contact</a>
    <?php endif; ?>
  </div>
</section>

<section class="panel">
  <div class="panel-header">
    <div>
      <h2>Contact profile</h2>
      <p class="muted small">Identification and follow-up overview</p>
    </div>
    <span class="pill <?=h(status_pill_class($c['follow_up_status']))?>"><span class="pill-dot" aria-hidden="true"></span><?=h($c['follow_up_status'])?></span>
  </div>
  <div class="detail-grid">
    <div class="detail-item"><span class="detail-label">Display name</span><strong class="detail-value"><?=h($c['display_name'])?></strong></div>
    <div class="detail-item"><span class="detail-label">Follow-up status</span><strong class="detail-value"><span class="pill <?=h(status_pill_class($c['follow_up_status']))?>"><span class="pill-dot" aria-hidden="true"></span><?=h($c['follow_up_status'])?></span></strong></div>
    <div class="detail-item"><span class="detail-label">Age / sex</span><strong class="detail-value"><?=h($c['age_years']??'Not recorded')?> / <?=h($c['sex'])?></strong></div>
    <div class="detail-item"><span class="detail-label">Identification date</span><strong class="detail-value"><?=h($c['identification_date'])?></strong></div>
    <div class="detail-item"><span class="detail-label">Phone</span><strong class="detail-value"><?=h($c['phone_number']?:'Not recorded')?></strong></div>
    <div class="detail-item"><span class="detail-label">Location</span><strong class="detail-value"><?=h($c['location_description']?:'Not recorded')?></strong></div>
  </div>
</section>

<section class="panel">
  <div class="panel-header">
    <div>
      <h2>Exposure records</h2>
      <p class="muted small">Linked case exposures for this contact</p>
    </div>
    <div class="heading-actions">
      <span class="count-badge"><?=count($exposures)?> record<?=count($exposures)===1?'':'s'?></span>
      <?php if (($_SESSION['role'] ?? '') === 'Contact Tracer'): ?>
        <a class="button" href="../exposures/create.php?contact_id=<?=$id?>">+ Add exposure</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Case</th><th>Date</th><th>Description</th><th>Location</th></tr></thead>
      <tbody>
      <?php if(!$exposures):?>
        <tr><td colspan="4" class="empty-state"><strong>No exposure records</strong>No case exposure links recorded yet.</td></tr>
      <?php else:foreach($exposures as $x):?>
        <tr>
          <td class="cell-nowrap"><span class="code-badge"><?=h($x['case_code'])?></span></td>
          <td class="cell-nowrap"><?=h($x['exposure_date']??'—')?></td>
          <td class="cell-notes"><?=h($x['exposure_description'])?></td>
          <td><?=h($x['location_description']??'—')?></td>
        </tr>
      <?php endforeach;endif;?>
      </tbody>
    </table>
  </div>
</section>

<section class="panel">
  <div class="panel-header">
    <div>
      <h2>Follow-up history</h2>
      <p class="muted small">Chronological contact tracing visits and outcomes</p>
    </div>
    <div class="heading-actions">
      <span class="count-badge"><?=count($followups)?> record<?=count($followups)===1?'':'s'?></span>
      <?php if (($_SESSION['role'] ?? '') === 'Contact Tracer'): ?>
        <a class="button" href="../followups/create.php?contact_id=<?=$id?>">+ Add follow-up</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Date</th><th>Outcome</th><th>Notes</th></tr></thead>
      <tbody>
      <?php if(!$followups):?>
        <tr><td colspan="3" class="empty-state"><strong>No follow-up records</strong>No follow-up visits have been logged yet.</td></tr>
      <?php else:foreach($followups as $x):?>
        <tr>
          <td class="cell-nowrap"><?=h($x['follow_up_date'])?></td>
          <td class="cell-nowrap"><span class="pill <?=h(status_pill_class($x['follow_up_outcome']))?>"><span class="pill-dot" aria-hidden="true"></span><?=h($x['follow_up_outcome'])?></span></td>
          <td class="cell-notes"><?=h($x['notes']??'—')?></td>
        </tr>
      <?php endforeach;endif;?>
      </tbody>
    </table>
  </div>
</section>

<section class="panel">
  <div class="panel-header">
    <div>
      <h2>Referrals</h2>
      <p class="muted small">Recorded referral destinations and statuses</p>
    </div>
    <div class="heading-actions">
      <span class="count-badge"><?=count($referrals)?> record<?=count($referrals)===1?'':'s'?></span>
      <?php if (($_SESSION['role'] ?? '') === 'Contact Tracer'): ?>
        <a class="button" href="../referrals/create.php?contact_id=<?=$id?>">+ Add referral</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Date</th><th>Destination</th><th>Reason</th><th>Status</th></tr></thead>
      <tbody>
      <?php if(!$referrals):?>
        <tr><td colspan="4" class="empty-state"><strong>No referrals</strong>No referrals recorded for this contact.</td></tr>
      <?php else:foreach($referrals as $x):?>
        <tr>
          <td class="cell-nowrap"><?=h($x['referral_date'])?></td>
          <td><strong><?=h($x['destination'])?></strong></td>
          <td class="cell-notes"><?=h($x['referral_reason'])?></td>
          <td class="cell-nowrap"><span class="pill <?=h(status_pill_class($x['referral_status']))?>"><span class="pill-dot" aria-hidden="true"></span><?=h($x['referral_status'])?></span></td>
        </tr>
      <?php endforeach;endif;?>
      </tbody>
    </table>
  </div>
</section>

<?php require __DIR__.'/../includes/footer.php';?>