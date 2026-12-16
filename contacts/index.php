<?php
require_once __DIR__.'/_common.php';
$q=trim($_GET['q']??''); $status=trim($_GET['status']??'');
$statuses=["Identified","Under follow-up","Completed","Referred","Lost to follow-up"];
$sql="SELECT c.contact_id,c.contact_code,c.display_name,c.age_years,c.sex,c.identification_date,c.follow_up_status,COUNT(DISTINCT e.exposure_id) AS exposure_count FROM contacts c LEFT JOIN exposures e ON e.contact_id=c.contact_id";
$where=[];$params=[];
if($q!==''){ $where[]='(c.contact_code LIKE ? OR c.display_name LIKE ? OR c.phone_number LIKE ? OR c.location_description LIKE ?)'; $like='%'.$q.'%'; array_push($params,$like,$like,$like,$like); }
if(in_array($status,$statuses,true)){ $where[]='c.follow_up_status=?';$params[]=$status; }
if($where)$sql.=' WHERE '.implode(' AND ',$where);
$sql.=' GROUP BY c.contact_id ORDER BY c.created_at DESC,c.contact_id DESC';
$s=$pdo->prepare($sql);$s->execute($params);$rows=$s->fetchAll();
$page_title='Contact records';$asset_prefix='../';$nav_prefix='../';require __DIR__.'/../includes/header.php';
?>
<section class="page-banner">
  <div>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../dashboard.php">Dashboard</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <span>Contacts</span>
    </nav>
    <h1>Contact records</h1>
    <p class="muted">Register, search, and manage simulated contact-tracing records.</p>
  </div>
  <div class="heading-actions">
    <a class="button secondary" href="../dashboard.php">Back to dashboard</a>
    <?php if(in_array($_SESSION['role']??'', ['Health Officer','Contact Tracer'],true)): ?>
      <a class="button teal" href="create.php">+ Register a contact</a>
    <?php endif; ?>
  </div>
</section>

<section class="panel filter-panel">
  <form method="get" class="filter-form">
    <div>
      <label for="q">Search contacts</label>
      <input id="q" name="q" value="<?=h($q)?>" placeholder="Code, name, phone or location">
    </div>
    <div>
      <label for="status">Follow-up status</label>
      <select id="status" name="status">
        <option value="">All statuses</option>
        <?php foreach($statuses as $x): ?>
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
      <h2>Registered contacts</h2>
      <p class="muted small">Ordered by most recently registered.</p>
    </div>
    <span class="count-badge"><?= count($rows) ?> record<?= count($rows) === 1 ? '' : 's' ?></span>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Contact code</th>
          <th>Display name</th>
          <th>Age</th>
          <th>Sex</th>
          <th>Identified</th>
          <th>Follow-up status</th>
          <th>Exposures</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php if(!$rows):?>
        <tr>
          <td colspan="8" class="empty-state">
            <strong>No contacts found</strong>
            Try adjusting your search or follow-up status filter.
          </td>
        </tr>
      <?php else: foreach($rows as $r):?>
        <tr>
          <td class="cell-nowrap"><span class="code-badge"><?=h($r['contact_code'])?></span></td>
          <td><strong><?=h($r['display_name'])?></strong></td>
          <td class="cell-nowrap"><?=h($r['age_years']??'—')?></td>
          <td class="cell-nowrap"><?=h($r['sex'])?></td>
          <td class="cell-nowrap"><?=h($r['identification_date'])?></td>
          <td class="cell-nowrap"><span class="pill <?=h(status_pill_class($r['follow_up_status']))?>"><span class="pill-dot" aria-hidden="true"></span><?=h($r['follow_up_status'])?></span></td>
          <td class="cell-nowrap"><span class="count-badge"><?= (int)$r['exposure_count']?></span></td>
          <td class="cell-nowrap"><a class="table-action" href="view.php?id=<?=(int)$r['contact_id']?>">View <span aria-hidden="true">→</span></a></td>
        </tr>
      <?php endforeach;endif;?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__.'/../includes/footer.php'; ?>