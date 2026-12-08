<?php
declare(strict_types=1);

$seo = [
    'title' => 'About Astrologer Jagmohan Sapra | Mohali',
    'description' => 'Learn about Astrologer Jagmohan Sapra in Mohali, Punjab. Personalized Vedic astrology consultations for relationships, career, family, and life decisions.',
    'path' => 'about',
];

require __DIR__ . '/includes/header.php';
$site = site();
?>

<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(url('index.php')) ?>">Home</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">About</span>
        </nav>
        <p class="eyebrow">Astrologer</p>
        <h1>About Jagmohan Sapra</h1>
        <p class="page-hero__lead">Personalized astrological guidance for life’s important questions — based in Mohali, Punjab, India.</p>
    </div>
</section>

<section class="section">
    <div class="container about-page-grid">
        <figure class="about-page-media">
            <img src="<?= e(asset('images/about1.png')) ?>" alt="Astrologer Jagmohan Sapra" width="720" height="900" loading="eager"
                 onerror="this.onerror=null;this.src='<?= e(asset('images/about-astrologer-real.webp')) ?>';">
        </figure>
       
<div class="about-page-copy">

    <h2>Astrologer Jagmohan Sapra – Vedic &amp; Lal Kitab Astrologer</h2>

    <div class="about-readmore-content" id="aboutReadMoreContent">
        <div class="about-short-text" id="aboutShortText">
            <p>Astrologer Jagmohan Sapra is an experienced Vedic and Lal Kitab Astrologer dedicated to providing personalized astrological guidance for life's important decisions. With 15 years of experience in astrology, he helps individuals gain a better understanding of their personal and professional lives through traditional astrological knowledge, birth chart analysis, and practical guidance</p>
        </div>

        <div class="about-full-text" id="aboutFullText" style="display: none;">

            <p>Astrologer Jagmohan Sapra is an experienced Vedic and Lal Kitab Astrologer dedicated to providing personalized astrological guidance for life's important decisions. With 15 years of experience in astrology, he helps individuals gain a better understanding of their personal and professional lives through traditional astrological knowledge, birth chart analysis, and practical guidance.</p>

            <p>His consultations cover a wide range of concerns, including love and relationships, marriage compatibility, career growth, business decisions, financial matters, family challenges, and future planning. By combining the principles of Vedic Astrology and Lal Kitab, he aims to offer meaningful insights tailored to each individual's concerns and birth details.</p>

            <p>Over the years, Astrologer Jagmohan Sapra has connected with people from different parts of the world, including India, the United States, the United Kingdom, Canada, Australia, Germany, France, and the United Arab Emirates (Dubai). His international consultations help people from diverse backgrounds explore astrological perspectives on their life questions, relationships, career choices, and personal goals.</p>

            <p>His approach focuses on understanding each person's concerns, offering clear explanations, and providing thoughtful guidance with a personal touch. Whether you are seeking insights into your birth chart, relationship compatibility, professional direction, or Lal Kitab astrology, Astrologer Jagmohan Sapra strives to make every consultation informative, supportive, and easy to understand.</p>

            <p>Connect with Astrologer Jagmohan Sapra for personalized Vedic Astrology and Lal Kitab consultations and explore traditional astrological guidance for greater clarity in life's journey.</p>

            <div class="info-panel">
                <h3>Contact &amp; Location</h3>
                <ul class="check-list">
                    <li><strong>Location:</strong> <?= e($site['location'] ?? '') ?></li>
                    <li><strong>Phone / WhatsApp:</strong> <a href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer"><?= e($site['phone'] ?? '') ?></a></li>
                    <li><strong>Email:</strong> <a href="mailto:<?= e($site['email'] ?? '') ?>"><?= e($site['email'] ?? '') ?></a></li>
                </ul>
            </div>

            <div class="info-panel">
                <h3>Consultation Focus</h3>
                <p>Sessions are question-led and based on the birth details and topics you share — from birth chart analysis and Kundli Milan to career, Vastu, muhurat, and family-related guidance.</p>
            </div>

            <div class="hero__actions">
                <a class="btn btn-gold" href="<?= e(url('book-consultation.php')) ?>">Book Consultation — <?= e(format_price((int) ($site['consultation_fee'] ?? 1100))) ?></a>
                <a class="btn btn-outline-gold" href="<?= e(url('services.php')) ?>">Explore Services</a>
            </div>

        </div>
    </div>

    <button type="button"
            class="about-readmore-btn"
            id="aboutReadMoreBtn"
            aria-expanded="false"
            aria-controls="aboutFullText">
        Read More
    </button>

</div>

<style>
.about-readmore-btn {
    display: inline-block;
    margin-top: 8px;
    padding: 0;
    border: none;
    background: transparent;
    color: #b8860b;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
}

.about-readmore-btn:hover {
    color: #8b6508;
}

.about-readmore-btn:focus-visible {
    outline: 2px solid #b8860b;
    outline-offset: 4px;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const readMoreBtn = document.getElementById("aboutReadMoreBtn");
    const shortText = document.getElementById("aboutShortText");
    const fullText = document.getElementById("aboutFullText");

    if (!readMoreBtn || !shortText || !fullText) return;

    readMoreBtn.addEventListener("click", function () {
        const isExpanded =
            readMoreBtn.getAttribute("aria-expanded") === "true";

        fullText.style.display = isExpanded ? "none" : "block";
        shortText.style.display = isExpanded ? "block" : "none";

        readMoreBtn.textContent = isExpanded ? "Read More" : "Read Less";
        readMoreBtn.setAttribute("aria-expanded", String(!isExpanded));
    });
});
</script>

    </div>
</section>

<section class="section section--soft" data-reveal>
    <div class="container narrow">
        <header class="section-header center">
            <h2>Consultation Approach</h2>
        </header>
        <div class="approach-grid">
            <article>
                <h3>Question-led sessions</h3>
                <p>Consultations focus on the questions you submit, using the birth details relevant to your chosen service.</p>
            </article>
            <article>
                <h3>Clear pricing</h3>
                <p>Standard consultations are <?= e(format_price((int) ($site['consultation_fee'] ?? 1100))) ?>. Kundli Matching is <?= e(format_price((int) ($site['kundli_matching_fee'] ?? 2100))) ?>.</p>
            </article>
            <article>
                <h3>Responsible guidance</h3>
                <p>Astrology is presented as traditional interpretive guidance. It does not replace medical, legal, or financial professionals, and outcomes are not guaranteed.</p>
            </article>
        </div>
    </div>
</section>

<?php
require __DIR__ . '/includes/cta.php';
require __DIR__ . '/includes/footer.php';
