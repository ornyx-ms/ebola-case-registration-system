<?php
require_once __DIR__ . '/_common.php';
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);if(!$id){http_response_code(400);exit('Invalid case ID.');}
$stmt=$pdo->prepare('SELECT * FROM cases WHERE case_id=?');$stmt->execute([$id]);$case=$stmt->fetch();if(!$case){http_response_code(404);exit('Case record not found.');}
$page_title='View case';$asset_prefix='../';$nav_prefix='../';require __DIR__.'/../includes/header.php';
?>
<?php if(isset($_GET['created'])): ?><div class="notice success">Case record saved successfully.</div><?php endif; ?>
<?php if(isset($_GET['updated'])): ?><div class="notice success">Case record updated successfully.</div><?php endif; ?>

<section class="page-banner">
  <div>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../dashboard.php">Dashboard</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <a href="index.php">Cases</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <span><?= h($case['case_code']) ?></span>
    </nav>
    <h1><?= h($case['case_code']) ?></h1>
    <p class="muted">Surveillance case record</p>
  </div>
  <div class="heading-actions">
    <a class="button secondary" href="index.php">Back to cases</a>
    <?php if(can_manage_cases()): ?>
      <a class="button teal" href="edit.php?id=<?= (int)$case['case_id'] ?>">Edit record</a>
    <?php endif; ?>
  </div>
</section>

<section class="panel">
  <div class="panel-header">
    <div>
      <h2>Case summary</h2>
      <p class="muted small">Recorded surveillance attributes</p>
    </div>
    <span class="pill <?= h(status_pill_class($case['case_status'])) ?>"><span class="pill-dot" aria-hidden="true"></span><?= h($case['case_status']) ?></span>
  </div>
  <div class="detail-grid">
    <div class="detail-item"><span class="detail-label">Case code</span><strong class="detail-value"><span class="code-badge"><?= h($case['case_code']) ?></span></strong></div>
    <div class="detail-item"><span class="detail-label">Status</span><strong class="detail-value"><span class="pill <?= h(status_pill_class($case['case_status'])) ?>"><span class="pill-dot" aria-hidden="true"></span><?= h($case['case_status']) ?></span></strong></div>
    <div class="detail-item"><span class="detail-label">Date reported</span><strong class="detail-value"><?= h($case['date_reported']) ?></strong></div>
    <div class="detail-item"><span class="detail-label">Age (years)</span><strong class="detail-value"><?= h($case['age_years']??'Not recorded') ?></strong></div>
    <div class="detail-item"><span class="detail-label">Sex</span><strong class="detail-value"><?= h($case['sex']) ?></strong></div>
    <div class="detail-item"><span class="detail-label">County</span><strong class="detail-value"><?= h($case['county']?:'Not recorded') ?></strong></div>
    <div class="detail-item"><span class="detail-label">Sub-county</span><strong class="detail-value"><?= h($case['sub_county']?:'Not recorded') ?></strong></div>
    <div class="detail-item"><span class="detail-label">Created</span><strong class="detail-value"><?= h($case['created_at']??'') ?></strong></div>
    <div class="detail-item full"><span class="detail-label">Brief administrative notes</span><p><?= nl2br(h($case['brief_notes']?:'No notes')) ?></p></div>
  </div>
</section>
<?php require __DIR__.'/../includes/footer.php'; ?>
