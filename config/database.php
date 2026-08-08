<?php
declare(strict_types=1);

/**
 * PDO connection factory. Set NCRMS_DB_* environment variables in production.
 */
function getDatabaseConnection(): PDO
{
    $host = getenv('NCRMS_DB_HOST') ?: '127.0.0.1';
    $port = getenv('NCRMS_DB_PORT') ?: '3306';
    $name = getenv('NCRMS_DB_NAME') ?: 'ncrms';
    $user = getenv('NCRMS_DB_USER') ?: 'root';
    $password = getenv('NCRMS_DB_PASSWORD') ?: '';
    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

    try {
        return new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $exception) {
        error_log('NCRMS database connection failed: ' . $exception->getMessage());
        throw new RuntimeException('Database connection is currently unavailable.');
    }
}
