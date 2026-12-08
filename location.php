<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$slug = sanitize_string($_GET['slug'] ?? '', 120);
$location = $slug !== '' ? get_location($slug) : null;

if (!$location) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

$site = site();
$name = $location['name'];
$short = $location['short_name'] ?? $name;
$city = $location['city'] ?? 'Mohali';
$region = $location['region'] ?? 'Punjab';
$primary = $location['primary_keyword'] ?? ('Astrologer in ' . $name);
$fee = (int) ($site['consultation_fee'] ?? 1100);
$kundliFee = (int) ($site['kundli_matching_fee'] ?? 2100);
$services = services_all();
$nearby = nearby_locations($location, 8);
$path = 'locations/' . $location['slug'] . '/';

$seo = [
    'title' => $primary . ' | Jagmohan Sapra | Book Online',
    'description' => 'Looking for an ' . strtolower($primary) . '? Book personalized Vedic astrology consultation with Jagmohan Sapra. Kundli, marriage matching, career guidance & more. Fee from ₹' . number_format($fee) . '. Online booking for ' . $short . ', ' . $city . '.',
    'keywords' => implode(', ', array_unique(array_filter([
        $primary,
        'Vedic astrologer in ' . $short,
        'Kundli matching ' . $city,
        'Online astrology consultation ' . $short,
        'Astrologer near ' . $short,
        'Jagmohan Sapra',
    ]))),
    'path' => $path,
    'service_schema' => [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'WebPage',
                '@id' => url($path) . '#webpage',
                'url' => url($path),
                'name' => $primary . ' | Jagmohan Sapra',
                'description' => 'Personalized Vedic astrology consultations for residents of ' . $name . '.',
                'isPartOf' => ['@type' => 'WebSite', 'name' => $site['brand'] ?? 'Jagmohan Sapra', 'url' => url('')],
                'about' => ['@id' => url($path) . '#service'],
                'breadcrumb' => ['@id' => url($path) . '#breadcrumb'],
            ],
            [
                '@type' => 'BreadcrumbList',
                '@id' => url($path) . '#breadcrumb',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Locations', 'item' => url('locations/')],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $short, 'item' => url($path)],
                ],
            ],
            [
                '@type' => 'ProfessionalService',
                '@id' => url($path) . '#service',
                'name' => $primary,
                'description' => 'Vedic astrology consultation services available for people in ' . $name . ', including birth chart analysis, Kundli Milan, career and family guidance.',
                'url' => url($path),
                'image' => url($site['og_image'] ?? 'assets/images/og-astrology.webp'),
                'telephone' => $site['phone'] ?? '',
                'email' => $site['email'] ?? '',
                'priceRange' => '₹1100-₹2100',
                'areaServed' => [
                    '@type' => 'Place',
                    'name' => $name,
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => $city,
                        'addressRegion' => $region,
                        'addressCountry' => 'IN',
                    ],
                ],
                'provider' => [
                    '@type' => 'Person',
                    'name' => $site['name'] ?? 'Jagmohan Sapra',
                    'jobTitle' => 'Vedic Astrologer',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Mohali',
                        'addressRegion' => 'Punjab',
                        'addressCountry' => 'IN',
                    ],
                ],
                'makesOffer' => [
                    [
                        '@type' => 'Offer',
                        'name' => 'Personal Astrology Consultation',
                        'price' => (string) $fee,
                        'priceCurrency' => 'INR',
                        'url' => url('book-consultation.php'),
                    ],
                    [
                        '@type' => 'Offer',
                        'name' => 'Kundli Matching / Kundli Milan',
                        'price' => (string) $kundliFee,
                        'priceCurrency' => 'INR',
                        'url' => url('book-consultation.php?service=horoscope-matching-kundli-milan'),
                    ],
                ],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'Is there an astrologer available for ' . $name . '?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Yes. Jagmohan Sapra provides personalized Vedic astrology consultations for residents of ' . $name . ' through convenient online booking. Schedule and delivery method (phone or online) are confirmed after payment.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'What is the consultation fee for astrology in ' . $city . '?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'The standard personal astrology consultation fee is ₹' . number_format($fee) . '. Kundli Matching / Kundli Milan is ₹' . number_format($kundliFee) . '.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Can I book an online astrology consultation from ' . $short . '?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Yes. Use the online booking form, complete secure Razorpay payment, and you will receive a booking reference. Confirmation of schedule is shared via phone, email, or WhatsApp.',
                        ],
                    ],
                ],
            ],
        ],
    ],
];

require __DIR__ . '/includes/header.php';
?>

<section class="hero hero--location" aria-label="<?= e($primary) ?>">
    <div class="hero__bg" aria-hidden="true">
        <img src="<?= e(asset('images/hero-astrology.webp')) ?>" alt="" width="1920" height="1080" fetchpriority="high">
        <div class="hero__overlay"></div>
        <div class="hero__stars"></div>
    </div>
    <div class="container hero__content">
        <nav class="breadcrumb breadcrumb--hero" aria-label="Breadcrumb">
            <a href="<?= e(url('index.php')) ?>">Home</a>
            <span aria-hidden="true">/</span>
            <a href="<?= e(url('locations/')) ?>">Locations</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page"><?= e($short) ?></span>
        </nav>
        <p class="eyebrow hero__eyebrow"><?= e($city) ?> · <?= e($region) ?> · Online Booking</p>
        <h1 class="hero__title"><?= e($primary) ?></h1>
        <p class="hero__desc">
            Looking for a trusted <strong>Vedic astrologer in <?= e($short) ?></strong>? Book a personalized consultation with Jagmohan Sapra for birth chart analysis, marriage matching, career guidance, family questions, Vastu, and auspicious timing — with clear fees and secure online payment.
        </p>
        <div class="hero__actions">
            <a class="btn btn-gold btn-lg" href="<?= e(url('book-consultation.php')) ?>">Book Consultation — <?= e(format_price($fee)) ?></a>
            <a class="btn btn-outline-ivory btn-lg" href="<?= e(url('book-consultation.php?service=horoscope-matching-kundli-milan')) ?>">Kundli Matching — <?= e(format_price($kundliFee)) ?></a>
        </div>
        <a class="hero__wa" href="<?= e(whatsapp_url('Hello Jagmohan Sapra Ji, I am from ' . $name . ' and I would like to enquire about an astrology consultation.')) ?>" target="_blank" rel="noopener noreferrer">
            WhatsApp from <?= e($short) ?> — <?= e($site['phone'] ?? '') ?>
        </a>
        <p class="hero__note">Traditional interpretive guidance for residents of <?= e($name) ?>. Not a guarantee of outcomes.</p>
    </div>
</section>

<section class="section highlights" data-reveal>
    <div class="container">
        <header class="section-header center">
            <p class="eyebrow">Why Book Here</p>
            <h2>Astrology Consultation for <?= e($short) ?></h2>
        </header>
        <div class="highlight-grid">
            <article class="highlight-card">
                <div class="highlight-icon" aria-hidden="true">✦</div>
                <h2>Local Focus · <?= e($city) ?></h2>
                <p>Guidance framed for people living in <?= e($name) ?> who want clear, question-led Vedic astrology consultations.</p>
            </article>
            <article class="highlight-card">
                <div class="highlight-icon" aria-hidden="true">☽</div>
                <h2>Multiple Services</h2>
                <p>Kundli analysis, marriage matching, career, wealth perspectives, Vastu, muhurat, and family-related consultations.</p>
            </article>
            <article class="highlight-card">
                <div class="highlight-icon" aria-hidden="true">◎</div>
                <h2>Online Booking</h2>
                <p>Book from <?= e($short) ?> in minutes. Preferred date/time are requests — final schedule is confirmed after payment.</p>
            </article>
            <article class="highlight-card">
                <div class="highlight-icon" aria-hidden="true">✧</div>
                <h2>Secure Payment</h2>
                <p>Pay <?= e(format_price($fee)) ?> or <?= e(format_price($kundliFee)) ?> via Razorpay. Bookings are marked paid only after server verification.</p>
            </article>
        </div>
    </div>
</section>

<section class="section about-teaser" data-reveal>
    <div class="container about-teaser__grid">
        <figure class="about-teaser__media">
            <img src="<?= e(asset('images/about-astrologer.webp')) ?>" alt="Astrologer Jagmohan Sapra — consultations for <?= e($name) ?>" width="720" height="900" loading="lazy">
        </figure>
        <div class="about-teaser__copy">
            <p class="eyebrow">Astrologer for <?= e($city) ?></p>
            <h2>Meet Jagmohan Sapra</h2>
            <p class="lead">Personalized astrological guidance for residents of <?= e($name) ?></p>
            <p>Whether you are in <?= e($short) ?> or nearby <?= e($city) ?>, you can book a consultation online and discuss relationships, marriage, career, business, finances, family, and auspicious timing based on your birth details and questions.</p>
            <p><strong>Primary focus:</strong> <?= e($primary) ?> — clear pricing, WhatsApp support, and privacy-conscious handling of personal details.</p>
            <a class="btn btn-gold" href="<?= e(url('about.php')) ?>">Know More About the Astrologer</a>
        </div>
    </div>
</section>

<section class="section section--soft" id="services">
    <div class="container">
        <header class="section-header center" data-reveal>
            <p class="eyebrow">Services in <?= e($city) ?></p>
            <h2>Astrology Services for <?= e($short) ?></h2>
            <p>Choose a consultation category. Fees are shown clearly before payment.</p>
        </header>
        <div class="service-grid">
            <?php foreach (array_slice($services, 0, 9) as $service): ?>
                <?php require __DIR__ . '/includes/service-card.php'; ?>
            <?php endforeach; ?>
        </div>
        <div class="center-actions" data-reveal>
            <a class="btn btn-outline-gold" href="<?= e(url('services.php')) ?>">View All Services</a>
        </div>
    </div>
</section>

<section class="section packages" data-reveal>
    <div class="container">
        <header class="section-header center">
            <p class="eyebrow">Packages for <?= e($short) ?></p>
            <h2>Featured Booking Packages</h2>
        </header>
        <div class="package-grid">
            <article class="package-card">
                <p class="package-label">Package 1</p>
                <h3>Personal Astrology Consultation</h3>
                <p class="package-price"><?= e(format_price($fee)) ?></p>
                <p>Ideal for <?= e($short) ?> residents seeking birth chart, career, relationship, or family guidance.</p>
                <a class="btn btn-gold" href="<?= e(url('book-consultation.php')) ?>">Book Consultation</a>
            </article>
            <article class="package-card package-card--featured">
                <p class="package-label">Package 2</p>
                <h3>Marriage Matching / Kundli Milan</h3>
                <p class="package-price"><?= e(format_price($kundliFee)) ?></p>
                <p>Submit both birth details for horoscope matching — popular among families in <?= e($city) ?>.</p>
                <a class="btn btn-gold" href="<?= e(url('book-consultation.php?service=horoscope-matching-kundli-milan')) ?>">Book Kundli Matching</a>
            </article>
        </div>
    </div>
</section>

<section class="section how-it-works" data-reveal>
    <div class="container">
        <header class="section-header center">
            <p class="eyebrow">Process</p>
            <h2>How Booking Works from <?= e($short) ?></h2>
        </header>
        <ol class="process-grid">
            <li><span class="process-num">01</span><h3>Choose Your Service</h3><p>Select the consultation that matches your questions.</p></li>
            <li><span class="process-num">02</span><h3>Share Your Details</h3><p>Submit contact info and relevant birth details securely.</p></li>
            <li><span class="process-num">03</span><h3>Pay Online</h3><p>Complete Razorpay payment for the listed fee.</p></li>
            <li><span class="process-num">04</span><h3>Get Confirmation</h3><p>Receive your booking reference; schedule confirmed via phone, email, or WhatsApp.</p></li>
        </ol>
    </div>
</section>

<?php
$faqs = [
    ['q' => 'Is there an astrologer for ' . $name . '?', 'a' => 'Yes. Jagmohan Sapra offers personalized Vedic astrology consultations for people in ' . $name . ' through online booking.'],
    ['q' => 'What is the consultation fee near ' . $short . '?', 'a' => 'Standard consultation is ' . format_price($fee) . '. Kundli Matching is ' . format_price($kundliFee) . '.'],
    ['q' => 'Can I book online from ' . $city . '?', 'a' => 'Yes. Complete the booking form and secure payment online. You do not need to visit an office first.'],
    ['q' => 'How will I receive confirmation?', 'a' => 'After payment verification you get a booking reference. Schedule and delivery method are confirmed through phone, email, or WhatsApp.'],
    ['q' => 'What services are popular in ' . $city . '?', 'a' => 'Birth chart analysis, marriage matching (Kundli Milan), career guidance, family questions, Vastu, and muhurat consultations are commonly requested.'],
];
$faqTitle = 'FAQ — Astrologer in ' . $short;
require __DIR__ . '/includes/faq.php';
?>

<section class="section section--soft nearby-locations" data-reveal>
    <div class="container">
        <header class="section-header center">
            <p class="eyebrow">Nearby Areas</p>
            <h2>Also Serving Near <?= e($short) ?></h2>
        </header>
        <div class="location-chip-grid">
            <?php foreach ($nearby as $near): ?>
                <a class="location-chip" href="<?= e(location_url($near['slug'])) ?>">
                    <span class="location-chip__name"><?= e($near['short_name'] ?? $near['name']) ?></span>
                    <span class="location-chip__kw">Astrologer in <?= e($near['short_name'] ?? $near['name']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="center-actions">
            <a class="btn btn-outline-gold" href="<?= e(url('locations/')) ?>">View All <?= count(locations_all()) ?> Locations</a>
        </div>
    </div>
</section>

<?php
$ctaHeading = 'Book Your Astrology Consultation from ' . $short;
$ctaText = 'Primary keyword focus: ' . $primary . '. Choose a service and complete secure online payment.';
$ctaPrimaryLabel = 'Book Now — ' . format_price($fee);
require __DIR__ . '/includes/cta.php';
require __DIR__ . '/includes/footer.php';
