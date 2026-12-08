<?php
declare(strict_types=1);

require dirname(__DIR__) . '/includes/bootstrap.php';

$dir = dirname(__DIR__) . '/services';
$count = 0;
foreach (services_all() as $s) {
    $slug = $s['slug'];
    $file = $dir . '/' . $slug . '.php';
    $content = "<?php\ndeclare(strict_types=1);\n\n\$serviceSlug = '{$slug}';\nrequire __DIR__ . '/service-template.php';\n";
    file_put_contents($file, $content);
    echo "Created {$file}\n";
    $count++;
}
echo "Done: {$count} services\n";
