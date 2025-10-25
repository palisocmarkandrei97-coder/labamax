<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Clearing low_notified_at for items with quantity >= 20\n";
$updated = DB::table('inventory_items')->where('quantity', '>=', 20)->update(['low_notified_at' => null]);
echo "Updated rows: $updated\n";
echo "Done.\n";
