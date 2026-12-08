<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once ROOT_PATH . '/lib/RazorpayClient.php';
require_once ROOT_PATH . '/lib/Mailer.php';

/**
 * Razorpay webhook endpoint.
 * Configure the webhook URL in Razorpay Dashboard to point here.
 * Validates X-Razorpay-Signature before trusting any event.
 */

$raw = (string) file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';
$config = razorpay_config();
$webhookSecret = (string) ($config['webhook_secret'] ?? '');

$client = new RazorpayClient($config);

if ($webhookSecret === '') {
    log_event('webhook_rejected', ['reason' => 'webhook_secret_not_configured']);
    http_response_code(503);
    header('Content-Type: application/json');
    echo json_encode(['ok' => false, 'error' => 'Webhook not configured']);
    exit;
}

if (!$client->verifyWebhookSignature($raw, $signature, $webhookSecret)) {
    log_event('webhook_signature_invalid', []);
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['ok' => false, 'error' => 'Invalid signature']);
    exit;
}

$event = json_decode($raw, true);
if (!is_array($event)) {
    http_response_code(400);
    exit;
}

$eventType = $event['event'] ?? '';
$paymentEntity = $event['payload']['payment']['entity'] ?? null;

if ($eventType === 'payment.captured' && is_array($paymentEntity)) {
    $paymentId = (string) ($paymentEntity['id'] ?? '');
    $orderId = (string) ($paymentEntity['order_id'] ?? '');
    $amount = (int) ($paymentEntity['amount'] ?? 0);

    $existing = $paymentId !== '' ? find_booking_by_payment_id($paymentId) : null;
    if ($existing && ($existing['payment_status'] ?? '') === 'paid') {
        // Idempotent acknowledgement
        http_response_code(200);
        echo json_encode(['ok' => true, 'duplicate' => true]);
        exit;
    }

    $booking = $orderId !== '' ? find_booking_by_order_id($orderId) : null;
    if ($booking) {
        // Optional amount check against stored paise
        if (!empty($booking['amount_paise']) && $amount > 0 && (int) $booking['amount_paise'] !== $amount) {
            log_event('webhook_amount_mismatch', [
                'reference' => $booking['reference'] ?? '',
                'expected' => $booking['amount_paise'],
                'got' => $amount,
            ]);
        }

        if (($booking['payment_status'] ?? '') !== 'paid') {
            $booking['payment_status'] = 'paid';
            $booking['razorpay_payment_id'] = $paymentId;
            $booking['paid_via'] = 'webhook';
            $booking['paid_at'] = date('c');
            save_booking($booking);

            if (empty($booking['emails_sent'])) {
                $emailResults = send_booking_emails($booking);
                $booking['emails_sent'] = !empty($emailResults['business']['ok']) || !empty($emailResults['customer']['ok']);
                save_booking($booking);
            }
            log_event('webhook_payment_captured', [
                'reference' => $booking['reference'] ?? '',
                'payment_id' => $paymentId,
            ]);
        }
    } else {
        log_event('webhook_booking_not_found', ['order_id' => $orderId, 'payment_id' => $paymentId]);
    }
}

if ($eventType === 'payment.failed' && is_array($paymentEntity)) {
    $orderId = (string) ($paymentEntity['order_id'] ?? '');
    $booking = $orderId !== '' ? find_booking_by_order_id($orderId) : null;
    if ($booking && ($booking['payment_status'] ?? '') !== 'paid') {
        $booking['payment_status'] = 'failed';
        $booking['last_payment_error'] = sanitize_string($paymentEntity['error_description'] ?? 'failed', 200);
        save_booking($booking);
        log_event('webhook_payment_failed', ['reference' => $booking['reference'] ?? '']);
    }
}

http_response_code(200);
header('Content-Type: application/json');
echo json_encode(['ok' => true]);
