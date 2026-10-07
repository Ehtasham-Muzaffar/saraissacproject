<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine core path (auto-detects cPanel split structure vs local dev)
$coreDir = is_dir(__DIR__.'/../saraissac_core') 
    ? __DIR__.'/../saraissac_core' 
    : __DIR__.'/..';

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = $coreDir.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require $coreDir.'/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once $coreDir.'/bootstrap/app.php';

if (is_dir(__DIR__.'/../saraissac_core')) {
    $app->usePublicPath(__DIR__);
}

$app->handleRequest(Request::capture());
