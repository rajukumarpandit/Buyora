<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cartService = app(\App\Application\Cart\Services\CartService::class);
$cartService->updateItem('1', 5);
print_r($cartService->getCart());
$cartService->removeItem('1');
print_r($cartService->getCart());
