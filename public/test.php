<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

foreach(\App\Models\Order::all() as $o) {
    echo $o->id . ' - user_id: ' . $o->user_id . ' - name: ' . $o->shipping_name . "\n";
}
