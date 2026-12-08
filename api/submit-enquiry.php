<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once ROOT_PATH . '/lib/Mailer.php';

/**
 * JSON enquiry endpoint (optional alternative to contact.php form POST).
 */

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

if (!rate_limit('enquiry_api:' . ($_SERVER['REMOTE_ADDR'] ?? 'x'), 5, 600)) {
    json_response(['ok' => false, 'error' => 'Too many requests.'], 429);
}

if (sanitize_string($input['website'] ?? '', 100) !== '') {
    json_response(['ok' => true, 'message' => 'Received.']);
}

$name = sanitize_string($input['name'] ?? '', 120);
$email = sanitize_string($input['email'] ?? '', 160);
$phone = sanitize_phone($input['phone'] ?? '');
$message = sanitize_string($input['message'] ?? '', 2000);

if ($name === '' || !is_valid_email($email) || !is_valid_phone($phone) || $message === '') {
    json_response(['ok' => false, 'error' => 'Invalid enquiry fields.'], 422);
}

$mailer = new Mailer(mail_config());
$html = '<h2>Website enquiry</h2>'
    . '<p><strong>Name:</strong> ' . e($name) . '</p>'
    . '<p><strong>Email:</strong> ' . e($email) . '</p>'
    . '<p><strong>Phone:</strong> ' . e($phone) . '</p>'
    . '<p>' . nl2br(e($message)) . '</p>';

$result = $mailer->send(site()['email'], 'Enquiry from ' . $name, $html);

$ref = 'ENQ' . date('ymdHis');
save_booking([
    'reference' => $ref,
    'type' => 'enquiry',
    'payment_status' => 'n/a',
    'customer' => compact('name', 'email', 'phone'),
    'message' => $message,
    'service_name' => 'Contact enquiry',
    'amount_inr' => 0,
]);

json_response([
    'ok' => true,
    'email_sent' => !empty($result['ok']),
    'reference' => $ref,
    'message' => !empty($result['ok'])
        ? 'Enquiry sent successfully.'
        : 'Enquiry recorded. Email may be unavailable — please also use WhatsApp.',
]);
