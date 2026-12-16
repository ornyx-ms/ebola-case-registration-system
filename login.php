
<?php
require_once __DIR__ . "/config/database.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare("
        SELECT user_id, full_name, email, password_hash, role, is_active, status
        FROM users
        WHERE email = ?
        LIMIT 1
    ");

    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (
        $user &&
        (int)$user["is_active"] === 1 &&
        $user["status"] === "active" &&
        password_verify($password, $user["password_hash"])
    ) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = (int)$user["user_id"];
        $_SESSION["full_name"] = $user["full_name"];
        $_SESSION["role"] = $user["role"];

        // Record login in the audit log when the table is available.
        try {
            $log = $pdo->prepare("
                INSERT INTO audit_logs
                (user_id, action, entity_type, entity_id, details)
                VALUES (?, 'LOGIN', 'users', ?, 'User logged in')
            ");

            $log->execute([
                $user["user_id"],
                (string)$user["user_id"]
            ]);
        } catch (PDOException $e) {
            // Login can still proceed if audit logging needs adjustment.
        }

        header("Location: dashboard.php");
        exit;

    } else {
        $error = "Email or password is incorrect, or this account is inactive.";
    }
}

$page_title = "Login";
require __DIR__ . "/includes/header.php";
?>

<section class="panel narrow login-panel">
    <div class="login-emblem" aria-hidden="true"><span class="brand-mark"><span></span><span></span><span></span></span></div>
    <p class="eyebrow login-eyebrow">SECURE ACCESS</p>

    <h1>Sign in</h1>

    <p class="muted">
        Access the Ebola Surveillance Information System.
    </p>

    <?php if ($error): ?>
        <div class="notice error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="post">

        <label for="email">Email address</label>
        <input
            id="email"
            type="email"
            name="email"
            required
        >

        <label for="password">Password</label>
        <input
            id="password"
            type="password"
            name="password"
            required
        >

        <button class="login-submit" type="submit">Sign in to workspace <span aria-hidden="true">→</span></button>

    </form>

</section>

<?php require __DIR__ . "/includes/footer.php"; ?>
