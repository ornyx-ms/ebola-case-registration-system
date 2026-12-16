<?php
require_once __DIR__ . '/_common.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('Invalid user ID.'); }
$stmt = $pdo->prepare('SELECT user_id, full_name, username, email, role, is_active, status FROM users WHERE user_id = ?');
$stmt->execute([$id]); $user = $stmt->fetch();
if (!$user) { http_response_code(404); exit('User not found.'); }

$errors = [];
$fullName = $user['full_name']; $username = $user['username']; $email = $user['email'] ?? ''; $role = $user['role'];
$active = ((int)$user['is_active'] === 1 && $user['status'] === 'active');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    user_verify_csrf();
    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? '';
    $active = ($_POST['account_status'] ?? '') === 'active';
    $password = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || mb_strlen($fullName) > 120) $errors[] = 'Enter a name (maximum 120 characters).';
    if (!preg_match('/^[A-Za-z0-9._-]{3,60}$/', $username)) $errors[] = 'Username must be 3–60 characters and may contain letters, numbers, dots, underscores or hyphens.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) $errors[] = 'Enter a valid email address (maximum 120 characters).';
    if (!in_array($role, $allowedRoles, true)) $errors[] = 'Select a valid role.';
    if ($password !== '' && strlen($password) < 10) $errors[] = 'A new password must contain at least 10 characters.';
    if ($password !== $confirm) $errors[] = 'The password confirmation does not match.';
    if ((int)$id === (int)$_SESSION['user_id'] && !$active) $errors[] = 'You cannot deactivate your own administrator account.';

    $check = $pdo->prepare('SELECT COUNT(*) FROM users WHERE (username = ? OR email = ?) AND user_id <> ?');
    $check->execute([$username, $email, $id]);
    if ((int)$check->fetchColumn() > 0) $errors[] = 'That username or email is already used by another account.';

    if (($role !== 'System Administrator' || !$active) && $user['role'] === 'System Administrator' && $user['status'] === 'active' && (int)$user['is_active'] === 1) {
        $admins = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'System Administrator' AND is_active = 1 AND status = 'active'")->fetchColumn();
        if ($admins <= 1) $errors[] = 'You cannot remove or deactivate the last active System Administrator.';
    }
    if (!$errors) {
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $update = $pdo->prepare('UPDATE users SET full_name = ?, username = ?, email = ?, role = ?, is_active = ?, status = ?, password_hash = ? WHERE user_id = ?');
            $update->execute([$fullName, $username, $email, $role, $active ? 1 : 0, $active ? 'active' : 'inactive', $hash, $id]);
            $actionDetails = 'Updated account details, role/status and reset password for ' . $username;
        } else {
            $update = $pdo->prepare('UPDATE users SET full_name = ?, username = ?, email = ?, role = ?, is_active = ?, status = ? WHERE user_id = ?');
            $update->execute([$fullName, $username, $email, $role, $active ? 1 : 0, $active ? 'active' : 'inactive', $id]);
            $actionDetails = 'Updated account details and role/status for ' . $username;
        }
        user_audit($pdo, 'USER_UPDATED', (int)$id, $actionDetails);
        if ((int)$id === (int)$_SESSION['user_id']) $_SESSION['full_name'] = $fullName;
        header('Location: index.php?updated=1'); exit;
    }
}
$page_title = 'Manage User'; $asset_prefix = '../'; $nav_prefix = '../';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><h1>Manage user</h1><p class="muted">Update account details, role, status or password.</p></div><a class="button secondary" href="index.php">Back to users</a></div>
<section class="panel narrow">
<?php if ($errors): ?><div class="notice error"><ul><?php foreach ($errors as $e): ?><li><?= uh($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= uh(user_csrf_token()) ?>">
<label for="full_name">Full name</label><input id="full_name" name="full_name" maxlength="120" required value="<?= uh($fullName) ?>">
<label for="username">Username</label><input id="username" name="username" maxlength="60" required pattern="[A-Za-z0-9._-]{3,60}" value="<?= uh($username) ?>">
<label for="email">Email address</label><input id="email" type="email" name="email" maxlength="120" required value="<?= uh($email) ?>">
<label for="role">Role</label><select id="role" name="role" required><?php foreach ($allowedRoles as $r): ?><option value="<?= uh($r) ?>" <?= $role === $r ? 'selected' : '' ?>><?= uh($r) ?></option><?php endforeach; ?></select>
<label for="account_status">Account status</label><select id="account_status" name="account_status"><option value="active" <?= $active ? 'selected' : '' ?>>Active</option><option value="inactive" <?= !$active ? 'selected' : '' ?>>Inactive</option></select>
<hr>
<h3>Reset password (optional)</h3>
<label for="new_password">New password</label><input id="new_password" type="password" name="new_password" minlength="10" autocomplete="new-password">
<label for="confirm_password">Confirm new password</label><input id="confirm_password" type="password" name="confirm_password" minlength="10" autocomplete="new-password">
<p class="muted small">Leave both password fields empty to keep the current password. Minimum 10 characters when resetting.</p>
<button type="submit">Save changes</button>
</form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
