<?php
declare(strict_types=1);

$dir = dirname(__DIR__) . '/assets/images';
foreach (glob($dir . '/*.jpg') ?: [] as $jpg) {
    $webp = preg_replace('/\.jpg$/i', '.webp', $jpg);
    $img = @imagecreatefromjpeg($jpg);
    if (!$img) {
        echo "Failed: {$jpg}\n";
        continue;
    }
    imagewebp($img, $webp, 82);
    imagedestroy($img);
    echo "Created {$webp}\n";
}
echo "Done\n";
