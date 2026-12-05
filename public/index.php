<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// When the whole project sits in the web root (or a sub-folder) and the root .htaccess
// forwards requests into /public, use the folder above /public as the site's base URL
// (so links are /about, not /public/about).
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if (str_ends_with($scriptDir, '/public') && ! str_starts_with($_SERVER['REQUEST_URI'] ?? '', $scriptDir.'/')) {
    $_SERVER['SCRIPT_NAME'] = $_SERVER['PHP_SELF'] = substr($scriptDir, 0, -7).'/index.php';
}

// Register the Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
