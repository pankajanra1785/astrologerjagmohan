<?php
declare(strict_types=1);

$seo = [
    'title' => 'Privacy Policy | Jagmohan Sapra Astrology',
    'description' => 'Privacy Policy for astrology consultation bookings with Jagmohan Sapra. How personal and birth details are handled.',
    'path' => 'privacy-policy',
];

require __DIR__ . '/includes/header.php';
$site = site();
?>

<section class="page-hero page-hero--compact">
    <div class="container">
        <h1>Privacy Policy</h1>
        <p class="page-hero__lead">Last updated: <?= e(date('F j, Y')) ?>. Please review before launch and adjust with legal counsel if needed.</p>
    </div>
</section>

<section class="section">
    <div class="container prose narrow">
        <p>This Privacy Policy describes how <?= e($site['brand'] ?? 'Jagmohan Sapra') ?> (“we”, “us”) collects and uses information when you use this website and book consultations.</p>

        <h2>Information we collect</h2>
        <ul>
            <li>Contact details you submit (name, phone, email, WhatsApp number, city/country).</li>
            <li>Booking preferences (consultation method, preferred date/time).</li>
            <li>Astrology-related details you choose to provide (for example birth date, time, place, or matching details).</li>
            <li>Payment-related identifiers returned by Razorpay after checkout (such as order ID and payment ID). We do not store full card numbers on this website.</li>
            <li>Basic technical data such as IP address for security and rate limiting.</li>
        </ul>

        <h2>How we use information</h2>
        <ul>
            <li>To process bookings and communicate about consultations.</li>
            <li>To verify payments and prevent fraud or duplicate confirmations.</li>
            <li>To respond to enquiries submitted through contact forms or WhatsApp.</li>
            <li>To improve website security and reliability.</li>
        </ul>

        <h2>Sharing</h2>
        <p>We use Razorpay to process payments. Payment data is handled according to Razorpay’s policies. We do not sell your personal information. Birth details are not placed in public URLs, WhatsApp prefilled messages by default, or payment note fields.</p>

        <h2>Storage</h2>
        <p>Booking records may be stored in a protected server directory and/or sent by email when SMTP is configured. Email delivery can fail; if so, you should follow up via phone or WhatsApp with your booking or payment reference.</p>

        <h2>Your choices</h2>
        <p>To request correction or deletion of booking-related personal data where applicable, contact <?= e($site['email'] ?? '') ?> or WhatsApp <?= e($site['phone'] ?? '') ?> and include your booking reference.</p>

        <h2>Contact</h2>
        <p><?= e($site['name'] ?? '') ?><br><?= e($site['location'] ?? '') ?><br><?= e($site['email'] ?? '') ?><br><?= e($site['phone'] ?? '') ?></p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
