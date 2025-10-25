<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$id = $argv[1] ?? null;
$qty = isset($argv[2]) ? $argv[2] : null;
if (!$id || is_null($qty)) {
    echo "Usage: php scripts/set_item_quantity.php <item_id> <quantity>\n";
    exit(1);
}

echo "Setting item id={$id} quantity={$qty} and clearing low_notified_at\n";
DB::table('inventory_items')->where('id', $id)->update(['quantity' => $qty, 'low_notified_at' => null]);
echo "Done.\n";
