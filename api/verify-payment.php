<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once ROOT_PATH . '/lib/RazorpayClient.php';
require_once ROOT_PATH . '/lib/Mailer.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'error' => 'Method not allowed'], 405);
}

$raw = file_get_contents('php://input');
$input = json_decode((string) $raw, true);
if (!is_array($input)) {
    $input = $_POST;
}

if (!verify_csrf($input['csrf_token'] ?? null)) {
    json_response(['ok' => false, 'error' => 'Invalid security token.'], 403);
}

$orderId = sanitize_string($input['razorpay_order_id'] ?? '', 40);
$paymentId = sanitize_string($input['razorpay_payment_id'] ?? '', 40);
$signature = sanitize_string($input['razorpay_signature'] ?? '', 128);
$ref = sanitize_string($input['booking_reference'] ?? '', 40);

if ($orderId === '' || $paymentId === '' || $signature === '') {
    json_response(['ok' => false, 'error' => 'Missing payment verification data.'], 422);
}

$client = new RazorpayClient(razorpay_config());
if (!$client->isConfigured()) {
    json_response(['ok' => false, 'error' => 'Payment verification is unavailable.'], 503);
}

if (!$client->verifyPaymentSignature($orderId, $paymentId, $signature)) {
    log_event('payment_signature_failed', ['order_id' => $orderId, 'payment_id' => $paymentId]);
    json_response(['ok' => false, 'error' => 'Payment signature verification failed.'], 400);
}

// Idempotency: if this payment already confirmed a booking, return success
$byPayment = find_booking_by_payment_id($paymentId);
if ($byPayment && ($byPayment['payment_status'] ?? '') === 'paid') {
    $_SESSION['paid_bookings'][$byPayment['reference']] = true;
    json_response([
        'ok' => true,
        'already_verified' => true,
        'booking_reference' => $byPayment['reference'],
        'redirect' => url('payment-success.php?ref=' . rawurlencode($byPayment['reference'])),
    ]);
}

$booking = null;
if ($ref !== '') {
    $booking = load_booking($ref);
}
if (!$booking) {
    $booking = find_booking_by_order_id($orderId);
}
if (!$booking) {
    json_response(['ok' => false, 'error' => 'Booking record not found for this payment.'], 404);
}

if (($booking['razorpay_order_id'] ?? '') !== $orderId) {
    json_response(['ok' => false, 'error' => 'Order mismatch for this booking.'], 400);
}

// Already paid (idempotent)
if (($booking['payment_status'] ?? '') === 'paid') {
    $_SESSION['paid_bookings'][$booking['reference']] = true;
    json_response([
        'ok' => true,
        'already_verified' => true,
        'booking_reference' => $booking['reference'],
        'redirect' => url('payment-success.php?ref=' . rawurlencode($booking['reference'])),
    ]);
}

$booking['payment_status'] = 'paid';
$booking['razorpay_payment_id'] = $paymentId;
$booking['razorpay_signature_verified'] = true;
$booking['paid_at'] = date('c');
save_booking($booking);

$_SESSION['paid_bookings'][$booking['reference']] = true;
unset($_SESSION['booking_draft']);

$emailResults = ['business' => ['ok' => false], 'customer' => ['ok' => false]];
if (empty($booking['emails_sent'])) {
    $emailResults = send_booking_emails($booking);
    $booking['emails_sent'] = !empty($emailResults['business']['ok']) || !empty($emailResults['customer']['ok']);
    $booking['email_meta'] = [
        'business_ok' => !empty($emailResults['business']['ok']),
        'customer_ok' => !empty($emailResults['customer']['ok']),
    ];
    save_booking($booking);
}

log_event('payment_verified', [
    'reference' => $booking['reference'],
    'payment_id' => $paymentId,
    'order_id' => $orderId,
    'amount_inr' => $booking['amount_inr'] ?? null,
]);

json_response([
    'ok' => true,
    'booking_reference' => $booking['reference'],
    'payment_status' => 'paid',
    'email' => $emailResults,
    'redirect' => url('payment-success.php?ref=' . rawurlencode($booking['reference'])),
]);
