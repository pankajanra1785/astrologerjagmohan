<?php
declare(strict_types=1);
$ctaHeading = $ctaHeading ?? 'Ready to Book Your Astrology Consultation?';
$ctaText = $ctaText ?? 'Choose a service, share the required details, and complete your booking online.';
$ctaPrimaryHref = $ctaPrimaryHref ?? url('book-consultation.php');
$ctaPrimaryLabel = $ctaPrimaryLabel ?? 'Book Consultation';
$ctaSecondaryHref = $ctaSecondaryHref ?? whatsapp_url();
$ctaSecondaryLabel = $ctaSecondaryLabel ?? 'Chat on WhatsApp';
$ctaClass = $ctaClass ?? '';
?>
<section class="cta-band <?= e($ctaClass) ?>" data-reveal>
    <div class="container cta-band__inner">
        <div class="cta-band__copy">
            <h2><?= e($ctaHeading) ?></h2>
            <p><?= e($ctaText) ?></p>
        </div>
        <div class="cta-band__actions">
            <a class="btn btn-gold" href="<?= e($ctaPrimaryHref) ?>"><?= e($ctaPrimaryLabel) ?></a>
            <a class="btn btn-gold" href="<?= e($ctaSecondaryHref) ?>" <?= str_contains($ctaSecondaryHref, 'wa.me') ? 'target="_blank" rel="noopener noreferrer"' : '' ?>><?= e($ctaSecondaryLabel) ?></a>
        </div>
    </div>
</section>
