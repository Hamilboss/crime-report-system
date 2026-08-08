<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

const NCRMS_SESSION_TIMEOUT = 1800;

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['SERVER_PORT'] ?? '') === '443');
    session_name('ncrms_session');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function e(string|null $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect_to(string $path): void { header('Location: ' . app_url($path), true, 302); exit; }
function set_flash(string $type, string $message): void { start_secure_session(); $_SESSION['flash'] = ['type' => $type, 'message' => $message]; }
function consume_flash(): ?array { start_secure_session(); $flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $flash; }
function isLoggedIn(): bool { start_secure_session(); return isset($_SESSION['user']['id']); }
function currentUser(): ?array { start_secure_session(); return $_SESSION['user'] ?? null; }

function destroy_session(): void
{
    start_secure_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) { $params = session_get_cookie_params(); setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool)$params['secure'], (bool)$params['httponly']); }
    session_destroy();
}

function audit_event(?int $userId, string $action, string $entityType = 'user', ?int $entityId = null): void
{
    try { $stmt = getDatabaseConnection()->prepare('INSERT INTO audit_logs (user_id, action, entity_type, entity_id, ip_address) VALUES (?, ?, ?, ?, ?)'); $stmt->execute([$userId, $action, $entityType, $entityId, $_SERVER['REMOTE_ADDR'] ?? null]); } catch (Throwable) { error_log('NCRMS audit log write failed.'); }
}

function requireLogin(): array
{
    start_secure_session();
    $user = currentUser();
    if (!$user || (time() - (int)($_SESSION['last_activity'] ?? 0)) > NCRMS_SESSION_TIMEOUT) { if ($user) audit_event((int)$user['id'], 'session_expired'); destroy_session(); set_flash('warning', 'Your session has expired. Please sign in again.'); redirect_to('login.php'); }
    try { $stmt = getDatabaseConnection()->prepare('SELECT id, role_id, full_name, status, session_version FROM users WHERE id = ? LIMIT 1'); $stmt->execute([(int)$user['id']]); $record = $stmt->fetch(); } catch (Throwable) { destroy_session(); set_flash('danger', 'Your session could not be verified.'); redirect_to('login.php'); }
    if (!$record || $record['status'] !== 'active' || (int)$record['session_version'] !== (int)$user['session_version']) { if ($user) audit_event((int)$user['id'], 'session_invalidated'); destroy_session(); set_flash('warning', 'Please sign in again.'); redirect_to('login.php'); }
    $_SESSION['last_activity'] = time();
    return $user;
}

function requireRole(string $role): array
{
    $user = requireLogin();
    if (($user['role'] ?? '') !== $role) { http_response_code(403); require __DIR__ . '/../403.php'; exit; }
    return $user;
}
