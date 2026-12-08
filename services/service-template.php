<?php
declare(strict_types=1);

/**
 * Reusable service detail template.
 * Set $serviceSlug before including, or pass via query (not preferred).
 */
require_once dirname(__DIR__) . '/includes/bootstrap.php';

$serviceSlug = $serviceSlug ?? ($_GET['slug'] ?? '');
$currentService = get_service((string) $serviceSlug);
if (!$currentService) {
    http_response_code(404);
    require dirname(__DIR__) . '/404.php';
    exit;
}
$service = $currentService;

$price = service_price($currentService);
$bookUrl = url('book-consultation.php?service=' . rawurlencode($currentService['slug']));
$image = $currentService['image'] ?? 'astrology-consultation.webp';
$related = [];
foreach ($currentService['related'] ?? [] as $relSlug) {
    $rel = get_service($relSlug);
    if ($rel) {
        $related[] = $rel;
    }
}

$seo = [
    'title' => $currentService['meta_title'] ?? ($currentService['name'] . ' | Jagmohan Sapra'),
    'description' => $currentService['meta_description'] ?? ($currentService['intro'] ?? ''),
    'path' => 'services/' . $currentService['slug'],
    'service_schema' => [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $currentService['name'],
        'description' => $currentService['intro'] ?? '',
        'provider' => [
            '@type' => 'Person',
            'name' => site()['name'] ?? 'Jagmohan Sapra',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => site()['city'] ?? 'Mohali',
                'addressRegion' => site()['state'] ?? 'Punjab',
                'addressCountry' => 'IN',
            ],
        ],
        'areaServed' => site()['location'] ?? 'Mohali, Punjab, India',
        'offers' => [
            '@type' => 'Offer',
            'price' => (string) $price,
            'priceCurrency' => 'INR',
            'url' => url('services/' . $currentService['slug'] . '.php'),
        ],
    ],
];

require dirname(__DIR__) . '/includes/header.php';
?>

<section class="page-hero page-hero--compact">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('index.php')) ?>">Home</a>
            <span aria-hidden="true">/</span>
            <a href="<?= e(url('services.php')) ?>">Services</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?= e($currentService['short_name'] ?? $currentService['name']) ?></span>
        </nav>
        <p class="eyebrow">Astrology Service</p>
        <h1><?= e($currentService['name']) ?></h1>
        <p class="page-hero__lead"><?= e($currentService['intro'] ?? '') ?></p>
        <div class="price-pill">Consultation fee: <strong><?= e(format_price($price)) ?></strong>
            <?php if (!empty($currentService['requires_confirmation'])): ?>
                <span class="price-note"> — subject to confirmation after booking</span>
            <?php endif; ?>
        </div>
        <div class="hero__actions" style="margin-top:1.25rem">
            <a class="btn btn-gold" href="<?= e($bookUrl) ?>">Book Now — <?= e(format_price($price)) ?></a>
            <a class="btn btn-outline-ivory" href="<?= e(whatsapp_url('Hello Jagmohan Sapra Ji, I would like to enquire about ' . ($currentService['name'] ?? 'a consultation') . '.')) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Enquiry</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container service-detail-grid">
        <div class="service-detail-main">
            <figure class="service-detail-figure">
                <img src="<?= e(asset('images/' . $image)) ?>" alt="<?= e($currentService['name']) ?>" width="900" height="560" loading="eager"
                     onerror="this.onerror=null;this.src='<?= e(asset('images/placeholder.svg')) ?>';">
            </figure>

            <h2>What this consultation covers</h2>
            <ul class="check-list">
                <?php foreach ($currentService['covers'] ?? [] as $item): ?>
                    <li><?= e($item) ?></li>
                <?php endforeach; ?>
            </ul>

            <h2>Who may find this relevant</h2>
            <ul class="check-list">
                <?php foreach ($currentService['relevant_for'] ?? [] as $item): ?>
                    <li><?= e($item) ?></li>
                <?php endforeach; ?>
            </ul>

            <h2>Information to prepare</h2>
            <ul class="check-list">
                <?php foreach ($currentService['required_info'] ?? [] as $item): ?>
                    <li><?= e($item) ?></li>
                <?php endforeach; ?>
            </ul>

            <h2>Booking process</h2>
            <ol class="steps-list">
                <?php foreach (booking_process_steps() as $step): ?>
                    <li><?= e($step) ?></li>
                <?php endforeach; ?>
            </ol>
        </div>

        <aside class="service-detail-aside">
            <div class="aside-card sticky-card">
                <h2>Book this service</h2>
                <p class="aside-price"><?= e(format_price($price)) ?></p>
                <p>Secure online payment. Consultation schedule confirmed after booking.</p>
                <a class="btn btn-gold btn-block" href="<?= e($bookUrl) ?>">Book Now</a>
                <a class="btn btn-outline-gold btn-block" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Us</a>
                <p class="tiny-note">Prices are validated on the server at payment time.</p>
            </div>
        </aside>
    </div>
</section>

<?php
$faqs = $currentService['faqs'] ?? [];
$faqTitle = 'Questions about ' . ($currentService['short_name'] ?? $currentService['name']);
require dirname(__DIR__) . '/includes/faq.php';
?>

<?php if ($related): ?>
<section class="section section--soft">
    <div class="container">
        <header class="section-header">
            <p class="eyebrow">Related</p>
            <h2>Related Consultations</h2>
        </header>
        <div class="service-grid service-grid--3">
            <?php foreach ($related as $service): ?>
                <?php require dirname(__DIR__) . '/includes/service-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php
$ctaHeading = 'Book ' . ($currentService['short_name'] ?? $currentService['name']);
$ctaText = 'Complete the online booking form and proceed to secure payment.';
$ctaPrimaryHref = $bookUrl;
$ctaPrimaryLabel = 'Book Now — ' . format_price($price);
require dirname(__DIR__) . '/includes/cta.php';
require dirname(__DIR__) . '/includes/footer.php';
