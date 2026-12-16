<?php
require_once __DIR__.'/_common.php';
$q=trim($_GET['q']??'');
$status=trim($_GET['status']??'');
$statuses=['Pending','Completed','Cancelled'];
$sql='SELECT r.*,c.contact_code,c.display_name,cs.case_code FROM referrals r LEFT JOIN contacts c ON c.contact_id=r.contact_id LEFT JOIN cases cs ON cs.case_id=r.case_id';
$where=[];$params=[];
if($q!==''){$where[]='(c.contact_code LIKE ? OR c.display_name LIKE ? OR cs.case_code LIKE ? OR r.destination LIKE ? OR r.referral_reason LIKE ?)';$l='%'.$q.'%';array_push($params,$l,$l,$l,$l,$l);}
if(in_array($status,$statuses,true)){$where[]='r.referral_status=?';$params[]=$status;}
if($where)$sql.=' WHERE '.implode(' AND ',$where);
$sql.=' ORDER BY r.referral_date DESC,r.referral_id DESC';
$s=$pdo->prepare($sql);$s->execute($params);$rows=$s->fetchAll();
$page_title='Referral records';$asset_prefix='../';$nav_prefix='../';require __DIR__.'/../includes/header.php';?>
<section class="page-banner">
  <div>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../dashboard.php">Dashboard</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <span>Referrals</span>
    </nav>
    <h1>Referral records</h1>
    <p class="muted">Track referral destinations, reasons, and statuses for contacts and cases.</p>
  </div>
  <div class="heading-actions">
    <a class="button secondary" href="../dashboard.php">Back to dashboard</a>
    <?php if (($_SESSION['role'] ?? '') === 'Contact Tracer'): ?>
      <a class="button teal" href="create.php">+ Add referral</a>
    <?php endif; ?>
  </div>
</section>

<section class="panel filter-panel">
  <form method="get" class="filter-form">
    <div>
      <label for="q">Search referrals</label>
      <input id="q" name="q" value="<?=h($q)?>" placeholder="Contact, case code, destination or reason">
    </div>
    <div>
      <label for="status">Filter by status</label>
      <select id="status" name="status">
        <option value="">All statuses</option>
        <?php foreach($statuses as $x):?>
          <option value="<?=h($x)?>" <?=$status===$x?'selected':''?>><?=h($x)?></option>
        <?php endforeach;?>
      </select>
    </div>
    <div class="filter-actions">
      <button type="submit">Search</button>
      <a class="button secondary" href="index.php">Clear</a>
    </div>
  </form>
</section>

<section class="panel">
  <div class="panel-header">
    <div>
      <h2>Recorded referrals</h2>
      <p class="muted small">Tracked referrals for contacts and cases.</p>
    </div>
    <span class="count-badge"><?=count($rows)?> record<?=count($rows)===1?'':'s'?></span>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Date</th>
          <th>Contact</th>
          <th>Case</th>
          <th>Destination</th>
          <th>Reason</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
      <?php if(!$rows):?>
        <tr>
          <td colspan="6" class="empty-state">
            <strong>No referral records found</strong>
            Try adjusting your search or status filter.
          </td>
        </tr>
      <?php else:foreach($rows as $r):?>
        <tr>
          <td class="cell-nowrap"><?=h($r['referral_date'])?></td>
          <td>
            <?php if (!empty($r['contact_id'])): ?>
              <a class="table-action" href="../contacts/view.php?id=<?=(int)$r['contact_id']?>"><?=h($r['contact_code']??'—')?> — <?=h($r['display_name']??'')?></a>
            <?php else: ?>
              —
            <?php endif; ?>
          </td>
          <td class="cell-nowrap">
            <?php if (!empty($r['case_code'])): ?>
              <span class="code-badge"><?=h($r['case_code'])?></span>
            <?php else: ?>
              —
            <?php endif; ?>
          </td>
          <td><strong><?=h($r['destination'])?></strong></td>
          <td class="cell-notes"><?=h($r['referral_reason'])?></td>
          <td class="cell-nowrap"><span class="pill <?=h(status_pill_class($r['referral_status']))?>"><span class="pill-dot" aria-hidden="true"></span><?=h($r['referral_status'])?></span></td>
        </tr>
      <?php endforeach;endif;?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__.'/../includes/footer.php';?>