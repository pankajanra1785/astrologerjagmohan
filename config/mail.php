<?php
declare(strict_types=1);

/**
 * Email / SMTP configuration.
 * Credentials loaded from environment / .env.
 */

$host = getenv('SMTP_HOST') ?: '';
$port = (int) (getenv('SMTP_PORT') ?: 587);
$user = getenv('SMTP_USER') ?: '';
$pass = getenv('SMTP_PASS') ?: '';
$encryption = getenv('SMTP_ENCRYPTION') ?: 'tls'; // tls | ssl | none
$fromEmail = getenv('MAIL_FROM') ?: (getenv('BUSINESS_EMAIL') ?: 'astrojm.sapra@gmail.com');
$fromName = getenv('MAIL_FROM_NAME') ?: 'Jagmohan Sapra Astrology';
$notifyEmail = getenv('MAIL_NOTIFY') ?: (getenv('BUSINESS_EMAIL') ?: 'astrojm.sapra@gmail.com');

return [
    'smtp_host' => $host,
    'smtp_port' => $port,
    'smtp_user' => $user,
    'smtp_pass' => $pass,
    'smtp_encryption' => $encryption,
    'from_email' => $fromEmail,
    'from_name' => $fromName,
    'notify_email' => $notifyEmail,
    'enabled' => ($host !== '' && $user !== ''),
    'include_birth_details' => filter_var(getenv('MAIL_INCLUDE_BIRTH_DETAILS') ?: 'false', FILTER_VALIDATE_BOOLEAN),
];
