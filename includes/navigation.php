<?php
declare(strict_types=1);
$site = site();
?>
<nav class="main-nav" aria-label="Primary">
    <ul class="nav-list">
        <li><a href="<?= e(url('index.php')) ?>" class="<?= is_active('index.php') || is_active('/') ? 'is-active' : '' ?>">Home</a></li>
        <li><a href="<?= e(url('about.php')) ?>" class="<?= is_active('about.php') ? 'is-active' : '' ?>">About</a></li>
        <li><a href="<?= e(url('services.php')) ?>" class="<?= is_active('services') ? 'is-active' : '' ?>">Services</a></li>
        <li><a href="<?= e(url('kundli-matching.php')) ?>" class="<?= is_active('kundli-matching') ? 'is-active' : '' ?>">Kundli Matching</a></li>
        <li><a href="<?= e(url('locations/')) ?>" class="<?= is_active('location') ? 'is-active' : '' ?>">Locations</a></li>
        <li><a href="<?= e(url('contact.php')) ?>" class="<?= is_active('contact.php') ? 'is-active' : '' ?>">Contact</a></li>
    </ul>
    <div class="nav-ctas">
        <a class="btn btn-gold btn-sm" href="<?= e(url('book-consultation.php')) ?>">Book Consultation</a>
        <a class="btn btn-outline-gold btn-sm" href="<?= e(whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer">WhatsApp Us</a>
    </div>
</nav>
