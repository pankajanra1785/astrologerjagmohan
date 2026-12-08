<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

/**
 * Success page displays status after server-side verification.
 * A redirect here alone is NEVER proof of payment.
 */
$ref = sanitize_string($_GET['ref'] ?? '', 40);
$verified = !empty($_SESSION['paid_bookings'][$ref]);
$booking = $ref !== '' ? load_booking($ref) : null;

$seo = [
    'title' => 'Payment Status | Jagmohan Sapra',
    'description' => 'Booking payment status for your astrology consultation.',
    'path' => 'payment-success',
    'noindex' => true,
];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--compact">
    <div class="container">
        <h1>Payment Status</h1>
    </div>
</section>

<section class="section">
    <div class="container narrow">
        <?php if ($booking && (($booking['payment_status'] ?? '') === 'paid') && $verified): ?>
            <div class="status-card status-card--success card">
                <h2>Payment verified — booking received</h2>
                <p>Thank you. Your payment has been verified on the server and your booking reference is ready.</p>
                <?php
                $summary = $booking;
                require __DIR__ . '/includes/booking-summary.php';
                ?>
                <p>Consultation schedule and delivery method will be confirmed through phone, email, or WhatsApp using the contact details you provided.</p>
                <div class="hero__actions">
                    <a class="btn btn-gold" href="<?= e(whatsapp_url('Hello Jagmohan Sapra Ji, my booking reference is ' . $ref . '. I have completed payment for my consultation.')) ?>" target="_blank" rel="noopener noreferrer">Message on WhatsApp</a>
                    <a class="btn btn-outline-gold" href="<?= e(url('index.php')) ?>">Return Home</a>
                </div>
            </div>
        <?php elseif ($booking && (($booking['payment_status'] ?? '') === 'paid')): ?>
            <div class="status-card status-card--success card">
                <h2>Payment recorded</h2>
                <p>Our records show this booking as paid. If you just completed checkout, you may refresh once. Keep your booking reference for follow-up.</p>
                <?php $summary = $booking; require __DIR__ . '/includes/booking-summary.php'; ?>
            </div>
        <?php elseif ($ref !== ''): ?>
            <div class="status-card status-card--warn card">
                <h2>Payment not verified yet</h2>
                <p>We could not confirm a verified payment for reference <strong><?= e($ref) ?></strong> from this browser session. If you completed payment, please wait a moment or contact us with your Razorpay payment ID and booking reference. Do not assume payment succeeded based only on this page URL.</p>
                <a class="btn btn-gold" href="<?= e(url('contact.php')) ?>">Contact Us</a>
            </div>
        <?php else: ?>
            <div class="status-card card">
                <h2>No booking reference provided</h2>
                <p>If you completed a payment, use the link from your confirmation or contact us with your payment details.</p>
                <a class="btn btn-gold" href="<?= e(url('book-consultation.php')) ?>">Book Consultation</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
