<?php
// fix_crm.php - Robust cache clearer for Laravel 11

define('LARAVEL_START', microtime(true));

// 1. Check for vendor
if (!file_exists(__DIR__.'/vendor/autoload.php')) {
    die("Error: /vendor/autoload.php not found. Please upload the vendor folder.");
}
require __DIR__.'/vendor/autoload.php';

// 2. Clear bootstrap/cache files manually (Most reliable)
echo "<h1>CRM System Fixer</h1>";
echo "<div style='font-family: sans-serif; border: 1px solid #ccc; padding: 20px;'>";

$cacheFiles = [
    'config' => __DIR__.'/bootstrap/cache/config.php',
    'routes' => __DIR__.'/bootstrap/cache/routes-v7.php',
    'services' => __DIR__.'/bootstrap/cache/services.php',
    'packages' => __DIR__.'/bootstrap/cache/packages.php',
];

foreach ($cacheFiles as $name => $path) {
    if (file_exists($path)) {
        if (@unlink($path)) {
            echo "<p style='color:green;'>✔ Deleted $name cache.</p>";
        } else {
            echo "<p style='color:orange;'>✘ Could not delete $name cache ($path). check permissions.</p>";
        }
    } else {
        echo "<p style='color:blue;'>ℹ $name cache was already clear.</p>";
    }
}

// 3. Try to bootstrap and run artisan for views
try {
    $app = require_once __DIR__.'/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    
    echo "<p style='color:green;'>✔ Application bootstrapped.</p>";
    
    \Illuminate\Support\Facades\Artisan::call('view:clear');
    echo "<p style='color:green;'>✔ View cache cleared.</p>";
    
    echo "<br><div style='background: #e8f5e9; padding: 10px; border: 1px solid #c8e6c9;'>";
    echo "<strong>Success!</strong> All caches are now cleared.</div>";
    echo "<br><a href='./' style='padding: 10px 20px; background: #3498db; color: white; border-radius: 5px; text-decoration: none;'>Go to CRM Login Page</a>";

} catch (\Exception $e) {
    echo "<p style='color:red;'>⚠ Note: Could not run Artisan (Error: " . $e->getMessage() . "). However, manual file deletion was tried above.</p>";
    echo "<br><a href='./' style='padding: 10px 20px; background: #3498db; color: white; border-radius: 5px; text-decoration: none;'>Try Login Page Anyway</a>";
}

echo "</div>";
