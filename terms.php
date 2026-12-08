<?php
declare(strict_types=1);

$seo = [
    'title' => 'Terms & Conditions | Jagmohan Sapra Astrology',
    'description' => 'Terms and conditions for booking astrology consultations with Jagmohan Sapra.',
    'path' => 'terms',
];

require __DIR__ . '/includes/header.php';
$site = site();
$fee = format_price((int) ($site['consultation_fee'] ?? 1100));
$kundli = format_price((int) ($site['kundli_matching_fee'] ?? 2100));
?>

<section class="page-hero page-hero--compact">
    <div class="container">
        <h1>Terms &amp; Conditions</h1>
        <p class="page-hero__lead">Last updated: <?= e(date('F j, Y')) ?>. Review with the business owner before public launch.</p>
    </div>
</section>

<section class="section">
    <div class="container prose narrow">
        <h2>Services</h2>
        <p>This website offers traditional Vedic astrology consultation bookings with <?= e($site['name'] ?? 'Jagmohan Sapra') ?>. Consultations provide interpretive guidance based on information you submit. They are not scientific predictions and do not guarantee outcomes.</p>

        <h2>Fees</h2>
        <p>Standard consultation fee: <?= e($fee) ?>. Kundli Matching / Kundli Milan: <?= e($kundli) ?>. The amount charged is determined server-side from the selected service. Displayed browser amounts are for convenience only.</p>

        <h2>Booking &amp; payment</h2>
        <p>A booking is confirmed as paid only after successful Razorpay payment and server-side signature verification. Visiting a success URL without verification does not constitute payment confirmation. Consultation schedule and delivery method (phone or online) are confirmed after booking through the contact details you provide.</p>

        <h2>Not professional advice substitutes</h2>
        <p>Astrology consultations do not replace medical, legal, financial, immigration, or other licensed professional advice. For health, fertility, investment, or legal matters, consult qualified professionals.</p>

        <h2>Acceptable use</h2>
        <p>You agree to provide accurate contact information and not to misuse payment systems, scrape the site, or submit abusive content.</p>

        <h2>Limitation of liability</h2>
        <p>To the fullest extent permitted by law, we are not liable for decisions made solely on the basis of consultation discussions. Website availability and email delivery may occasionally fail; alternative contact channels are provided.</p>

        <h2>Contact</h2>
        <p><?= e($site['email'] ?? '') ?> · <?= e($site['phone'] ?? '') ?> · <?= e($site['location'] ?? '') ?></p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
