<?php
declare(strict_types=1);

$seo = [
    'title' => 'Kundli Matching / Marriage Matching | ₹2,100 | Jagmohan Sapra',
    'description' => 'Book Kundli Milan / horoscope matching with Jagmohan Sapra. Submit both birth details for marriage compatibility consultation. Fee ₹2,100.',
    'path' => 'kundli-matching',
];

require __DIR__ . '/includes/header.php';
$fee = (int) (site()['kundli_matching_fee'] ?? 2100);
$service = get_service('horoscope-matching-kundli-milan');
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('index.php')) ?>">Home</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Kundli Matching</span>
        </nav>
        <p class="eyebrow">Marriage Compatibility</p>
        <h1>Horoscope Matching / Kundli Milan</h1>
        <p class="page-hero__lead">Submit the birth details of both individuals for a marriage compatibility consultation based on traditional horoscope matching.</p>
        <div class="price-pill">Fee: <strong><?= e(format_price($fee)) ?></strong></div>
        <div class="hero__actions" style="margin-top:1.25rem">
            <a class="btn btn-gold btn-lg" href="<?= e(url('book-consultation.php?service=horoscope-matching-kundli-milan')) ?>">Book Kundli Matching — <?= e(format_price($fee)) ?></a>
            <a class="btn btn-outline-ivory" href="<?= e(whatsapp_kundli_url()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Enquiry</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container split-grid">
        <div>
            <h2>What you receive</h2>
            <ul class="check-list">
                <li>Review of both birth charts for traditional matching discussion</li>
                <li>Compatibility points explained in consultation format</li>
                <li>Space for questions commonly raised by families and couples</li>
                <li>Clear confirmation of schedule after verified payment</li>
            </ul>
            <h2>What to prepare</h2>
            <ul class="check-list">
                <li>Person 1 — date, time, and place of birth</li>
                <li>Person 2 — date, time, and place of birth</li>
                <li>Your contact details for booking confirmation</li>
            </ul>
            <p class="form-hint">Matching offers traditional interpretive guidance and does not guarantee marriage or relationship outcomes.</p>
        </div>
        <figure>
            <img src="<?= e(asset('images/marriage-matching.webp')) ?>" alt="Tasteful imagery representing horoscope matching and relationship compatibility" width="800" height="560" loading="lazy"
                 onerror="this.onerror=null;this.src='<?= e(asset('images/placeholder.svg')) ?>';">
        </figure>
    </div>
</section>

<?php
$faqs = $service['faqs'] ?? [
    ['q' => 'Why is Kundli Matching priced differently?', 'a' => 'It involves detailed review of two birth charts and is priced at ' . format_price($fee) . '.'],
];
require __DIR__ . '/includes/faq.php';

$ctaHeading = 'Book Kundli Matching';
$ctaPrimaryHref = url('book-consultation.php?service=horoscope-matching-kundli-milan');
$ctaPrimaryLabel = 'Book Now — ' . format_price($fee);
$ctaSecondaryHref = whatsapp_kundli_url();
require __DIR__ . '/includes/cta.php';
require __DIR__ . '/includes/footer.php';
