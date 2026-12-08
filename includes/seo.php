<?php
declare(strict_types=1);

/**
 * SEO meta tags. Expects optional $seo array:
 * title, description, canonical, og_image, noindex, type
 */
$seo = $seo ?? [];
$site = site();
$title = page_title($seo['title'] ?? null);
$description = $seo['description'] ?? ($site['default_meta_description'] ?? '');
if (array_key_exists('path', $seo)) {
    $canonical = url((string) $seo['path']);
} elseif (!empty($seo['canonical'])) {
    $canonical = $seo['canonical'];
} else {
    // Prefer clean request path over SCRIPT_NAME (avoids index.php / router.php in canonical)
    $reqPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $basePath = parse_url(site()['base_url'] ?? '', PHP_URL_PATH) ?: '';
    $basePath = rtrim(str_replace('\\', '/', (string) $basePath), '/');
    if ($basePath !== '' && str_starts_with($reqPath, $basePath)) {
        $reqPath = substr($reqPath, strlen($basePath)) ?: '/';
    }
    $reqPath = trim(str_replace('\\', '/', $reqPath), '/');
    if ($reqPath === '' || $reqPath === 'index.php' || $reqPath === 'index') {
        $canonical = url('');
    } else {
        $canonical = url(preg_replace('/\.php$/i', '', $reqPath) ?? $reqPath);
    }
}
$ogImage = url($seo['og_image'] ?? ($site['og_image'] ?? 'assets/images/og-astrology.webp'));
$ogType = $seo['type'] ?? 'website';
$noindex = !empty($seo['noindex']);
?>
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php if (!empty($seo['keywords'])): ?>
<meta name="keywords" content="<?= e((string) $seo['keywords']) ?>">
<?php endif; ?>
<?php if ($noindex): ?>
<meta name="robots" content="noindex, nofollow">
<?php else: ?>
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<?php endif; ?>
<meta property="og:type" content="<?= e($ogType) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e($ogImage) ?>">
<meta property="og:locale" content="en_IN">
<meta property="og:site_name" content="<?= e($site['brand'] ?? '') ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($title) ?>">
<meta name="twitter:description" content="<?= e($description) ?>">
<meta name="twitter:image" content="<?= e($ogImage) ?>">
<meta name="geo.region" content="IN-PB">
<meta name="geo.placename" content="<?= e($site['city'] ?? 'Mohali') ?>">
<meta name="author" content="<?= e($site['name'] ?? '') ?>">
<?php
// LocalBusiness structured data — only factual configured fields
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'ProfessionalService',
    'name' => $site['brand'] ?? 'Jagmohan Sapra',
    'description' => $site['default_meta_description'] ?? '',
    'url' => $site['base_url'] ?? '',
    'telephone' => $site['phone'] ?? '',
    'email' => $site['email'] ?? '',
    'image' => $ogImage,
    'address' => [
        '@type' => 'PostalAddress',
        'addressLocality' => $site['city'] ?? 'Mohali',
        'addressRegion' => $site['state'] ?? 'Punjab',
        'addressCountry' => 'IN',
    ],
    'areaServed' => [
        '@type' => 'Place',
        'name' => $site['location'] ?? 'Mohali, Punjab, India',
    ],
    'priceRange' => '₹1100-₹2100',
];
if (!empty($seo['service_schema'])) {
    $schema = $seo['service_schema'];
}
?>
<script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
