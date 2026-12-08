<?php
declare(strict_types=1);

$seo = [
    'title' => 'Astrologer Near Me | Consultation Areas in Mohali, Chandigarh, Kharar, Zirakpur',
    'description' => 'Find Vedic astrology consultation areas served by Jagmohan Sapra across Mohali, Kharar, Zirakpur, Panchkula and Chandigarh. Book online from ₹1,100.',
    'path' => 'locations/',
];

require __DIR__ . '/includes/header.php';
$grouped = locations_by_city();
$total = count(locations_all());
$fee = format_price((int) (site()['consultation_fee'] ?? 1100));
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('index.php')) ?>">Home</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Locations</span>
        </nav>
        <p class="eyebrow">Service Areas · Tricity</p>
        <h1>Astrologer Consultation Areas Near You</h1>
        <p class="page-hero__lead">
            Jagmohan Sapra offers personalized Vedic astrology consultations for residents across <?= (int) $total ?> areas in Mohali, Kharar, Zirakpur, Panchkula, and Chandigarh. Choose your locality for location-focused guidance and online booking.
        </p>
        <div class="hero__actions" style="margin-top:1.25rem">
            <a class="btn btn-gold" href="<?= e(url('book-consultation.php')) ?>">Book Consultation — <?= e($fee) ?></a>
            <a class="btn btn-outline-ivory" href="<?= e(whatsapp_url('Hello Jagmohan Sapra Ji, I would like to enquire about an astrology consultation near my location.')) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Us</a>
        </div>
    </div>
</section>

<section class="section locations-hub">
    <div class="container">
        <header class="section-header center" data-reveal>
            <p class="eyebrow">Browse by City</p>
            <h2>Select Your Location</h2>
            <p>Click your area to open a dedicated page with astrology services, fees, and booking options tailored for that locality.</p>
        </header>

        <?php foreach ($grouped as $city => $locs): ?>
            <div class="location-city-block" data-reveal id="city-<?= e(strtolower(preg_replace('/\s+/', '-', $city) ?? $city)) ?>">
                <h2 class="location-city-title"><?= e($city) ?> <span>(<?= count($locs) ?> areas)</span></h2>
                <div class="location-chip-grid">
                    <?php foreach ($locs as $loc): ?>
                        <a class="location-chip" href="<?= e(location_url($loc['slug'])) ?>">
                            <span class="location-chip__name"><?= e($loc['short_name'] ?? $loc['name']) ?></span>
                            <span class="location-chip__kw">Astrologer in <?= e($loc['short_name'] ?? $loc['name']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section section--soft" data-reveal>
    <div class="container narrow center">
        <h2>Why book by location?</h2>
        <p>Each location page is optimized so people searching for an <strong>astrologer near their area</strong> can quickly understand services, fees (<?= e($fee) ?> consultation / <?= e(format_price((int) (site()['kundli_matching_fee'] ?? 2100))) ?> Kundli Matching), and book online with WhatsApp support.</p>
        <a class="btn btn-gold" href="<?= e(url('book-consultation.php')) ?>">Start Booking</a>
    </div>
</section>

<?php
require __DIR__ . '/includes/cta.php';
require __DIR__ . '/includes/footer.php';
