<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$dst = $root . '/assets/images';
$icons = $root . '/assets/icons';

$screenshot = 'C:/Users/ADMIN/AppData/Roaming/Cursor/User/workspaceStorage/ea1f186507652cba79d6264abb35c970/images/image-e3192029-9de5-4deb-8f0d-2fe79465a765.png';

$shot = imagecreatefrompng($screenshot);
if (!$shot) {
    fwrite(STDERR, "Cannot read screenshot\n");
    exit(1);
}

$sw = imagesx($shot);
$sh = imagesy($shot);

// Tighter crop — inside the gold frame, photo only
$x = (int) round($sw * 0.072);
$y = (int) round($sh * 0.095);
$w = (int) round($sw * 0.305);
$h = (int) round($sh * 0.81);
$portrait = imagecrop($shot, ['x' => $x, 'y' => $y, 'width' => $w, 'height' => $h]);
imagedestroy($shot);

if (!$portrait) {
    exit(1);
}

echo 'Crop: ' . imagesx($portrait) . 'x' . imagesy($portrait) . "\n";

function save_pair($img, string $base): void
{
    imagejpeg($img, $base . '.jpg', 93);
    imagewebp($img, $base . '.webp', 90);
}

$about = imagescale($portrait, 720, (int) round(720 * imagesy($portrait) / imagesx($portrait)));
save_pair($about, $dst . '/about-astrologer');
save_pair($about, $dst . '/about-astrologer-real');
imagedestroy($about);

$pw = imagesx($portrait);
$ph = imagesy($portrait);
$side = (int) min($pw, (int) ($ph * 0.78));
$face = imagecrop($portrait, [
    'x' => (int) (($pw - $side) / 2),
    'y' => (int) max(0, $ph * 0.04),
    'width' => $side,
    'height' => $side,
]);

if ($face) {
    foreach ([320 => 'brand-avatar', 640 => 'brand-avatar@2x'] as $px => $name) {
        $s = imagescale($face, $px, $px);
        save_pair($s, $dst . '/' . $name);
        imagedestroy($s);
    }
    foreach ([32, 64, 180] as $px) {
        $f = imagescale($face, $px, $px);
        imagepng($f, $icons . '/favicon-' . $px . '.png');
        imagedestroy($f);
    }
    copy($icons . '/favicon-32.png', $icons . '/favicon.png');
    imagedestroy($face);
}

imagejpeg($portrait, $dst . '/client-original.jpg', 93);
imagewebp($portrait, $dst . '/client-original.webp', 90);
imagedestroy($portrait);
echo "OK\n";
