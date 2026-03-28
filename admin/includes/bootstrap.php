<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/database.php';

if (!defined('APP_BASE_URL')) {
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $adminPosition = strpos($scriptName, '/admin/');

    if ($adminPosition !== false) {
        $baseUrl = substr($scriptName, 0, $adminPosition);
    } else {
        $baseUrl = dirname($scriptName);
    }

    if ($baseUrl === '/' || $baseUrl === '\\') {
        $baseUrl = '';
    }

    define('APP_BASE_URL', rtrim($baseUrl, '/'));
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function appUrl(string $path = ''): string
{
    $normalizedPath = '/' . ltrim($path, '/');

    return APP_BASE_URL . $normalizedPath;
}

function redirectTo(string $path): void
{
    header('Location: ' . appUrl($path));
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;

        return null;
    }

    if (!isset($_SESSION['_flash'][$key])) {
        return null;
    }

    $value = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);

    return is_string($value) ? $value : null;
}

function csrfToken(): string
{
    if (!isset($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    if (!isset($_SESSION['_csrf_token']) || !is_string($_SESSION['_csrf_token'])) {
        return false;
    }

    if ($token === null || $token === '') {
        return false;
    }

    return hash_equals($_SESSION['_csrf_token'], $token);
}
