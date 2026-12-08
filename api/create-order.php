<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once ROOT_PATH . '/lib/RazorpayClient.php';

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
    json_response(['ok' => false, 'error' => 'Invalid security token. Refresh the page and try again.'], 403);
}

$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
if (!rate_limit('order:' . $ip, 15, 600)) {
    json_response(['ok' => false, 'error' => 'Too many payment attempts. Please wait and try again.'], 429);
}

$slug = sanitize_string($input['service_slug'] ?? '', 80);
$resolved = resolve_fee_for_slug($slug);
if (!$resolved) {
    json_response(['ok' => false, 'error' => 'Invalid service selected.'], 422);
}

$name = sanitize_string($input['full_name'] ?? '', 120);
$email = sanitize_string($input['email'] ?? '', 160);
$mobile = sanitize_phone($input['mobile'] ?? '');
$whatsapp = sanitize_phone($input['whatsapp_number'] ?? '');
$city = sanitize_string($input['city'] ?? '', 80);
$country = sanitize_string($input['country'] ?? '', 80);
$method = sanitize_string($input['consultation_method'] ?? 'either', 40);
$preferredDate = sanitize_string($input['preferred_date'] ?? '', 20);
$preferredTime = sanitize_string($input['preferred_time'] ?? '', 20);

if ($name === '' || !is_valid_email($email) || !is_valid_phone($mobile)) {
    json_response(['ok' => false, 'error' => 'Please provide a valid name, email, and mobile number.'], 422);
}

if (empty($input['accept_privacy']) || empty($input['accept_terms'])) {
    json_response(['ok' => false, 'error' => 'Please accept the Privacy Policy and Terms to continue.'], 422);
}

// Collect astrology details privately (not sent to Razorpay notes)
$astrology = [
    'fields' => $resolved['service']['fields'] ?? [],
    'dob' => sanitize_string($input['dob'] ?? '', 20),
    'tob' => sanitize_string($input['tob'] ?? '', 20),
    'pob' => sanitize_string($input['pob'] ?? '', 160),
    'birth_time_accuracy' => sanitize_string($input['birth_time_accuracy'] ?? '', 20),
    'main_question' => sanitize_string($input['main_question'] ?? '', 2000),
    'person1' => [
        'name' => sanitize_string($input['p1_name'] ?? '', 120),
        'dob' => sanitize_string($input['p1_dob'] ?? '', 20),
        'tob' => sanitize_string($input['p1_tob'] ?? '', 20),
        'pob' => sanitize_string($input['p1_pob'] ?? '', 160),
        'accuracy' => sanitize_string($input['p1_accuracy'] ?? '', 20),
    ],
    'person2' => [
        'name' => sanitize_string($input['p2_name'] ?? '', 120),
        'dob' => sanitize_string($input['p2_dob'] ?? '', 20),
        'tob' => sanitize_string($input['p2_tob'] ?? '', 20),
        'pob' => sanitize_string($input['p2_pob'] ?? '', 160),
        'accuracy' => sanitize_string($input['p2_accuracy'] ?? '', 20),
    ],
    'matching_notes' => sanitize_string($input['matching_notes'] ?? '', 2000),
    'property_location' => sanitize_string($input['property_location'] ?? '', 200),
    'vastu_notes' => sanitize_string($input['vastu_notes'] ?? '', 2000),
    'prashna_question' => sanitize_string($input['prashna_question'] ?? '', 2000),
    'prashna_dob' => sanitize_string($input['prashna_dob'] ?? '', 20),
    'general_notes' => sanitize_string($input['general_notes'] ?? '', 2000),
];

$ref = sanitize_string($input['booking_reference'] ?? '', 40);
if ($ref === '' || !preg_match('/^JM[A-Z0-9]+$/', $ref)) {
    $ref = generate_booking_ref();
}

$existing = load_booking($ref);
if ($existing && ($existing['payment_status'] ?? '') === 'paid') {
    json_response(['ok' => false, 'error' => 'This booking is already paid. Use a new booking if you need another consultation.'], 409);
}

$amountInr = (int) $resolved['amount_inr'];
$amountPaise = (int) $resolved['amount_paise'];

$booking = [
    'reference' => $ref,
    'service_slug' => $slug,
    'service_name' => $resolved['service']['name'] ?? $slug,
    'amount_inr' => $amountInr,
    'amount_paise' => $amountPaise,
    'currency' => 'INR',
    'payment_status' => 'initiated',
    'customer' => [
        'name' => $name,
        'email' => $email,
        'phone' => $mobile,
        'whatsapp' => $whatsapp !== '' ? $whatsapp : $mobile,
        'city' => $city,
        'country' => $country,
        'consultation_method' => $method,
        'preferred_date' => $preferredDate,
        'preferred_time' => $preferredTime,
    ],
    'astrology' => $astrology,
    'consent' => [
        'privacy' => true,
        'terms' => true,
        'at' => date('c'),
    ],
    'razorpay_order_id' => $existing['razorpay_order_id'] ?? null,
    'emails_sent' => false,
];

$client = new RazorpayClient(razorpay_config());
if (!$client->isConfigured()) {
    save_booking($booking);
    json_response([
        'ok' => false,
        'error' => 'Online payment is not configured yet. Please contact the astrologer on WhatsApp to complete booking, or add Razorpay test keys to .env.',
        'booking_reference' => $ref,
        'amount_inr' => $amountInr,
    ], 503);
}

$result = $client->createOrder(
    $amountPaise,
    'INR',
    $ref,
    [
        'booking_ref' => $ref,
        'service_slug' => $slug,
        'customer_name' => $name,
    ]
);

if (!$result['ok']) {
    $booking['payment_status'] = 'order_failed';
    save_booking($booking);
    json_response([
        'ok' => false,
        'error' => $result['error'] ?? 'Could not create payment order.',
        'booking_reference' => $ref,
    ], 502);
}

$order = $result['data'];
$booking['razorpay_order_id'] = $order['id'] ?? null;
$booking['payment_status'] = 'payment_pending';
save_booking($booking);

// Keep non-sensitive draft in session for retry UX (not birth details)
$_SESSION['booking_draft'] = [
    'reference' => $ref,
    'service_slug' => $slug,
    'full_name' => $name,
    'email' => $email,
    'mobile' => $mobile,
];

json_response([
    'ok' => true,
    'booking_reference' => $ref,
    'amount_inr' => $amountInr,
    'amount_paise' => $amountPaise,
    'currency' => 'INR',
    'order_id' => $order['id'] ?? '',
    'key_id' => $client->getKeyId(),
    'prefill' => [
        'name' => $name,
        'email' => $email,
        'contact' => $mobile,
    ],
    'notes' => [
        'booking_ref' => $ref,
        'service_slug' => $slug,
    ],
]);
