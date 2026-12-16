<?php
require_once __DIR__.'/_common.php';
$q=trim($_GET['q']??'');
$outcome=trim($_GET['outcome']??'');
$outcomes=['Completed','Not reached','Unavailable','Referred'];
$sql='SELECT f.*,c.contact_code,c.display_name FROM follow_ups f JOIN contacts c ON c.contact_id=f.contact_id';
$where=[];$params=[];
if($q!==''){$where[]='(c.contact_code LIKE ? OR c.display_name LIKE ? OR f.notes LIKE ?)';$l='%'.$q.'%';array_push($params,$l,$l,$l);}
if(in_array($outcome,$outcomes,true)){$where[]='f.follow_up_outcome=?';$params[]=$outcome;}
if($where)$sql.=' WHERE '.implode(' AND ',$where);
$sql.=' ORDER BY f.follow_up_date DESC,f.follow_up_id DESC';
$s=$pdo->prepare($sql);$s->execute($params);$rows=$s->fetchAll();
$page_title='Follow-up records';$asset_prefix='../';$nav_prefix='../';require __DIR__.'/../includes/header.php';?>
<section class="page-banner">
  <div>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../dashboard.php">Dashboard</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <span>Follow-ups</span>
    </nav>
    <h1>Follow-up records</h1>
    <p class="muted">Review contact-tracing follow-up visits and outcomes.</p>
  </div>
  <div class="heading-actions">
    <a class="button secondary" href="../dashboard.php">Back to dashboard</a>
    <?php if (($_SESSION['role'] ?? '') === 'Contact Tracer'): ?>
      <a class="button teal" href="create.php">+ Add follow-up</a>
    <?php endif; ?>
  </div>
</section>

<section class="panel filter-panel">
  <form method="get" class="filter-form">
    <div>
      <label for="q">Search follow-ups</label>
      <input id="q" name="q" value="<?=h($q)?>" placeholder="Contact code, name or notes">
    </div>
    <div>
      <label for="outcome">Filter by outcome</label>
      <select id="outcome" name="outcome">
        <option value="">All outcomes</option>
        <?php foreach($outcomes as $x):?>
          <option value="<?=h($x)?>" <?=$outcome===$x?'selected':''?>><?=h($x)?></option>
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
      <h2>Follow-up history</h2>
      <p class="muted small">Repeated follow-up entries are retained as chronological history.</p>
    </div>
    <span class="count-badge"><?=count($rows)?> record<?=count($rows)===1?'':'s'?></span>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Contact</th>
          <th>Date</th>
          <th>Outcome</th>
          <th>Notes</th>
        </tr>
      </thead>
      <tbody>
      <?php if(!$rows):?>
        <tr>
          <td colspan="4" class="empty-state">
            <strong>No follow-up records found</strong>
            Try adjusting your search or outcome filter.
          </td>
        </tr>
      <?php else:foreach($rows as $r):?>
        <tr>
          <td><a class="table-action" href="../contacts/view.php?id=<?=(int)$r['contact_id']?>"><?=h($r['contact_code'])?> — <?=h($r['display_name'])?></a></td>
          <td class="cell-nowrap"><?=h($r['follow_up_date'])?></td>
          <td class="cell-nowrap"><span class="pill <?=h(status_pill_class($r['follow_up_outcome']))?>"><span class="pill-dot" aria-hidden="true"></span><?=h($r['follow_up_outcome'])?></span></td>
          <td class="cell-notes"><?=h($r['notes']??'—')?></td>
        </tr>
      <?php endforeach;endif;?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__.'/../includes/footer.php';?>