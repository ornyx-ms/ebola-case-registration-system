<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config/database.php';
function h($value): string { return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8'); }
function csrf_token(): string { if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); return $_SESSION['csrf_token']; }
function verify_csrf(): void { $sent=$_POST['csrf_token']??''; if (!is_string($sent)||empty($_SESSION['csrf_token'])||!hash_equals($_SESSION['csrf_token'],$sent)) { http_response_code(400); exit('Invalid form token. Return to the form and try again.'); } }
function require_tracer(): void { if (($_SESSION['role'] ?? '') !== 'Contact Tracer') { http_response_code(403); exit('Access denied. Only a Contact Tracer can create or modify these records.'); } }
function audit_record(PDO $pdo, string $action, string $entity, int $id, string $details): void { try { $s=$pdo->prepare('INSERT INTO audit_logs (user_id, action, entity_type, entity_id, details) VALUES (?, ?, ?, ?, ?)'); $s->execute([$_SESSION['user_id']??null,$action,$entity,(string)$id,mb_substr($details,0,500)]); } catch (PDOException $e) { /* Keep the workflow available if local audit constraints differ. */ } }
function valid_date(string $v): bool { $d=DateTime::createFromFormat('!Y-m-d',$v); return $d && $d->format('Y-m-d')===$v; }
$sexOptions=['Female','Male','Unknown','Not recorded'];
