<?php

declare(strict_types=1);

function contactConfig(): array
{
    static $config = null;

    if (is_array($config)) {
        return $config;
    }

    $localPath = __DIR__ . '/contact.local.php';
    $localConfig = [];

    if (is_file($localPath)) {
        $loaded = require $localPath;
        $localConfig = is_array($loaded) ? $loaded : [];
    }

    $toEmail = contactEnvValue('CONTACT_TO_EMAIL', $localConfig['to_email'] ?? 'hello@ddnayanajith.online');
    $fromEmail = contactEnvValue('CONTACT_FROM_EMAIL', $localConfig['from_email'] ?? $toEmail);
    $fromName = contactEnvValue('CONTACT_FROM_NAME', $localConfig['from_name'] ?? 'Portfolio Website');

    $config = [
        'to_email' => $toEmail,
        'from_email' => $fromEmail,
        'from_name' => $fromName,
    ];

    return $config;
}

function contactEnvValue(string $key, string $default = ''): string
{
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

    if ($value === false || $value === null || $value === '') {
        return $default;
    }

    return (string) $value;
}
