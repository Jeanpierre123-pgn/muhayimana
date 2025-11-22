<?php

$appConfig = require __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    global $appConfig;
    $dbConfig = $appConfig['db'] ?? [];

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $dbConfig['host'] ?? '127.0.0.1',
        $dbConfig['port'] ?? '3306',
        $dbConfig['name'] ?? 'instalite',
        $dbConfig['charset'] ?? 'utf8mb4'
    );

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO(
            $dsn,
            $dbConfig['user'] ?? 'root',
            $dbConfig['pass'] ?? '',
            $options
        );
    } catch (PDOException $exception) {
        $isUnknownDb = isset($exception->errorInfo[1]) && (int) $exception->errorInfo[1] === 1049;
        if (!$isUnknownDb) {
            throw $exception;
        }

        $pdo = bootstrap_database($dbConfig, $options);
    }

    ensure_schema($pdo, $dbConfig);

    return $pdo;
}

function bootstrap_database(array $dbConfig, array $options): PDO
{
    $serverDsn = sprintf(
        'mysql:host=%s;port=%s;charset=%s',
        $dbConfig['host'] ?? '127.0.0.1',
        $dbConfig['port'] ?? '3306',
        $dbConfig['charset'] ?? 'utf8mb4'
    );

    $pdo = new PDO(
        $serverDsn,
        $dbConfig['user'] ?? 'root',
        $dbConfig['pass'] ?? '',
        $options
    );

    $dbName = sanitize_identifier($dbConfig['name'] ?? 'instalite');
    $charset = $dbConfig['charset'] ?? 'utf8mb4';
    $collation = $dbConfig['collation'] ?? 'utf8mb4_unicode_ci';

    $pdo->exec(sprintf('CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET %s COLLATE %s', $dbName, $charset, $collation));
    $pdo->exec(sprintf('USE `%s`', $dbName));

    return $pdo;
}

function ensure_schema(PDO $pdo, array $dbConfig): void
{
    $pdo->exec('
        CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(120) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ');

    $pdo->exec('
        CREATE TABLE IF NOT EXISTS posts (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            user_id INT UNSIGNED NULL,
            title VARCHAR(180) NOT NULL,
            caption TEXT NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME NULL DEFAULT NULL,
            CONSTRAINT fk_posts_user FOREIGN KEY (user_id)
                REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ');
}

function sanitize_identifier(string $value): string
{
    $sanitized = preg_replace('/[^a-zA-Z0-9_]/', '', $value);
    return $sanitized !== '' ? $sanitized : 'instalite';
}

