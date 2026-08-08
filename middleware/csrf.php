<?php
declare(strict_types=1);
require_once __DIR__ . '/auth.php';

function csrf_token(): string
{
    start_secure_session();
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function verify_csrf_token(?string $token): bool
{
    start_secure_session();
    return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
function require_csrf(): void
{
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) { http_response_code(400); exit('Invalid request token. Please return to the form and try again.'); }
}
