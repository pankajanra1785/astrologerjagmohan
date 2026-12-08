<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

header('Content-Type: application/xml; charset=utf-8');

$urls = [
    ['loc' => url(''), 'priority' => '1.0', 'changefreq' => 'weekly'],
    ['loc' => url('about'), 'priority' => '0.8', 'changefreq' => 'monthly'],
    ['loc' => url('services'), 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => url('kundli-matching'), 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => url('book-consultation'), 'priority' => '0.9', 'changefreq' => 'weekly'],
    ['loc' => url('locations/'), 'priority' => '0.95', 'changefreq' => 'weekly'],
    ['loc' => url('contact'), 'priority' => '0.7', 'changefreq' => 'monthly'],
    ['loc' => url('privacy-policy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
    ['loc' => url('terms'), 'priority' => '0.3', 'changefreq' => 'yearly'],
    ['loc' => url('refund-policy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
];

foreach (services_all() as $svc) {
    $urls[] = [
        'loc' => url('services/' . $svc['slug']),
        'priority' => '0.7',
        'changefreq' => 'monthly',
    ];
}

foreach (locations_all() as $loc) {
    $urls[] = [
        'loc' => location_url($loc['slug']),
        'priority' => '0.85',
        'changefreq' => 'weekly',
    ];
}

$lastmod = date('Y-m-d');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $u): ?>
  <url>
    <loc><?= htmlspecialchars($u['loc'], ENT_XML1) ?></loc>
    <lastmod><?= e($lastmod) ?></lastmod>
    <changefreq><?= htmlspecialchars($u['changefreq'] ?? 'weekly', ENT_XML1) ?></changefreq>
    <priority><?= htmlspecialchars($u['priority'], ENT_XML1) ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
