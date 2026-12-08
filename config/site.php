<?php
declare(strict_types=1);

/**
 * Central site / business configuration.
 * Edit this file (or override via .env) to update business details site-wide.
 */

return [
    'name' => 'Jagmohan Sapra',
    'brand' => 'Astrologer Jagmohan Sapra',
    'tagline' => 'Personalized Vedic Astrology Consultation',
    'phone' => '+91 98148 31223',
    'phone_digits' => '919814831223',
    'whatsapp' => '919814831223',
    'email' => 'astrojm.sapra@gmail.com',
    'location' => 'Mohali, Punjab, India',
    'city' => 'Mohali',
    'state' => 'Punjab',
    'country' => 'India',
    'timezone' => 'Asia/Kolkata',
    'currency' => 'INR',
    'currency_symbol' => '₹',
    'language' => 'en',
    'base_url' => '', // Auto-detected if empty; set e.g. https://example.com in production
    'consultation_fee' => 1100,
    'kundli_matching_fee' => 2100,
    'show_testimonials' => false, // Set true only after verified testimonials are added
    'year' => (int) date('Y'),
    'og_image' => 'assets/images/og-astrology.webp',
    'favicon' => 'assets/icons/favicon.png',
    'default_meta_description' => 'Book personalized Vedic astrology consultations with Jagmohan Sapra in Mohali. Online booking for birth chart analysis, marriage matching, career guidance, and more.',
];
