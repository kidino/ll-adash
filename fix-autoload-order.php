<?php

// Ensure app/helpers.php loads before takshak/adash/src/helpers.php
// in Composer's autoload files map.

$files = [
    __DIR__.'/vendor/composer/autoload_files.php',
    __DIR__.'/vendor/composer/autoload_static.php',
];

$vendorHash = "'4ec1526cfefd1bb98c536b6bb95244d7'";
$appHash = "'b4e3f29b106af37a2bb239f73cdf68c7'";

foreach ($files as $file) {
    $content = file_get_contents($file);

    $posVendor = strpos($content, $vendorHash);
    $posApp = strpos($content, $appHash);

    // Skip if already correct (app before vendor)
    if ($posApp === false || $posVendor === false || $posApp < $posVendor) {
        continue;
    }

    // Vendor is before app — swap them
    $vendorEnd = strpos($content, ",\n", $posVendor) + 2;
    $appEnd = strpos($content, ",\n", $posApp) + 2;

    $vendorLine = substr($content, $posVendor, $vendorEnd - $posVendor);
    $appLine = substr($content, $posApp, $appEnd - $posApp);

    $content = str_replace($vendorLine, '__VENDOR_LINE__', $content);
    $content = str_replace($appLine, $vendorLine, $content);
    $content = str_replace('__VENDOR_LINE__', $appLine, $content);

    file_put_contents($file, $content);
    echo "Fixed autoload order in: $file\n";
}
