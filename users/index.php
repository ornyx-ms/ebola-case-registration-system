<?php
require_once __DIR__ . '/_common.php';

$q = trim($_GET['q'] ?? '');
$roleFilter = trim($_GET['role'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
$sql = 'SELECT user_id, full_name, username, email, role, is_active, status, created_at FROM users';
$where = []; $params = [];
if ($q !== '') {
    $where[] = '(full_name LIKE ? OR username LIKE ? OR email LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like);
}
if (in_array($roleFilter, $allowedRoles, true)) {
    $where[] = 'role = ?'; $params[] = $roleFilter;
}
if ($statusFilter === 'active' || $statusFilter === 'inactive') {
    $where[] = 'status = ?'; $params[] = $statusFilter;
}
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY created_at DESC, user_id DESC';
$stmt = $pdo->prepare($sql); $stmt->execute($params); $users = $stmt->fetchAll();

$page_title = 'User Management'; $asset_prefix = '../'; $nav_prefix = '../';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading">
  <div><h1>User Management</h1><p class="muted">Create and manage authorized system accounts.</p></div>
  <a class="button" href="create.php">+ Create user</a>
</div>
<?php if (isset($_GET['created'])): ?><div class="notice success">User account created successfully.</div><?php elseif (isset($_GET['updated'])): ?><div class="notice success">User account updated successfully.</div><?php endif; ?>
<section class="panel">
  <form method="get" class="filter-form">
    <div><label for="q">Search users</label><input id="q" name="q" value="<?= uh($q) ?>" placeholder="Name, username or email"></div>
    <div><label for="role">Role</label><select id="role" name="role"><option value="">All roles</option><?php foreach ($allowedRoles as $r): ?><option value="<?= uh($r) ?>" <?= $roleFilter === $r ? 'selected' : '' ?>><?= uh($r) ?></option><?php endforeach; ?></select></div>
    <div><label for="status">Account status</label><select id="status" name="status"><option value="">All statuses</option><option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></div>
    <div class="filter-actions"><button type="submit">Search</button> <a class="button secondary" href="index.php">Clear</a></div>
  </form>
</section>
<section class="panel" style="margin-top:18px">
  <div class="table-wrap"><table>
    <thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th>Created</th><th>Action</th></tr></thead>
    <tbody>
    <?php if (!$users): ?><tr><td colspan="7">No users found.</td></tr>
    <?php else: foreach ($users as $u): ?>
      <tr>
        <td><?= uh($u['full_name']) ?><?= (int)$u['user_id'] === (int)$_SESSION['user_id'] ? ' (You)' : '' ?></td>
        <td><?= uh($u['username']) ?></td><td><?= uh($u['email'] ?? '—') ?></td>
        <td><?= uh($u['role']) ?></td><td><span class="pill"><?= uh($u['status']) ?></span></td>
        <td><?= uh($u['created_at']) ?></td><td><a href="edit.php?id=<?= (int)$u['user_id'] ?>">Manage</a></td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
  <p class="muted small">Inactive accounts cannot sign in. Accounts are deactivated rather than permanently deleted so audit history remains intact.</p>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
