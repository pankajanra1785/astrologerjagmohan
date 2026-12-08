<?php
declare(strict_types=1);
/** @var array $service */
$service = $service ?? [];
$slug = $service['slug'] ?? '';
$name = $service['name'] ?? '';
$intro = $service['intro'] ?? '';
$image = $service['image'] ?? 'astrology-consultation.webp';
$price = service_price($service);
$detailUrl = url('services/' . $slug . '.php');
$bookUrl = url('book-consultation.php?service=' . rawurlencode($slug));
?>
<article class="service-card" data-reveal>
    <a class="service-card__media" href="<?= e($detailUrl) ?>">
        <img
            src="<?= e(asset('images/' . $image)) ?>"
            alt="<?= e($name) ?>"
            width="640"
            height="400"
            loading="lazy"
            decoding="async"
            onerror="this.onerror=null;this.src='<?= e(asset('images/placeholder.svg')) ?>';"
        >
        <span class="service-card__price"><?= e(format_price($price)) ?></span>
    </a>
    <div class="service-card__body">
        <h3 class="service-card__title"><a href="<?= e($detailUrl) ?>"><?= e($name) ?></a></h3>
        <p class="service-card__desc"><?= e($intro) ?></p>
        <div class="service-card__actions">
            <a class="link-gold" href="<?= e($detailUrl) ?>">View Details</a>
            <a class="btn btn-gold btn-sm" href="<?= e($bookUrl) ?>">Book Now</a>
        </div>
    </div>
</article>
