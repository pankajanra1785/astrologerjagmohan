<?php
declare(strict_types=1);

/**
 * ============================================================
 *  INSTAGRAM VIDEOS — sirf yahan link paste karo
 * ============================================================
 *
 * Kaise use kare:
 *  1. Instagram pe post/reel open karo
 *  2. Link copy karo (Share → Copy link)
 *  3. Neeche $instagram_links list me paste karo
 *
 * Examples:
 *  'https://www.instagram.com/p/DddyE2MDA1N/'
 *  'https://www.instagram.com/reel/XXXXX/'
 *
 * Video homepage pe automatically dikh jayegi (Instagram embed).
 * Optional: agar assets/videos/ig-{CODE}.mp4 rakho to local video chalega.
 * ============================================================
 */

$instagram_links = [
   
    'https://www.instagram.com/p/DdblVJ6jgg2/',
    'https://www.instagram.com/p/DdY54jhDaN4/',
    'https://www.instagram.com/p/DdT5exNEsXv/',
    'https://www.instagram.com/p/DdRWoryEW9n/',
    'https://www.instagram.com/p/DdEM4f2gYpy/',
    'https://www.instagram.com/reel/DdblVJ6jgg2/?utm_source=ig_web_copy_link&mdxt=MzRlODBiNWFlZA==&srtk=MzRlODBiNWFlZA==',
    'https://www.instagram.com/reel/DdOBZyVD1mj/?utm_source=ig_web_copy_link&rpxt=MzRlODBiNWFlZA==&srtk=MzRlODBiNWFlZA==',
];

/* Optional titles (same order as links). Empty = auto title. */
$instagram_titles = [
    'Astrology Insight',
    'Vedic Guidance',
    'Life Path Clarity',
    'Horoscope Wisdom',
    'Spiritual Guidance',
    'Consultation Tips',
];

$videosDir = dirname(__DIR__) . '/assets/videos';
$items = [];
$n = 0;

foreach ($instagram_links as $link) {
    $parsed = parse_instagram_url(is_string($link) ? $link : '');
    if ($parsed === null) {
        continue;
    }

    $code = $parsed['code'];
    $type = $parsed['type'];
    $title = $instagram_titles[$n] ?? ('Instagram Video ' . ($n + 1));
    $n++;

    $local = null;
    foreach (['mp4', 'webm'] as $ext) {
        $candidate = $videosDir . '/ig-' . $code . '.' . $ext;
        if (is_readable($candidate)) {
            $local = 'ig-' . $code . '.' . $ext;
            break;
        }
    }

    $item = [
        'embed_code' => $code,
        'permalink_type' => $type,
        'title' => $title,
        'caption' => 'Watch on Instagram',
        'instagram_url' => $parsed['url'],
        'embed_url' => instagram_embed_url($code, $type),
    ];

    if ($local) {
        $item['file'] = $local;
    }

    $items[] = $item;
}

return [
    'profile_url' => 'https://www.instagram.com/astrojagmohansapra/',
    'profile_handle' => '@astrojagmohansapra',
    'section_eyebrow' => 'Instagram',
    'section_title' => 'Latest from Jagmohan Sapra',
    'section_text' => 'Real Instagram videos — swipe, watch, and follow @astrojagmohansapra for more guidance.',
    'items' => $items,
];
