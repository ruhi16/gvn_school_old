<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$user = \App\Models\User::where('email', 'admin@example.com')->first();

// Login the user using the auth system
auth()->login($user);

$request = \Illuminate\Http\Request::create('http://localhost/admin/dashboard', 'GET');
$request->setLaravelSession($app->make('session'));

$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$response = $kernel->handle($request);

echo "Status: " . $response->getStatusCode() . PHP_EOL;
echo "Content length: " . strlen($response->getContent()) . PHP_EOL;
echo "First 5000 chars:\n";
echo substr($response->getContent(), 0, 5000) . PHP_EOL;