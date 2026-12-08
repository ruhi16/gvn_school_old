<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

$request = \Illuminate\Http\Request::create('http://localhost/admin/dashboard', 'GET');
$response = $kernel->handle($request);

echo "Status: " . $response->getStatusCode() . PHP_EOL;
echo "Content length: " . strlen($response->getContent()) . PHP_EOL;
echo "First 1000 chars:\n";
echo substr($response->getContent(), 0, 1000) . PHP_EOL;