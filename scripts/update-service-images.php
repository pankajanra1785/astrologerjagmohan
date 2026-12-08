<?php
declare(strict_types=1);

$file = dirname(__DIR__) . '/config/services.php';
$map = [
    'birth-chart-analysis' => 'svc-birth-chart.webp',
    'marriage-consultation' => 'svc-marriage.webp',
    'love-relationship-astrology' => 'svc-love.webp',
    'career-guidance' => 'svc-career.webp',
    'financial-wealth-guidance' => 'svc-wealth.webp',
    'education-career-astrology' => 'svc-education.webp',
    'health-wellness-astrology' => 'svc-health.webp',
    'vastu-consultation' => 'svc-vastu.webp',
    'horoscope-matching-kundli-milan' => 'svc-kundli-milan.webp',
    'manglik-dosha-analysis' => 'svc-manglik.webp',
    'mangal-dosha-remedies' => 'svc-mangal-remedies.webp',
    'navgraha-dosha-analysis' => 'svc-navgraha.webp',
    'rahu-ketu-kaal-sarp' => 'svc-rahu-ketu.webp',
    'gemstone-consultation' => 'svc-gemstone.webp',
    'child-family-astrology' => 'svc-family.webp',
    'property-business-muhurat' => 'svc-property.webp',
    'shubh-muhurat' => 'svc-muhurat.webp',
    'annual-horoscope-varshphal' => 'svc-varshphal.webp',
    'prashna-kundli' => 'svc-prashna.webp',
    'spiritual-vedic-remedies' => 'svc-spiritual.webp',
    'foreign-travel' => 'svc-travel.webp',
    'child-birth-astrology' => 'svc-childbirth.webp',
];

$src = file_get_contents($file);
foreach ($map as $slug => $img) {
    $pattern = "/('slug'\\s*=>\\s*'" . preg_quote($slug, '/') . "',[\\s\\S]*?'image'\\s*=>\\s*)'[^']+'/";
    $src2 = preg_replace($pattern, "$1'" . $img . "'", $src, 1, $count);
    if ($count) {
        $src = $src2;
        echo "OK {$slug} -> {$img}\n";
    } else {
        echo "MISS {$slug}\n";
    }
}
file_put_contents($file, $src);
echo "Done\n";
