<?php
declare(strict_types=1);
/** CLI-only development helper. Delete or protect this file before production deployment. */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../config/database.php';

$email = trim((string)readline('Administrator email: '));
$name = trim((string)readline('Administrator full name: '));
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $name === '') exit("A valid email and full name are required.\n");
fwrite(STDOUT, 'Administrator password (min. 10 chars; input visible): ');
$password = trim((string)fgets(STDIN));
if (strlen($password) < 10 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) exit("Use at least 10 characters containing letters and a number.\n");
try {
    $pdo = getDatabaseConnection();
    $existingAdmin = $pdo->prepare('SELECT id FROM users WHERE role_id = (SELECT id FROM roles WHERE name = ?) LIMIT 1'); $existingAdmin->execute(['Administrator']); $exists = $existingAdmin->fetch();
    if ($exists) exit("An administrator already exists; no account was created.\n");
    $role = $pdo->prepare('SELECT id FROM roles WHERE name = ? LIMIT 1'); $role->execute(['Administrator']); $roleId = $role->fetchColumn();
    if (!$roleId) exit("Administrator role is missing. Import database.sql first.\n");
    $insert = $pdo->prepare('INSERT INTO users (role_id, full_name, email, phone, password_hash, state, lga, status) VALUES (?, ?, ?, ?, ?, ?, ?, ? )');
    $insert->execute([$roleId, $name, strtolower($email), 'Not set', password_hash($password, PASSWORD_DEFAULT), 'Not set', 'Not set', 'active']);
    echo "Administrator created. Remove or protect this script before production.\n";
} catch (Throwable $exception) { error_log($exception->getMessage()); exit("Account creation failed. Check your database configuration.\n"); }
