<?php
require_once __DIR__ . '/_common.php';

$q = trim($_GET['q'] ?? '');
$action = trim($_GET['action'] ?? '');
$entity = trim($_GET['entity'] ?? '');
$from = trim($_GET['from'] ?? '');
$to = trim($_GET['to'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 25;

$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(u.full_name LIKE ? OR u.username LIKE ? OR al.details LIKE ? OR al.entity_id LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like, $like);
}
if ($action !== '') {
    $where[] = 'al.action = ?';
    $params[] = $action;
}
if ($entity !== '') {
    $where[] = 'al.entity_type = ?';
    $params[] = $entity;
}
if ($from !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
    $where[] = 'DATE(al.created_at) >= ?';
    $params[] = $from;
}
if ($to !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
    $where[] = 'DATE(al.created_at) <= ?';
    $params[] = $to;
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare('SELECT COUNT(*) FROM audit_logs al LEFT JOIN users u ON u.user_id = al.user_id' . $whereSql);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
$page = min($page, $pages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT al.audit_id, al.user_id, al.action, al.entity_type, al.entity_id, al.details, al.created_at, u.full_name, u.username
        FROM audit_logs al LEFT JOIN users u ON u.user_id = al.user_id' . $whereSql . '
        ORDER BY al.created_at DESC, al.audit_id DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$offset;
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$actions = $pdo->query('SELECT DISTINCT action FROM audit_logs ORDER BY action')->fetchAll(PDO::FETCH_COLUMN);
$entities = $pdo->query('SELECT DISTINCT entity_type FROM audit_logs ORDER BY entity_type')->fetchAll(PDO::FETCH_COLUMN);

$page_title = 'Audit Logs';
$asset_prefix = '../';
$nav_prefix = '../';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
  <div><h1>Audit Logs</h1><p class="muted">Review recorded account and surveillance-system activities.</p></div>
  <a class="button secondary" href="../dashboard.php">Back to dashboard</a>
</div>
<section class="panel">
  <form method="get" class="filter-form">
    <div><label for="q">Search</label><input id="q" name="q" value="<?= ah($q) ?>" placeholder="User, details or record ID"></div>
    <div><label for="action">Action</label><select id="action" name="action"><option value="">All actions</option><?php foreach ($actions as $a): ?><option value="<?= ah($a) ?>" <?= $action === $a ? 'selected' : '' ?>><?= ah($a) ?></option><?php endforeach; ?></select></div>
    <div><label for="entity">Record type</label><select id="entity" name="entity"><option value="">All types</option><?php foreach ($entities as $e): ?><option value="<?= ah($e) ?>" <?= $entity === $e ? 'selected' : '' ?>><?= ah($e) ?></option><?php endforeach; ?></select></div>
    <div><label for="from">From date</label><input type="date" id="from" name="from" value="<?= ah($from) ?>"></div>
    <div><label for="to">To date</label><input type="date" id="to" name="to" value="<?= ah($to) ?>"></div>
    <div class="filter-actions"><button type="submit">Filter</button> <a class="button secondary" href="index.php">Clear</a></div>
  </form>
</section>
<section class="panel" style="margin-top:18px">
  <div class="page-heading">
    <div><h2>Activity history</h2><p class="muted small"><?= $total ?> matching record(s), showing page <?= $page ?> of <?= $pages ?>.</p></div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Date and time</th><th>User</th><th>Action</th><th>Record type</th><th>Record ID</th><th>Details</th></tr></thead>
      <tbody>
      <?php if (!$rows): ?><tr><td colspan="6">No audit records found.</td></tr>
      <?php else: foreach ($rows as $r): ?>
        <tr>
          <td><?= ah($r['created_at']) ?></td>
          <td><?= ah($r['full_name'] ?: ($r['username'] ?: 'System/unknown')) ?></td>
          <td><span class="pill"><?= ah($r['action']) ?></span></td>
          <td><?= ah($r['entity_type']) ?></td>
          <td><?= ah($r['entity_id'] ?? '—') ?></td>
          <td><?= ah($r['details'] ?? '—') ?></td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
  <?php if ($pages > 1): ?>
    <div class="pagination">
      <?php if ($page > 1): ?><a class="button secondary" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">Previous</a><?php endif; ?>
      <?php if ($page < $pages): ?><a class="button secondary" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">Next</a><?php endif; ?>
    </div>
  <?php endif; ?>
</section>
<p class="muted safety-note">Audit logs are read-only in this interface. They support accountability and traceability and should not contain passwords or unnecessary personal information.</p>
<?php require __DIR__ . '/../includes/footer.php'; ?>
