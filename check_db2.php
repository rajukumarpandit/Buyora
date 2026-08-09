<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
dump(\Illuminate\Support\Facades\Schema::getColumnListing('orders'));
dump(\Illuminate\Support\Facades\Schema::getColumnListing('order_items'));
