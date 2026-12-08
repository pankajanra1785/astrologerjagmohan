<?php
declare(strict_types=1);

http_response_code(404);

if (!defined('JAGMOHAN_BOOTSTRAPPED')) {
    require_once __DIR__ . '/includes/bootstrap.php';
}

$seo = [
    'title' => 'Page Not Found | Jagmohan Sapra',
    'description' => 'The page you requested could not be found.',
    'path' => '404',
    'noindex' => true,
];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container center">
        <p class="eyebrow">404</p>
        <h1>Page Not Found</h1>
        <p class="page-hero__lead">The page you are looking for may have been moved or does not exist.</p>
        <div class="hero__actions" style="justify-content:center">
            <a class="btn btn-gold" href="<?= e(url('index.php')) ?>">Go to Homepage</a>
            <a class="btn btn-outline-ivory" href="<?= e(url('services.php')) ?>">Browse Services</a>
            <a class="btn btn-outline-ivory" href="<?= e(url('book-consultation.php')) ?>">Book Consultation</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
