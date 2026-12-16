<?php
// Standalone Cache Cleaner

$bootstrapCacheDir = __DIR__ . '/bootstrap/cache';

$files = [
    $bootstrapCacheDir . '/config.php',
    $bootstrapCacheDir . '/routes-v7.php',
    $bootstrapCacheDir . '/services.php',
    $bootstrapCacheDir . '/packages.php'
];

echo "<h3>Starting cache file purge...</h3>";

foreach ($files as $file) {
    if (file_exists($file)) {
        if (unlink($file)) {
            echo "Deleted: " . htmlspecialchars(basename($file)) . "<br>";
        } else {
            echo "Failed to delete: " . htmlspecialchars(basename($file)) . "<br>";
        }
    } else {
        echo "File does not exist (already clear): " . htmlspecialchars(basename($file)) . "<br>";
    }
}

echo "<h3>Purge completed! Try reloading your website now.</h3>";
