<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$p = App\Models\Product::find(1);
echo "Type: " . $p->type . "\n";
echo "Variants Count: " . $p->variants->count() . "\n";
echo "Variant statuses: \n";
foreach($p->variants as $v) {
    echo $v->id . ": " . $v->status . "\n";
}
