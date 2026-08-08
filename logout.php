<?php
declare(strict_types=1); require_once __DIR__ . '/middleware/csrf.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed.'); }
require_csrf(); $user = currentUser(); if ($user) audit_event((int)$user['id'], 'logout'); destroy_session(); start_secure_session(); set_flash('success', 'You have been signed out.'); redirect_to('login.php');
