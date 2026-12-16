<?php
require_once __DIR__ . '/_common.php';
$search = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');
$sql = "SELECT case_id, case_code, date_reported, age_years, sex, county, sub_county, case_status, created_at FROM cases";
$params = []; $conditions = [];
if ($search !== '') {
    $conditions[] = "(case_code LIKE ? OR county LIKE ? OR sub_county LIKE ?)";
    $like = '%' . $search . '%'; array_push($params, $like, $like, $like);
}
if (in_array($status, $caseStatuses, true)) { $conditions[] = "case_status = ?"; $params[] = $status; }
if ($conditions) $sql .= ' WHERE ' . implode(' AND ', $conditions);
$sql .= ' ORDER BY created_at DESC, case_id DESC';
$stmt = $pdo->prepare($sql); $stmt->execute($params); $cases = $stmt->fetchAll();
$page_title = 'Case Registration'; $asset_prefix = '../'; $nav_prefix = '../';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-banner">
  <div>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="../dashboard.php">Dashboard</a>
      <span class="breadcrumb-sep" aria-hidden="true">/</span>
      <span>Cases</span>
    </nav>
    <h1>Case records</h1>
    <p class="muted">Register, search, and manage simulated surveillance case records.</p>
  </div>
  <div class="heading-actions">
    <a class="button secondary" href="../dashboard.php">Back to dashboard</a>
    <?php if (can_manage_cases() && (($_SESSION['role'] ?? '') === 'Health Officer')): ?>
      <a class="button teal" href="create.php">+ Register a case</a>
    <?php endif; ?>
  </div>
</section>

<section class="panel filter-panel">
  <form method="get" class="filter-form">
    <div>
      <label for="q">Search by case code or location</label>
      <input id="q" name="q" value="<?= h($search) ?>" placeholder="Case code, county or sub-county">
    </div>
    <div>
      <label for="status">Filter by status</label>
      <select id="status" name="status">
        <option value="">All statuses</option>
        <?php foreach ($caseStatuses as $option): ?>
          <option value="<?= h($option) ?>" <?= $status === $option ? 'selected' : '' ?>><?= h($option) ?></option>
        <?php endforeach; ?>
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
      <h2>Registered cases</h2>
      <p class="muted small">Ordered by most recently registered.</p>
    </div>
    <span class="count-badge"><?= count($cases) ?> record<?= count($cases) === 1 ? '' : 's' ?></span>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Case code</th>
          <th>Date reported</th>
          <th>Age</th>
          <th>Sex</th>
          <th>County</th>
          <th>Sub-county</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php if (!$cases): ?>
        <tr>
          <td colspan="8" class="empty-state">
            <strong>No case records found</strong>
            Try adjusting your search or filter criteria.
          </td>
        </tr>
      <?php else: foreach ($cases as $case): ?>
        <tr>
          <td class="cell-nowrap"><span class="code-badge"><?= h($case['case_code']) ?></span></td>
          <td class="cell-nowrap"><?= h($case['date_reported']) ?></td>
          <td class="cell-nowrap"><?= h($case['age_years'] ?? '—') ?></td>
          <td class="cell-nowrap"><?= h($case['sex']) ?></td>
          <td><?= h($case['county'] ?: '—') ?></td>
          <td><?= h($case['sub_county'] ?: '—') ?></td>
          <td class="cell-nowrap"><span class="pill <?= h(status_pill_class($case['case_status'])) ?>"><span class="pill-dot" aria-hidden="true"></span><?= h($case['case_status']) ?></span></td>
          <td class="cell-nowrap"><a class="table-action" href="view.php?id=<?= (int)$case['case_id'] ?>">View <span aria-hidden="true">→</span></a></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
