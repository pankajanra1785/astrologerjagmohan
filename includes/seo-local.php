<?php
declare(strict_types=1);
/**
 * Optional local SEO helpers included from location pages if needed later.
 */
function location_meta_title(array $location): string
{
    return ($location['primary_keyword'] ?? ('Astrologer in ' . ($location['name'] ?? ''))) . ' | Jagmohan Sapra | Book Online';
}

function location_meta_description(array $location, int $fee = 1100): string
{
    $name = $location['name'] ?? '';
    $short = $location['short_name'] ?? $name;
    $city = $location['city'] ?? 'Mohali';
    return 'Looking for an astrologer in ' . $name . '? Book personalized Vedic astrology with Jagmohan Sapra. Kundli, marriage matching & more for ' . $short . ', ' . $city . '. From ₹' . number_format($fee) . '.';
}
