<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
$site = site();
$bodyClass = $bodyClass ?? '';
$seo = $seo ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0B1022">
    <?php require __DIR__ . '/seo.php'; ?>
    <link rel="icon" href="<?= e(asset('icons/favicon.png')) ?>" type="image/png" sizes="32x32">
    <link rel="icon" href="<?= e(asset('icons/favicon-64.png')) ?>" type="image/png" sizes="64x64">
    <link rel="apple-touch-icon" href="<?= e(asset('icons/favicon-180.png')) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/responsive.css')) ?>">
</head>
<body class="<?= e($bodyClass) ?>">
    <a class="skip-link" href="#main-content">Skip to content</a>

    <div class="announce-bar">
        <div class="container announce-bar__inner">
            <p>
                <span class="announce-bar__spark" aria-hidden="true">✦</span>
                Personal Astrology Consultations | Book Your Appointment Online
            </p>
            <a href="<?= e(whatsapp_url()) ?>" class="announce-bar__wa" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
                <span class="wa-dot" aria-hidden="true"></span> WhatsApp <?= e($site['phone'] ?? '') ?>
            </a>
        </div>
    </div>

    <header class="site-header site-header--premium" id="site-header">
        <div class="header-gold-line" aria-hidden="true"></div>
        <div class="container header-inner">
            <a class="brand brand--premium" href="<?= e(url('index.php')) ?>">
                <span class="brand-avatar-wrap" aria-hidden="true">
                    <img
                        class="brand-avatar"
                        src="<?= e(asset('images/1.png')) ?>"
                        srcset="<?= e(asset('images/1.png')) ?> 1x, <?= e(asset('images/1.png')) ?> 2x"
                        alt=""
                        width="56"
                        height="56"
                        decoding="async"
                        onerror="this.onerror=null;this.src='<?= e(asset('images/1.png')) ?>';this.removeAttribute('srcset');"
                    >
                    <span class="brand-avatar-ring"></span>
                    <span class="brand-avatar-glow"></span>
                </span>
                <span class="brand-text">
                    <span class="brand-kicker">Astrologer</span>
                    <span class="brand-name"><?= e($site['name'] ?? 'Jagmohan Sapra') ?></span>
                    <span class="brand-sub">Vedic Astrology · Mohali</span>
                </span>
            </a>

            <button class="nav-toggle" id="nav-toggle" type="button" aria-expanded="false" aria-controls="mobile-nav-drawer" aria-label="Open menu">
                <span></span><span></span><span></span>
            </button>

            <div class="header-desktop-nav">
                <?php require __DIR__ . '/navigation.php'; ?>
            </div>
        </div>
    </header>

    <!-- Mobile drawer outside header (backdrop-filter on sticky header breaks fixed children) -->
    <div class="mobile-nav-drawer" id="mobile-nav-drawer" aria-hidden="true">
        <div class="mobile-nav-drawer__backdrop" id="nav-backdrop" tabindex="-1"></div>
        <nav class="mobile-nav-panel" id="mobile-nav-panel" aria-label="Mobile primary">
            <div class="mobile-nav-panel__glow" aria-hidden="true"></div>

            <div class="mobile-nav-panel__top">
                <div class="mobile-nav-brand">
                    <img
                        class="mobile-nav-brand__avatar"
                        src="<?= e(asset('images/brand-avatar.webp')) ?>"
                        srcset="<?= e(asset('images/brand-avatar.webp')) ?> 1x, <?= e(asset('images/brand-avatar@2x.webp')) ?> 2x"
                        alt=""
                        width="52"
                        height="52"
                        decoding="async"
                        onerror="this.onerror=null;this.src='<?= e(asset('images/brand-avatar.jpg')) ?>';this.removeAttribute('srcset');"
                    >
                    <span class="mobile-nav-brand__text">
                        <span class="mobile-nav-brand__kicker">Astrologer</span>
                        <span class="mobile-nav-brand__name"><?= e($site['name'] ?? 'Jagmohan Sapra') ?></span>
                        <span class="mobile-nav-brand__sub">Mohali · Online Consult</span>
                    </span>
                </div>
                <button type="button" class="mobile-nav-close" id="nav-close" aria-label="Close menu">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="mobile-nav-panel__rule" aria-hidden="true"></div>

            <ul class="mobile-nav-panel__list">
                <li><a href="<?= e(url('index.php')) ?>"<?= (is_active('index.php') || is_active('/')) ? ' class="is-active"' : '' ?>>Home</a></li>
                <li><a href="<?= e(url('about.php')) ?>"<?= is_active('about.php') ? ' class="is-active"' : '' ?>>About</a></li>
                <li><a href="<?= e(url('services.php')) ?>"<?= is_active('services') ? ' class="is-active"' : '' ?>>Services</a></li>
                <li><a href="<?= e(url('kundli-matching.php')) ?>"<?= is_active('kundli-matching') ? ' class="is-active"' : '' ?>>Kundli Matching</a></li>
                <li><a href="<?= e(url('locations/')) ?>"<?= is_active('location') ? ' class="is-active"' : '' ?>>Locations</a></li>
                <li><a href="<?= e(url('contact.php')) ?>"<?= is_active('contact.php') ? ' class="is-active"' : '' ?>>Contact</a></li>
            </ul>

            <div class="mobile-nav-panel__foot">
                <a class="btn btn-gold" href="<?= e(url('book-consultation.php')) ?>">Book Consultation — <?= e(format_price((int) ($site['consultation_fee'] ?? 1100))) ?></a>
                <a class="btn btn-outline-gold" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Us</a>
                <a class="mobile-nav-phone" href="tel:<?= e(preg_replace('/\s+/', '', $site['phone'] ?? '')) ?>">
                    <?= e($site['phone'] ?? '') ?>
                </a>
            </div>
        </nav>
    </div>

    <main id="main-content">
