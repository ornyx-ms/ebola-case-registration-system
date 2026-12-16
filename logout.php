<?php
require_once __DIR__ . "/config/database.php";
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION["user_id"])) {
    try {
        $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details) VALUES (?, 'LOGOUT', 'users', ?, 'User logged out')");
        $stmt->execute([$_SESSION["user_id"], (string)$_SESSION["user_id"]]);
    } catch (PDOException $e) {
        // Do not expose database details during sign-out.
    }
}
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
}
session_destroy();
header("Location: login.php");
exit;
