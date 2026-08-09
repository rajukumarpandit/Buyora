<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $order = App\Models\Order::with(['items.product', 'user'])->first();
    if(!$order) {
        echo "NO ORDERS\n";
        exit;
    }
    $html = view('frontend.user.orders.show', compact('order'))->render();
    echo "SUCCESS\n";
} catch (\Exception $e) {
    echo "VIEW ERROR: " . $e->getMessage() . " at " . $e->getFile() . ":" . $e->getLine() . "\n";
}
