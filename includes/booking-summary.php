<?php
declare(strict_types=1);
/** Optional server-rendered summary block used on payment result pages */
$summary = $summary ?? [];
?>
<div class="booking-summary card">
    <?php if (!empty($summary['reference'])): ?>
        <p><strong>Booking reference:</strong> <?= e((string) $summary['reference']) ?></p>
    <?php endif; ?>
    <?php if (!empty($summary['service_name'])): ?>
        <p><strong>Service:</strong> <?= e((string) $summary['service_name']) ?></p>
    <?php endif; ?>
    <?php if (isset($summary['amount_inr'])): ?>
        <p><strong>Amount:</strong> <?= e(format_price((int) $summary['amount_inr'])) ?></p>
    <?php endif; ?>
    <?php if (!empty($summary['payment_status'])): ?>
        <p><strong>Payment status:</strong> <?= e((string) $summary['payment_status']) ?></p>
    <?php endif; ?>
</div>
