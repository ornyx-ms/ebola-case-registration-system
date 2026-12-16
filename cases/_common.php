<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/database.php';

function h($value): string { return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8'); }
function can_manage_cases(): bool {
    return ($_SESSION['role'] ?? '') === 'Health Officer';
}
function require_case_manager(): void {
    if (!can_manage_cases()) { http_response_code(403); exit('Access denied. Only a Health Officer can create or modify case records.'); }
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf(): void {
    $sent = $_POST['csrf_token'] ?? '';
    if (!is_string($sent) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $sent)) {
        http_response_code(400); exit('Invalid form token. Please return to the form and try again.');
    }
}
function audit_case_action(PDO $pdo, string $action, int $caseId, string $details): void {
    try {
        $stmt = $pdo->prepare("INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details) VALUES (?, ?, 'cases', ?, ?)");
        $stmt->execute([$_SESSION['user_id'] ?? null, $action, (string)$caseId, mb_substr($details, 0, 500)]);
    } catch (PDOException $e) { /* Audit logging is optional if the local audit table differs. */ }
}
$caseStatuses = ['Suspected', 'Probable', 'Confirmed', 'Discarded'];
$sexOptions = ['Female', 'Male', 'Unknown', 'Not recorded'];
