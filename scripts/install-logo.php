<?php
declare(strict_types=1);

$src = 'C:/Users/ADMIN/.cursor/projects/c-xampp-htdocs-jagmohan/assets/c__Users_ADMIN_AppData_Roaming_Cursor_User_workspaceStorage_ea1f186507652cba79d6264abb35c970_images_image-26ffe087-4727-4374-9a62-4c3a43d3b19d.png';
$root = dirname(__DIR__);
$dst = $root . '/assets/images';
$icons = $root . '/assets/icons';

if (!is_dir($dst)) {
    mkdir($dst, 0777, true);
}
if (!is_dir($icons)) {
    mkdir($icons, 0777, true);
}
if (!is_readable($src)) {
    fwrite(STDERR, "Source image missing: $src\n");
    exit(1);
}

$img = @imagecreatefrompng($src);
if (!$img) {
    fwrite(STDERR, "Could not read PNG\n");
    exit(1);
}

$w = imagesx($img);
$h = imagesy($img);
echo "Loaded {$w}x{$h}\n";

imagejpeg($img, $dst . '/client-original.jpg', 93);
imagewebp($img, $dst . '/client-original.webp', 90);

$side = (int) min($w, $h);
$x = (int) (($w - $side) / 2);
// Bias crop slightly upward so face stays centered in circle logo
$y = (int) max(0, ($h - $side) * 0.05);
$crop = imagecrop($img, ['x' => $x, 'y' => $y, 'width' => $side, 'height' => $side]);
if (!$crop) {
    fwrite(STDERR, "Crop failed\n");
    exit(1);
}

$sizes = [
    'brand-avatar' => 320,
    'brand-avatar@2x' => 640,
];
foreach ($sizes as $name => $px) {
    $scaled = imagescale($crop, $px, $px);
    imagewebp($scaled, $dst . '/' . $name . '.webp', 90);
    imagejpeg($scaled, $dst . '/' . $name . '.jpg', 92);
    imagedestroy($scaled);
    echo "Created {$name}\n";
}

// Primary logo files used by header
$logo = imagescale($crop, 320, 320);
imagewebp($logo, $dst . '/brand-avatar.webp', 90);
imagejpeg($logo, $dst . '/brand-avatar.jpg', 92);
imagedestroy($logo);

// About / portrait uses
$aboutW = 900;
$aboutH = (int) round($aboutW * $h / max(1, $w));
$about = imagescale($img, $aboutW, $aboutH);
imagewebp($about, $dst . '/about-astrologer.webp', 88);
imagejpeg($about, $dst . '/about-astrologer.jpg', 90);
imagewebp($about, $dst . '/about-astrologer-real.webp', 88);
imagedestroy($about);
echo "Created about-astrologer images\n";

// Favicon from face crop
foreach ([32, 64, 180] as $px) {
    $fav = imagescale($crop, $px, $px);
    $file = $icons . '/favicon-' . $px . '.png';
    imagepng($fav, $file);
    imagedestroy($fav);
    echo "Created favicon-{$px}.png\n";
}
copy($icons . '/favicon-32.png', $icons . '/favicon.png');

imagedestroy($crop);
imagedestroy($img);
echo "Done\n";
