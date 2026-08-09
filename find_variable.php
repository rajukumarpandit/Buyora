<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$p = App\Models\Product::where('type', 'variable')->first();
if ($p) {
    echo "Variable Product ID: " . $p->id . "\n";
    echo "Variants Count: " . $p->variants->count() . "\n";
    foreach($p->variants as $v) {
        echo $v->id . ": " . $v->status . "\n";
    }
} else {
    echo "No variable product found.\n";
}
