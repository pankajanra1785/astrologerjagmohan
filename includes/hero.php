<?php
declare(strict_types=1);
$site = site();
?>
<section class="hero hero--video" aria-label="Introduction">
    <div class="hero__bg" aria-hidden="true">
        <video
            class="hero__video"
            autoplay
            muted
            loop
            playsinline
            preload="metadata"
            poster="<?= e(asset('images/hero-astrology.webp')) ?>"
        >
            <source src="<?= e(asset('videos/hero-bg.mp4')) ?>" type="video/mp4">
        </video>
        <img class="hero__fallback-img" src="<?= e(asset('images/hero-astrology.webp')) ?>" alt="" width="1920" height="1080" fetchpriority="high">
        <div class="hero__overlay"></div>
        <div class="hero__stars"></div>
    </div>
    <div class="container hero__wrap">
        <div class="hero__content hero__content--left">
            <p class="eyebrow hero__eyebrow">Vedic Astrologer in Mohali, Punjab</p>
            <p class="hero__eyebrow-sub">Astrologer Jagmohan Sapra · Online &amp; Phone Consultation</p>
            <h1 class="hero__title">Mohali’s Trusted Lal Kitab & Vedic Astrologer for  &amp; Life Decisions</h1>
            <p class="hero__desc">
              for personalized guidance on love, marriage, kundli matching, career, business, finances, family matters, and life decisions,<strong> Explore traditional Lal Kitab remedies, Vedic birth chart analysis, planetary insights, and personalized astrological guidance based on your birth details and concerns.
            </p>
            <div class="hero__actions">
                <a class="btn btn-gold btn-lg" href="<?= e(url('book-consultation.php')) ?>">Book Consultation — <?= e(format_price((int) ($site['consultation_fee'] ?? 1100))) ?></a>
                <a class="btn btn-outline-ivory btn-lg" href="<?= e(url('book-consultation.php?service=horoscope-matching-kundli-milan')) ?>">Kundli Matching — <?= e(format_price((int) ($site['kundli_matching_fee'] ?? 2100))) ?></a>
            </div>
            <a class="hero__wa" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer">
                Prefer WhatsApp? Message <?= e($site['name'] ?? '') ?> in Mohali
            </a>
            <p class="hero__note">Serving Mohali, Chandigarh, Kharar, Zirakpur &amp; Panchkula · Traditional guidance, not guaranteed outcomes.</p>
        </div>
    </div>
</section>
