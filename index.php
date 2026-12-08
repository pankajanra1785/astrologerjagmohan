<?php
declare(strict_types=1);

$seo = [
    'title' => 'Jagmohan Sapra | Vedic Astrology Consultation in Mohali',
    'description' => 'Book personalized Vedic astrology consultations with Jagmohan Sapra in Mohali. Birth chart analysis, Kundli matching, career guidance, and more. Online booking from ₹1,100.',
    'path' => '',
];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/hero.php';

$site = site();
$services = services_all();
$fee = (int) ($site['consultation_fee'] ?? 1100);
$kundliFee = (int) ($site['kundli_matching_fee'] ?? 2100);
?>

<section class="section highlights" data-reveal>
    <div class="container">
        <div class="highlight-grid">
            <article class="highlight-card">
                <div class="highlight-icon" aria-hidden="true">✦</div>
                <h2>Personalized Consultation</h2>
                <p>Share your questions and birth details through a structured online booking form tailored to the service you choose.</p>
            </article>
            <article class="highlight-card">
                <div class="highlight-icon" aria-hidden="true">☽</div>
                <h2>Multiple Astrology Services</h2>
                <p>Choose from birth chart analysis, marriage matching, career guidance, Vastu, muhurat, and other consultation categories.</p>
            </article>
            <article class="highlight-card">
                <div class="highlight-icon" aria-hidden="true">◎</div>
                <h2>Convenient Online Booking</h2>
                <p>Select a service, complete the multi-step form, and submit your enquiry without calling first.</p>
            </article>
            <article class="highlight-card">
                <div class="highlight-icon" aria-hidden="true">✧</div>
                <h2>Secure Online Payment</h2>
                <p>Pay the listed consultation fee through Razorpay Checkout. Bookings are marked paid only after server-side verification.</p>
            </article>
        </div>
    </div>
</section>

<section class="section about-teaser" data-reveal>
    <div class="container about-teaser__grid">
        <figure class="about-teaser__media">
            <img src="<?= e(asset('images/about1.png')) ?>" alt="Astrologer Jagmohan Sapra" width="720" height="900" loading="lazy"
                 onerror="this.onerror=null;this.src='<?= e(asset('images/about-astrologer-real.webp')) ?>';">
        </figure>
       
<div class="about-teaser__copy">

    <p class="eyebrow">About</p>

    <h2>Meet Jagmohan Sapra</h2>

    <p class="lead">
        Personalized Astrological Guidance for Life's Important Questions
    </p>

    <div class="about-teaser__short" id="aboutTeaserShort">
        <p>
            Astrologer Jagmohan Sapra is an experienced Vedic and Lal Kitab
            Astrologer with 15 years of experience, offering personalized
            guidance for life's important questions.
        </p>
    </div>

    <div class="about-teaser__full" id="aboutTeaserFull" style="display: none;">

        <p>
            Astrologer Jagmohan Sapra is an experienced Vedic and Lal Kitab
            Astrologer with 15 years of experience, offering personalized
            guidance for life's important questions.
        </p>

        <p>
            His astrology consultation services cover relationships, love,
            marriage compatibility, career growth, business decisions,
            financial matters, family concerns, birth chart analysis,
            Kundli Milan, Vastu consultation, and auspicious timing.
        </p>

        <p>
            Combining traditional Vedic Astrology and Lal Kitab principles,
            he aims to provide thoughtful insights based on individual
            concerns and birth details. His approach focuses on clear
            explanations and personalized consultations.
        </p>

        <p>
            Jagmohan Sapra also connects with clients from India, the United
            States, the United Kingdom, Canada, Australia, Germany, France,
            and the United Arab Emirates through astrology consultations.
        </p>

        <p>
            Choose a consultation that matches your needs and submit your
            details through the online booking form to explore personalized
            astrological guidance.
        </p>

    </div>

    <button
        type="button"
        class="about-teaser__readmore"
        id="aboutTeaserReadMore"
        aria-expanded="false"
        aria-controls="aboutTeaserFull">
        Read More
    </button>

    <a class="btn btn-gold" href="<?= e(url('about.php')) ?>">
        Know More About the Astrologer
    </a>

</div>

<style>
.about-teaser__readmore {
    display: block;
    margin: 8px 0 18px;
    padding: 0;
    background: transparent;
    border: none;
    color: #b8860b;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
}

.about-teaser__readmore:hover {
    color: #8b6508;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const button = document.getElementById("aboutTeaserReadMore");
    const shortContent = document.getElementById("aboutTeaserShort");
    const fullContent = document.getElementById("aboutTeaserFull");

    if (!button || !shortContent || !fullContent) return;

    button.addEventListener("click", function () {
        const expanded = button.getAttribute("aria-expanded") === "true";

        fullContent.style.display = expanded ? "none" : "block";
        shortContent.style.display = expanded ? "block" : "none";

        button.textContent = expanded ? "Read More" : "Read Less";
        button.setAttribute("aria-expanded", String(!expanded));
    });
});
</script>

    </div>
</section>

<?php require __DIR__ . '/includes/reels.php'; ?>

<section class="section section--soft" id="services">
    <div class="container">
        <header class="section-header center" data-reveal>
            <p class="eyebrow">Services</p>
            <h2>Explore Astrology Services</h2>
            <p>Select a consultation category below. Fees are shown clearly before payment.</p>
        </header>
        <div class="service-grid">
            <?php foreach ($services as $service): ?>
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
            <p class="eyebrow">Packages</p>
            <h2>Featured Booking Packages</h2>
        </header>
        <div class="package-grid">
            <article class="package-card">
                <p class="package-label">Package 1</p>
                <h3>Personal Astrology Consultation</h3>
                <p class="package-price"><?= e(format_price($fee)) ?></p>
                <p>Book a personalized consultation for questions about your birth chart, relationships, career, business, finances, family, or important decisions.</p>
                <a class="btn btn-gold" href="<?= e(url('book-consultation.php')) ?>">Book Consultation</a>
            </article>
            <article class="package-card package-card--featured">
                <p class="package-label">Package 2</p>
                <h3>Marriage Matching / Kundli Milan</h3>
                <p class="package-price"><?= e(format_price($kundliFee)) ?></p>
                <p>Submit the birth details of both individuals for a marriage compatibility consultation based on horoscope matching.</p>
                <a class="btn btn-gold" href="<?= e(url('book-consultation.php?service=horoscope-matching-kundli-milan')) ?>">Book Kundli Matching</a>
            </article>
        </div>
    </div>
</section>

<section class="section how-it-works" data-reveal>
    <div class="container">
        <header class="section-header center">
            <p class="eyebrow">Process</p>
            <h2>How It Works</h2>
        </header>
        <ol class="process-grid">
            <li>
                <span class="process-num">01</span>
                <h3>Choose Your Service</h3>
                <p>Pick the consultation that matches your questions from the service list.</p>
            </li>
            <li>
                <span class="process-num">02</span>
                <h3>Fill In Your Details</h3>
                <p>Provide contact information and only the astrology details relevant to your service.</p>
            </li>
            <li>
                <span class="process-num">03</span>
                <h3>Complete Online Payment</h3>
                <p>Pay the server-validated fee securely through Razorpay Checkout.</p>
            </li>
            <li>
                <span class="process-num">04</span>
                <h3>Receive Booking Confirmation</h3>
                <p>After payment verification, you receive a booking reference. Schedule and delivery method are confirmed through phone, email, or WhatsApp.</p>
            </li>
        </ol>
    </div>
</section>

<section class="section why-section section--soft" data-reveal>
    <div class="container">
        <header class="section-header center">
            <p class="eyebrow">Why Book Here</p>
            <h2>Why Choose This Website</h2>
        </header>
        <ul class="why-grid">
            <li><strong>Easy Online Booking</strong><span>Multi-step form with clear progress indicators.</span></li>
            <li><strong>Clear Consultation Pricing</strong><span><?= e(format_price($fee)) ?> standard · <?= e(format_price($kundliFee)) ?> Kundli Matching.</span></li>
            <li><strong>Multiple Consultation Categories</strong><span>From Kundli analysis to Vastu and muhurat guidance.</span></li>
            <li><strong>Convenient WhatsApp Contact</strong><span>Reach <?= e($site['phone'] ?? '') ?> anytime for enquiries.</span></li>
            <li><strong>Secure Payment Flow</strong><span>Order creation and signature verification on the server.</span></li>
            <li><strong>Privacy-Conscious Handling</strong><span>Birth details are not exposed in URLs or public pages.</span></li>
        </ul>
    </div>
</section>

<?php if (!empty($site['show_testimonials'])): ?>
<section class="section" data-reveal>
    <div class="container">
        <header class="section-header center">
            <p class="eyebrow">Testimonials</p>
            <h2>What Clients Say</h2>
        </header>
        <!-- Add verified testimonials only -->
    </div>
</section>
<?php else: ?>
<section class="section testimonials-placeholder" hidden aria-hidden="true">
    <!-- Testimonials hidden until verified reviews are added. Set show_testimonials => true in config/site.php -->
</section>
<?php endif; ?>

<section class="section section--soft" id="locations-preview" data-reveal>
    <div class="container">
        <header class="section-header center">
            <p class="eyebrow">Tricity Coverage</p>
            <h2>Astrologer Near You — Mohali &amp; Nearby Areas</h2>
            <p>Dedicated local pages for faster discovery. Choose your area for location-focused consultation content and booking.</p>
        </header>
        <div class="location-chip-grid">
            <?php foreach (array_slice(locations_all(), 0, 12) as $loc): ?>
                <a class="location-chip" href="<?= e(location_url($loc['slug'])) ?>">
                    <span class="location-chip__name"><?= e($loc['short_name'] ?? $loc['name']) ?></span>
                    <span class="location-chip__kw"><?= e($loc['primary_keyword'] ?? '') ?></span>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="center-actions">
            <a class="btn btn-gold" href="<?= e(url('locations/')) ?>">View All <?= count(locations_all()) ?> Locations</a>
        </div>
    </div>
</section>

<?php
$faqs = [
    ['q' => 'What services are available?', 'a' => 'You can book consultations across birth chart analysis, marriage and relationships, career, finances, Vastu, dosha analysis, gemstones, muhurat, annual horoscope, Prashna Kundli, remedies, foreign travel, and family-related topics. See the full list on the Services page.'],
    ['q' => 'What is the consultation fee?', 'a' => 'The standard personal astrology consultation fee is ' . format_price($fee) . '.'],
    ['q' => 'What is the Kundli Matching fee?', 'a' => 'Marriage Matching / Kundli Milan is ' . format_price($kundliFee) . '.'],
    ['q' => 'What information is needed for birth chart analysis?', 'a' => 'Full name, contact details, date of birth, time of birth (if known), place of birth, and your main questions. You can mark birth time as known, approximate, or unknown.'],
    ['q' => 'What details are required for marriage matching?', 'a' => 'Birth details for both Person 1 and Person 2 (date, time, and place of birth), plus the booker’s contact information.'],
    ['q' => 'Can I book online?', 'a' => 'Yes. Use the Book Consultation page to select a service, complete the form, and pay online.'],
    ['q' => 'How does online payment work?', 'a' => 'After you review and consent, the server creates a Razorpay order for the correct fee. You complete payment in Razorpay Checkout. The booking is marked paid only after the server verifies the payment signature.'],
    ['q' => 'How will I receive booking confirmation?', 'a' => 'After verified payment, you receive a booking reference on the success page. Email confirmation is sent when SMTP is configured. Schedule and delivery method are confirmed via phone, email, or WhatsApp.'],
    ['q' => 'Can I contact the astrologer on WhatsApp?', 'a' => 'Yes. Use any WhatsApp button on the site to message ' . ($site['phone'] ?? '') . '.'],
    ['q' => 'How can I reschedule or request a refund?', 'a' => 'See the Cancellation and Refund Policy page, then contact via phone, email, or WhatsApp with your booking reference.'],
    ['q' => 'Is my personal information kept private?', 'a' => 'Personal and birth details are used to process your booking and consultation. They are not shown on public pages or placed in payment URLs. Review the Privacy Policy for details.'],
];
$faqTitle = 'Frequently Asked Questions';
require __DIR__ . '/includes/faq.php';

require __DIR__ . '/includes/cta.php';
require __DIR__ . '/includes/footer.php';
