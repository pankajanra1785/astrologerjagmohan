<?php
declare(strict_types=1);

/**
 * Physical /locations/ folder so the hub works even if root rewrite is limited.
 * Individual /locations/{slug}/ URLs are handled by locations/.htaccess + router.
 */
require dirname(__DIR__) . '/locations.php';
