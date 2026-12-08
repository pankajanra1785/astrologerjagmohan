<?php
declare(strict_types=1);

$dst = dirname(__DIR__) . '/assets/images';
$cursorAssets = 'C:/Users/ADMIN/.cursor/projects/c-xampp-htdocs-jagmohan/assets';

// Copy generated premium images from Cursor assets folder
$map = [
    'about-astrologer-premium.jpg' => 'about-astrologer.jpg',
    'hero-astrology-premium.jpg' => 'hero-astrology.jpg',
    'astrology-consultation-premium.jpg' => 'astrology-consultation.jpg',
    'kundli-analysis-premium.jpg' => 'kundli-analysis.jpg',
    'marriage-matching-premium.jpg' => 'marriage-matching.jpg',
    'career-guidance-premium.jpg' => 'career-guidance.jpg',
    'wealth-guidance-premium.jpg' => 'wealth-guidance.jpg',
    'vastu-consultation-premium.jpg' => 'vastu-consultation.jpg',
    'gemstone-consultation-premium.jpg' => 'gemstone-consultation.jpg',
    'muhurta-calendar-premium.jpg' => 'muhurta-calendar.jpg',
    'og-astrology-premium.jpg' => 'og-astrology.jpg',
];

foreach ($map as $from => $to) {
    $src = $cursorAssets . '/' . $from;
    if (is_readable($src)) {
        copy($src, $dst . '/' . $to);
        echo "Copied $from -> $to\n";
    }
}

// Ensure original client photo exists for avatar
$original = $dst . '/client-original.jpg';
if (!is_readable($original)) {
    $fallback = $cursorAssets . '/c__Users_ADMIN_AppData_Roaming_Cursor_User_workspaceStorage_ea1f186507652cba79d6264abb35c970_images_image-298c39cf-1c2f-4bd5-8c4c-890374fff773.jpg';
    if (is_readable($fallback)) {
        copy($fallback, $original);
    }
}

if (is_readable($original)) {
    $img = imagecreatefromjpeg($original);
    if ($img) {
        $w = imagesx($img);
        $h = imagesy($img);
        $side = (int) min($w, $h);
        $x = (int) (($w - $side) / 2);
        $y = (int) (($h - $side) * 0.12);
        $crop = imagecrop($img, ['x' => $x, 'y' => $y, 'width' => $side, 'height' => $side]);
        if ($crop) {
            $avatar = imagescale($crop, 256, 256);
            imagewebp($avatar, $dst . '/brand-avatar.webp', 85);
            imagejpeg($avatar, $dst . '/brand-avatar.jpg', 90);
            imagedestroy($crop);
            imagedestroy($avatar);
            echo "brand-avatar created\n";
        }
        // Keep a clean real-photo about fallback as about-astrologer-real
        imagewebp($img, $dst . '/about-astrologer-real.webp', 82);
        imagedestroy($img);
        echo "about-astrologer-real.webp created\n";
    }
}

// Convert all jpg in images to webp
foreach (glob($dst . '/*.jpg') ?: [] as $jpg) {
    $webp = preg_replace('/\.jpg$/i', '.webp', $jpg);
    $im = @imagecreatefromjpeg($jpg);
    if (!$im) {
        continue;
    }
    imagewebp($im, $webp, 82);
    imagedestroy($im);
    echo 'webp: ' . basename((string) $webp) . "\n";
}

echo "Done\n";
