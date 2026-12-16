<?php
require_once __DIR__.'/_common.php';$q=trim($_GET['q']??'');$sql='SELECT e.*,c.contact_code,c.display_name,cs.case_code FROM exposures e JOIN contacts c ON c.contact_id=e.contact_id JOIN cases cs ON cs.case_id=e.case_id';$p=[];if($q!==''){$sql.=' WHERE c.contact_code LIKE ? OR c.display_name LIKE ? OR cs.case_code LIKE ?';$l='%'.$q.'%';$p=[$l,$l,$l];}$sql.=' ORDER BY e.created_at DESC,e.exposure_id DESC';$s=$pdo->prepare($sql);$s->execute($p);$rows=$s->fetchAll();$page_title='Exposure records';$asset_prefix='../';$nav_prefix='../';require __DIR__.'/../includes/header.php';?>
<section class="page-banner">
  <div>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../dashboard.php">Dashboard</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <span>Exposures</span>
    </nav>
    <h1>Exposure records</h1>
    <p class="muted">Track exposure links between registered contacts and surveillance cases.</p>
  </div>
  <div class="heading-actions">
    <a class="button secondary" href="../dashboard.php">Back to dashboard</a>
    <?php if (($_SESSION['role'] ?? '') === 'Contact Tracer'): ?>
      <a class="button teal" href="create.php">+ Add exposure</a>
    <?php endif; ?>
  </div>
</section>

<section class="panel filter-panel">
  <form method="get" class="filter-form filter-2col">
    <div>
      <label for="q">Search by contact or case</label>
      <input id="q" name="q" value="<?=h($q)?>" placeholder="Contact code, name or case code">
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
      <h2>Recorded exposures</h2>
      <p class="muted small">A contact may have multiple exposure links across cases.</p>
    </div>
    <span class="count-badge"><?=count($rows)?> record<?=count($rows)===1?'':'s'?></span>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Contact</th>
          <th>Case</th>
          <th>Date</th>
          <th>Description</th>
          <th>Location</th>
        </tr>
      </thead>
      <tbody>
      <?php if(!$rows):?>
        <tr>
          <td colspan="5" class="empty-state">
            <strong>No exposure records found</strong>
            Try adjusting your search or add a new exposure link.
          </td>
        </tr>
      <?php else:foreach($rows as $r):?>
        <tr>
          <td>
            <a class="table-action" href="../contacts/view.php?id=<?=(int)$r['contact_id']?>"><?=h($r['contact_code'])?> — <?=h($r['display_name'])?></a>
          </td>
          <td class="cell-nowrap"><span class="code-badge"><?=h($r['case_code'])?></span></td>
          <td class="cell-nowrap"><?=h($r['exposure_date']??'—')?></td>
          <td class="cell-notes"><?=h($r['exposure_description'])?></td>
          <td><?=h($r['location_description']??'—')?></td>
        </tr>
      <?php endforeach;endif;?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__.'/../includes/footer.php';?>