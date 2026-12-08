<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$ref = sanitize_string($_GET['ref'] ?? '', 40);
$reason = sanitize_string($_GET['reason'] ?? 'cancelled', 80);

$seo = [
    'title' => 'Payment Failed or Cancelled | Jagmohan Sapra',
    'description' => 'Your astrology consultation payment was not completed.',
    'path' => 'payment-failed',
    'noindex' => true,
];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--compact">
    <div class="container">
        <h1>Payment Not Completed</h1>
    </div>
</section>

<section class="section">
    <div class="container narrow">
        <div class="status-card status-card--error card">
            <h2>Payment failed or cancelled</h2>
            <p>No paid booking was confirmed. Your form details may still be available in this browser session so you can try again — sensitive birth details are not stored in the URL.</p>
            <?php if ($ref !== ''): ?>
                <p><strong>Reference:</strong> <?= e($ref) ?> (unpaid / incomplete)</p>
            <?php endif; ?>
            <p class="form-hint">Reason code: <?= e($reason) ?></p>
            <div class="hero__actions">
                <a class="btn btn-gold" href="<?= e(url('book-consultation.php')) ?>">Try Booking Again</a>
                <a class="btn btn-outline-gold" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Us</a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
