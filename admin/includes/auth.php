<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

function adminExists(): bool
{
    $statement = database()->query('SELECT COUNT(*) FROM users');

    return (int) $statement->fetchColumn() > 0;
}

function adminUser(): ?array
{
    if (!isset($_SESSION['admin_user']) || !is_array($_SESSION['admin_user'])) {
        return null;
    }

    return $_SESSION['admin_user'];
}

function isAdminLoggedIn(): bool
{
    return adminUser() !== null;
}

function requireAdminAuth(): void
{
    if (!isAdminLoggedIn()) {
        flash('error', 'Please log in to continue.');
        redirectTo('/admin/login.php');
    }
}

function requireGuestAdmin(): void
{
    if (isAdminLoggedIn()) {
        redirectTo('/admin/index.php');
    }
}

function findAdminByIdentity(string $identity): ?array
{
    $statement = database()->prepare(
        'SELECT id, username, email, password_hash, is_active
         FROM users
         WHERE username = :username OR email = :email
         LIMIT 1'
    );

    $statement->execute([
        'username' => $identity,
        'email' => $identity,
    ]);

    $user = $statement->fetch();

    return is_array($user) ? $user : null;
}

function loginAdminUser(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['admin_user'] = [
        'id' => (int) $user['id'],
        'username' => (string) $user['username'],
        'email' => isset($user['email']) ? (string) $user['email'] : null,
    ];
}

function attemptAdminLogin(string $identity, string $password): bool
{
    $user = findAdminByIdentity($identity);

    if ($user === null || (int) $user['is_active'] !== 1) {
        return false;
    }

    if (!password_verify($password, (string) $user['password_hash'])) {
        return false;
    }

    loginAdminUser($user);

    return true;
}

function logoutAdminUser(): void
{
    unset($_SESSION['admin_user']);
    session_regenerate_id(true);
}

function createAdminUser(string $username, string $email, string $password): array
{
    $statement = database()->prepare(
        'INSERT INTO users (username, email, password_hash)
         VALUES (:username, :email, :password_hash)'
    );

    $statement->execute([
        'username' => $username,
        'email' => $email !== '' ? $email : null,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);

    return [
        'id' => (int) database()->lastInsertId(),
        'username' => $username,
        'email' => $email !== '' ? $email : null,
    ];
}
