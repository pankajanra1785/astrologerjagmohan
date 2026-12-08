<?php
declare(strict_types=1);

$seo = [
    'title' => 'Astrology Services | Jagmohan Sapra Mohali',
    'description' => 'Browse astrology consultation services with Jagmohan Sapra — birth chart analysis, Kundli Milan, career guidance, Vastu, muhurat, and more. Clear fees from ₹1,100.',
    'path' => 'services',
];

require __DIR__ . '/includes/header.php';
$services = services_all();
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('index.php')) ?>">Home</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Services</span>
        </nav>
        <p class="eyebrow">Consultations</p>
        <h1>All Astrology Services</h1>
        <p class="page-hero__lead">Choose a consultation that matches your questions. Each service page explains what is covered, what information is needed, and the applicable fee.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="service-grid">
            <?php foreach ($services as $service): ?>
                <?php require __DIR__ . '/includes/service-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php
$ctaHeading = 'Ready to choose a consultation?';
$ctaText = 'Open the booking form, select your service, and complete secure payment online.';
require __DIR__ . '/includes/cta.php';
require __DIR__ . '/includes/footer.php';
