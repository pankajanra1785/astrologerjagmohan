<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$dst = $root . '/assets/images';
$icons = $root . '/assets/icons';
$cursor = 'C:/Users/ADMIN/.cursor/projects/c-xampp-htdocs-jagmohan/assets';

$aboutSrc = $cursor . '/about-astrologer-premium.jpg';
$clientSrc = $cursor . '/c__Users_ADMIN_AppData_Roaming_Cursor_User_workspaceStorage_ea1f186507652cba79d6264abb35c970_images_image-298c39cf-1c2f-4bd5-8c4c-890374fff773.jpg';

if (!is_readable($aboutSrc)) {
    fwrite(STDERR, "Missing about-astrologer-premium.jpg\n");
    exit(1);
}

$about = imagecreatefromjpeg($aboutSrc);
if (!$about) {
    exit(1);
}

imagejpeg($about, $dst . '/about-astrologer.jpg', 92);
imagewebp($about, $dst . '/about-astrologer.webp', 88);
imagejpeg($about, $dst . '/about-astrologer-real.jpg', 92);
imagewebp($about, $dst . '/about-astrologer-real.webp', 88);
echo 'Restored about-astrologer from premium (' . imagesx($about) . 'x' . imagesy($about) . ")\n";
imagedestroy($about);

if (!is_readable($clientSrc)) {
    fwrite(STDERR, "Missing original client photo\n");
    exit(1);
}

$img = imagecreatefromjpeg($clientSrc);
if (!$img) {
    exit(1);
}

imagejpeg($img, $dst . '/client-original.jpg', 93);
imagewebp($img, $dst . '/client-original.webp', 90);

$w = imagesx($img);
$h = imagesy($img);
$side = (int) min($w, $h);
$x = (int) (($w - $side) / 2);
$y = (int) (($h - $side) * 0.12);
$crop = imagecrop($img, ['x' => $x, 'y' => $y, 'width' => $side, 'height' => $side]);
imagedestroy($img);

if ($crop) {
    foreach ([320 => 'brand-avatar', 640 => 'brand-avatar@2x'] as $px => $name) {
        $scaled = imagescale($crop, $px, $px);
        imagejpeg($scaled, $dst . '/' . $name . '.jpg', 92);
        imagewebp($scaled, $dst . '/' . $name . '.webp', 90);
        imagedestroy($scaled);
        echo "Restored {$name}\n";
    }
    foreach ([32, 64, 180] as $px) {
        $fav = imagescale($crop, $px, $px);
        imagepng($fav, $icons . '/favicon-' . $px . '.png');
        imagedestroy($fav);
    }
    copy($icons . '/favicon-32.png', $icons . '/favicon.png');
    imagedestroy($crop);
}

echo "Done — restored previous images\n";
