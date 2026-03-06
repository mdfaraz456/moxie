<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// 1. Maintenance mode check
if (file_exists($maintenance = __DIR__.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// 2. Register Autoloader (Root path)
require __DIR__.'/vendor/autoload.php';

// 3. Bootstrap Laravel (Root path)
$app = require_once __DIR__.'/bootstrap/app.php';

// 4. Handle Request
$app->handleRequest(Request::capture());
