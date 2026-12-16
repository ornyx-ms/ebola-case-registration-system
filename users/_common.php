<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
if (($_SESSION['role'] ?? '') !== 'System Administrator') {
    http_response_code(403);
    exit('Access denied. Only the System Administrator can manage user accounts.');
}
require_once __DIR__ . '/../config/database.php';

function uh($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function user_csrf_token(): string {
    if (empty($_SESSION['user_csrf_token'])) {
        $_SESSION['user_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['user_csrf_token'];
}
function user_verify_csrf(): void {
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || empty($_SESSION['user_csrf_token']) || !hash_equals($_SESSION['user_csrf_token'], $sent)) {
        http_response_code(400);
        exit('Invalid form token. Return to the page and try again.');
    }
}
function user_audit(PDO $pdo, string $action, int $id, string $details): void {
    try {
        $stmt = $pdo->prepare('INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$_SESSION['user_id'] ?? null, $action, 'users', (string)$id, mb_substr($details, 0, 500)]);
    } catch (PDOException $e) {
        // Audit logging should not expose internal database details to the browser.
    }
}
$allowedRoles = ['Health Officer', 'Contact Tracer', 'System Administrator'];
