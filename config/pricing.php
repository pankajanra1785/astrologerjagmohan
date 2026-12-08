<?php
declare(strict_types=1);

/**
 * Canonical pricing. Server-side payment code MUST use these values only.
 * Never trust client-submitted amounts.
 */

return [
    'currency' => 'INR',
    'default_consultation' => 1100,      // INR
    'kundli_matching' => 2100,           // INR
    'paise_multiplier' => 100,

    // Service slugs that use kundli matching fee
    'kundli_matching_slugs' => [
        'horoscope-matching-kundli-milan',
        'kundli-milan',
    ],
];
