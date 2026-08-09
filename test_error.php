<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::create('/product/2', 'GET');
$response = $kernel->handle($request);
if (isset($response->exception) && $response->exception) {
    echo "Exception: " . $response->exception->getMessage() . "\n";
    echo "Line: " . $response->exception->getLine() . "\n";
    echo "File: " . $response->exception->getFile() . "\n";
} else {
    echo "No exception or handled by Ignition.\n";
}
