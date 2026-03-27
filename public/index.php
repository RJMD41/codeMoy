<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require_once __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Kernel::class);

// Debug: verifica si Request está disponible
if (!class_exists('Illuminate\Http\Request')) {
    die('Error: Clase Request no encontrada');
}

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);