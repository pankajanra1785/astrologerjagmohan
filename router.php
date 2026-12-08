<?php
declare(strict_types=1);

/**
 * Front controller — maps clean SEO URLs to PHP pages.
 * Used when Apache rewrites unknown paths here (see .htaccess).
 */

require_once __DIR__ . '/includes/bootstrap.php';

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$uriPath = rawurldecode($uriPath);

// Strip install subdirectory (e.g. /jagmohn) from the request path
$basePath = parse_url(site()['base_url'] ?? '', PHP_URL_PATH) ?: '';
$basePath = rtrim(str_replace('\\', '/', $basePath), '/');
if ($basePath !== '' && str_starts_with($uriPath, $basePath)) {
    $uriPath = substr($uriPath, strlen($basePath)) ?: '/';
}

$uriPath = '/' . trim($uriPath, '/');
if ($uriPath !== '/') {
    $uriPath = rtrim($uriPath, '/');
}

/**
 * @return never
 */
function route_not_found(): void
{
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}

/**
 * @return never
 */
function route_require(string $file): void
{
    $full = __DIR__ . '/' . ltrim($file, '/');
    if (!is_readable($full)) {
        route_not_found();
    }
    require $full;
    exit;
}

// Home
if ($uriPath === '/' || $uriPath === '/index') {
    route_require('index.php');
}

// Locations hub
if ($uriPath === '/locations') {
    route_require('locations.php');
}

// Location detail: /locations/{slug}
if (preg_match('#^/locations/([a-z0-9-]+)$#', $uriPath, $m)) {
    $_GET['slug'] = $m[1];
    route_require('location.php');
}

// Service detail: /services/{slug}
if (preg_match('#^/services/([a-z0-9-]+)$#', $uriPath, $m)) {
    $serviceFile = 'services/' . $m[1] . '.php';
    if (is_readable(__DIR__ . '/' . $serviceFile)) {
        route_require($serviceFile);
    }
    route_not_found();
}

// Public pages (clean URL → matching .php file in project root)
$publicPages = [
    'about',
    'services',
    'kundli-matching',
    'book-consultation',
    'contact',
    'privacy-policy',
    'terms',
    'refund-policy',
    'payment-success',
    'payment-failed',
    'locations',
];

if (preg_match('#^/([a-z0-9-]+)$#', $uriPath, $m)) {
    $slug = $m[1];
    if (in_array($slug, $publicPages, true)) {
        route_require($slug . '.php');
    }
}

route_not_found();
