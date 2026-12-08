<?php
declare(strict_types=1);

/**
 * Razorpay configuration.
 * Secrets are loaded from environment / .env — never hardcode live secrets here.
 */

$keyId = getenv('RAZORPAY_KEY_ID') ?: '';
$keySecret = getenv('RAZORPAY_KEY_SECRET') ?: '';
$webhookSecret = getenv('RAZORPAY_WEBHOOK_SECRET') ?: '';
$mode = getenv('RAZORPAY_MODE') ?: 'test'; // test | live

return [
    'key_id' => $keyId,
    'key_secret' => $keySecret,
    'webhook_secret' => $webhookSecret,
    'mode' => $mode,
    'api_base' => 'https://api.razorpay.com/v1',
    'currency' => 'INR',
    'enabled' => ($keyId !== '' && $keySecret !== ''),
];
