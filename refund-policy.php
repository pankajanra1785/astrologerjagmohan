<?php
declare(strict_types=1);

$seo = [
    'title' => 'Cancellation & Refund Policy | Jagmohan Sapra',
    'description' => 'Cancellation and refund policy for astrology consultation bookings with Jagmohan Sapra.',
    'path' => 'refund-policy',
];

require __DIR__ . '/includes/header.php';
$site = site();
?>

<section class="page-hero page-hero--compact">
    <div class="container">
        <h1>Cancellation &amp; Refund Policy</h1>
        <p class="page-hero__lead">Last updated: <?= e(date('F j, Y')) ?>. Customize these terms to match your actual business practice before launch.</p>
    </div>
</section>

<section class="section">
    <div class="container prose narrow">
        <h2>Rescheduling</h2>
        <p>Preferred dates and times submitted at booking are requests only. Final schedule is confirmed after payment. To request a reschedule, contact <?= e($site['phone'] ?? '') ?> or <?= e($site['email'] ?? '') ?> with your booking reference as early as possible.</p>

        <h2>Cancellations by the client</h2>
        <p><strong>Editable policy placeholder:</strong> Describe your refund window here (for example, full refund if cancelled before the consultation is scheduled/delivered, or partial refund rules). Until customized, refunds are handled case-by-case after you contact us with your booking reference and payment ID.</p>

        <h2>Cancellations by the astrologer</h2>
        <p>If a paid consultation cannot be fulfilled, you will be offered a reschedule or a refund of the amount paid for that booking, processed through the original payment method where possible.</p>

        <h2>Failed or abandoned payments</h2>
        <p>If payment is cancelled or fails, no paid booking is created. You may retry booking online.</p>

        <h2>How to request a refund</h2>
        <ol>
            <li>Email <?= e($site['email'] ?? '') ?> or WhatsApp <?= e($site['phone'] ?? '') ?>.</li>
            <li>Include booking reference, Razorpay payment ID, and reason.</li>
            <li>Allow reasonable time for review and processing.</li>
        </ol>

        <h2>Chargebacks</h2>
        <p>Please contact us before raising a dispute with your bank so we can help resolve the matter directly.</p>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
