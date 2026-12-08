<?php
declare(strict_types=1);

/**
 * Dynamic robots.txt — Sitemap URL always matches the live domain / install path.
 */

require_once __DIR__ . '/includes/bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');

$sitemap = url('sitemap.xml');

echo <<<TXT
User-agent: *
Allow: /

Disallow: /api/
Disallow: /config/
Disallow: /includes/
Disallow: /lib/
Disallow: /storage/
Disallow: /scripts/
Disallow: /tools/
Disallow: /payment-success
Disallow: /payment-failed
Disallow: /router.php

Sitemap: {$sitemap}

TXT;
