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
    $smtpHost = contactEnvValue('CONTACT_SMTP_HOST', $localConfig['smtp_host'] ?? '');
    $smtpPort = (int) contactEnvValue('CONTACT_SMTP_PORT', (string) ($localConfig['smtp_port'] ?? '465'));
    $smtpSecure = strtolower(contactEnvValue('CONTACT_SMTP_SECURE', $localConfig['smtp_secure'] ?? 'ssl'));
    $smtpUsername = contactEnvValue('CONTACT_SMTP_USERNAME', $localConfig['smtp_username'] ?? '');
    $smtpPassword = contactEnvValue('CONTACT_SMTP_PASSWORD', $localConfig['smtp_password'] ?? '');

    $config = [
        'to_email' => $toEmail,
        'from_email' => $fromEmail,
        'from_name' => $fromName,
        'smtp_host' => $smtpHost,
        'smtp_port' => $smtpPort,
        'smtp_secure' => $smtpSecure,
        'smtp_username' => $smtpUsername,
        'smtp_password' => $smtpPassword,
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

function sendContactMessage(
    array $settings,
    string $replyToEmail,
    string $replyToName,
    string $subject,
    string $plainTextBody
): bool {
    $smtpHost = trim((string) ($settings['smtp_host'] ?? ''));
    $smtpUsername = trim((string) ($settings['smtp_username'] ?? ''));
    $smtpPassword = (string) ($settings['smtp_password'] ?? '');

    if ($smtpHost !== '' && $smtpUsername !== '' && $smtpPassword !== '') {
        return sendContactMessageViaSmtp($settings, $replyToEmail, $replyToName, $subject, $plainTextBody);
    }

    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . ($settings['from_name'] ?? 'Portfolio Website') . ' <' . ($settings['from_email'] ?? $replyToEmail) . '>',
        'Reply-To: ' . $replyToEmail,
        'X-Mailer: PHP/' . PHP_VERSION,
    ];

    return @mail(
        (string) ($settings['to_email'] ?? $replyToEmail),
        $subject,
        $plainTextBody,
        implode("\r\n", $headers)
    );
}

function sendContactMessageViaSmtp(
    array $settings,
    string $replyToEmail,
    string $replyToName,
    string $subject,
    string $plainTextBody
): bool {
    $host = (string) $settings['smtp_host'];
    $port = (int) ($settings['smtp_port'] ?? 465);
    $secure = strtolower((string) ($settings['smtp_secure'] ?? 'ssl'));
    $username = (string) $settings['smtp_username'];
    $password = (string) $settings['smtp_password'];
    $fromEmail = (string) ($settings['from_email'] ?? $username);
    $fromName = (string) ($settings['from_name'] ?? 'Portfolio Website');
    $toEmail = (string) ($settings['to_email'] ?? $fromEmail);

    $transport = $secure === 'tls' ? 'tcp' : 'ssl';
    $remoteSocket = sprintf('%s://%s:%d', $transport, $host, $port);

    $socket = @stream_socket_client($remoteSocket, $errorNumber, $errorMessage, 20, STREAM_CLIENT_CONNECT);

    if (!is_resource($socket)) {
        return false;
    }

    stream_set_timeout($socket, 20);

    try {
        smtpExpect($socket, 220);
        smtpCommand($socket, 'EHLO ' . contactServerName(), 250);

        if ($secure === 'tls') {
            smtpCommand($socket, 'STARTTLS', 220);

            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new RuntimeException('Unable to start TLS encryption.');
            }

            smtpCommand($socket, 'EHLO ' . contactServerName(), 250);
        }

        smtpCommand($socket, 'AUTH LOGIN', 334);
        smtpCommand($socket, base64_encode($username), 334);
        smtpCommand($socket, base64_encode($password), 235);
        smtpCommand($socket, 'MAIL FROM:<' . $fromEmail . '>', 250);
        smtpCommand($socket, 'RCPT TO:<' . $toEmail . '>', [250, 251]);
        smtpCommand($socket, 'DATA', 354);

        $headers = [
            'Date: ' . date(DATE_RFC2822),
            'From: ' . contactMimeHeader($fromName) . ' <' . $fromEmail . '>',
            'To: <' . $toEmail . '>',
            'Reply-To: ' . contactMimeHeader($replyToName) . ' <' . $replyToEmail . '>',
            'Subject: ' . contactMimeHeader($subject),
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
        ];

        $payload = implode("\r\n", $headers) . "\r\n\r\n" . smtpNormalizeBody($plainTextBody) . "\r\n.";
        fwrite($socket, $payload . "\r\n");
        smtpExpect($socket, 250);
        smtpCommand($socket, 'QUIT', 221);

        return true;
    } catch (\Throwable $exception) {
        return false;
    } finally {
        fclose($socket);
    }
}

function smtpCommand($socket, string $command, int|array $expectedCodes): string
{
    fwrite($socket, $command . "\r\n");
    return smtpExpect($socket, $expectedCodes);
}

function smtpExpect($socket, int|array $expectedCodes): string
{
    $expected = (array) $expectedCodes;
    $response = '';

    while (($line = fgets($socket, 515)) !== false) {
        $response .= $line;

        if (strlen($line) < 4 || $line[3] !== '-') {
            break;
        }
    }

    if ($response === '') {
        throw new RuntimeException('Empty SMTP response.');
    }

    $code = (int) substr($response, 0, 3);

    if (!in_array($code, $expected, true)) {
        throw new RuntimeException('Unexpected SMTP response: ' . trim($response));
    }

    return $response;
}

function smtpNormalizeBody(string $body): string
{
    $normalized = preg_replace("/\r\n|\r|\n/", "\r\n", $body) ?? $body;
    $normalized = preg_replace('/^\./m', '..', $normalized) ?? $normalized;

    return $normalized;
}

function contactMimeHeader(string $value): string
{
    return '=?UTF-8?B?' . base64_encode($value) . '?=';
}

function contactServerName(): string
{
    $serverName = $_SERVER['SERVER_NAME'] ?? 'localhost';
    return preg_replace('/[^A-Za-z0-9.-]/', '', (string) $serverName) ?: 'localhost';
}
