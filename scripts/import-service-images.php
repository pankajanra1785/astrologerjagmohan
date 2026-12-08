<?php
declare(strict_types=1);

$srcDir = 'C:/Users/ADMIN/.cursor/projects/c-xampp-htdocs-jagmohan/assets';
$dstDir = dirname(__DIR__) . '/assets/images';

$files = glob($srcDir . '/svc-*.jpg') ?: [];
foreach ($files as $jpg) {
    $base = basename($jpg);
    $destJpg = $dstDir . '/' . $base;
    copy($jpg, $destJpg);
    $img = @imagecreatefromjpeg($destJpg);
    if ($img) {
        $webp = preg_replace('/\.jpg$/i', '.webp', $destJpg);
        imagewebp($img, $webp, 82);
        imagedestroy($img);
        echo "OK {$base} -> " . basename($webp) . "\n";
    } else {
        echo "FAIL {$base}\n";
    }
}
echo 'Count: ' . count($files) . "\n";
