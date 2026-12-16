<?php
require_once __DIR__ . '/_common.php';
$errors = [];
$fullName = ''; $username = ''; $email = ''; $role = 'Contact Tracer';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    user_verify_csrf();
    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = $_POST['role'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || mb_strlen($fullName) > 120) $errors[] = 'Enter a name (maximum 120 characters).';
    if (!preg_match('/^[A-Za-z0-9._-]{3,60}$/', $username)) $errors[] = 'Username must be 3–60 characters and may contain letters, numbers, dots, underscores or hyphens.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) $errors[] = 'Enter a valid email address (maximum 120 characters).';
    if (!in_array($role, $allowedRoles, true)) $errors[] = 'Select a valid role.';
    if (strlen($password) < 10) $errors[] = 'Password must contain at least 10 characters.';
    if ($password !== $confirm) $errors[] = 'The password confirmation does not match.';

    if (!$errors) {
        $check = $pdo->prepare('SELECT COUNT(*) FROM users WHERE username = ? OR email = ?');
        $check->execute([$username, $email]);
        if ((int)$check->fetchColumn() > 0) $errors[] = 'That username or email is already in use.';
    }
    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (full_name, username, email, password_hash, role, is_active, status) VALUES (?, ?, ?, ?, ?, 1, 'active')");
        $stmt->execute([$fullName, $username, $email, $hash, $role]);
        $newId = (int)$pdo->lastInsertId();
        user_audit($pdo, 'USER_CREATED', $newId, 'Created account for ' . $username . ' with role ' . $role);
        header('Location: index.php?created=1'); exit;
    }
}
$page_title = 'Create User'; $asset_prefix = '../'; $nav_prefix = '../';
require __DIR__ . '/../includes/header.php';
?>
<div class="page-heading"><div><h1>Create user account</h1><p class="muted">Add an authorized Health Officer, Contact Tracer or Administrator.</p></div><a class="button secondary" href="index.php">Back to users</a></div>
<section class="panel narrow">
<?php if ($errors): ?><div class="notice error"><ul><?php foreach ($errors as $e): ?><li><?= uh($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= uh(user_csrf_token()) ?>">
<label for="full_name">Full name</label><input id="full_name" name="full_name" maxlength="120" required value="<?= uh($fullName) ?>">
<label for="username">Username</label><input id="username" name="username" maxlength="60" required pattern="[A-Za-z0-9._-]{3,60}" value="<?= uh($username) ?>"><p class="muted small">3–60 characters: letters, numbers, dots, underscores or hyphens.</p>
<label for="email">Email address</label><input id="email" type="email" name="email" maxlength="120" required value="<?= uh($email) ?>">
<label for="role">Role</label><select id="role" name="role" required><?php foreach ($allowedRoles as $r): ?><option value="<?= uh($r) ?>" <?= $role === $r ? 'selected' : '' ?>><?= uh($r) ?></option><?php endforeach; ?></select>
<label for="password">Temporary password</label><input id="password" type="password" name="password" minlength="10" autocomplete="new-password" required>
<label for="confirm_password">Confirm password</label><input id="confirm_password" type="password" name="confirm_password" minlength="10" autocomplete="new-password" required>
<p class="muted small">Passwords are securely hashed before storage. Share temporary passwords securely and ask users to change them after their first sign-in.</p>
<button type="submit">Create account</button>
</form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
