<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$id = $argv[1] ?? null;
if (!$id) {
    echo "Usage: php scripts/clear_item_low_notified.php <item_id>\n";
    exit(1);
}

echo "Clearing low_notified_at for item id={$id}\n";
$updated = DB::table('inventory_items')->where('id', $id)->update(['low_notified_at' => null]);
echo "Updated rows: $updated\n";
echo "Done.\n";
