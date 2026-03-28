<?php

declare(strict_types=1);

function database(): \PDO
{
    static $pdo = null;

    if ($pdo instanceof \PDO) {
        return $pdo;
    }

    $localConfig = localDatabaseConfig();

    $host = envValue('DB_HOST', $localConfig['host'] ?? '127.0.0.1');
    $port = envValue('DB_PORT', $localConfig['port'] ?? '3306');
    $name = envValue('DB_NAME', $localConfig['name'] ?? 'developer_portfolio');
    $user = envValue('DB_USER', $localConfig['user'] ?? 'root');
    $pass = envValue('DB_PASS', $localConfig['pass'] ?? '');

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $host,
        $port,
        $name
    );

    $options = [
        \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
        \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
        \PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new \PDO($dsn, $user, $pass, $options);
    } catch (\PDOException $exception) {
        throw new \RuntimeException(
            'Database connection failed. Check config/database.php or your DB_* environment values.',
            0,
            $exception
        );
    }

    return $pdo;
}

function envValue(string $key, string $default = ''): string
{
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

    if ($value === false || $value === null || $value === '') {
        return $default;
    }

    return (string) $value;
}

function localDatabaseConfig(): array
{
    static $config = null;

    if (is_array($config)) {
        return $config;
    }

    $path = __DIR__ . '/database.local.php';

    if (!is_file($path)) {
        $config = [];
        return $config;
    }

    $loaded = require $path;
    $config = is_array($loaded) ? $loaded : [];

    return $config;
}
