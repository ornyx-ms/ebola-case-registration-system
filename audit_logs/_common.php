<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
if (($_SESSION['role'] ?? '') !== 'System Administrator') {
    http_response_code(403);
    exit('Access denied. Only the System Administrator can view audit logs.');
}
require_once __DIR__ . '/../config/database.php';
function ah($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
