<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

echo "Checking low inventory items and notification recipients\n";
$items = DB::table('inventory_items')->where('quantity', '<', 20)->whereNull('low_notified_at')->get();
echo "Low items (quantity<20, low_notified_at IS NULL): " . count($items) . "\n";
$grouped = [];
foreach ($items as $it) {
    $grouped[$it->branch_id][] = $it->id;
}
foreach ($grouped as $branchId => $ids) {
    echo "Branch: " . ($branchId === null ? 'NULL' : $branchId) . " -> items: " . implode(',', $ids) . "\n";
    $cacheKey = 'low_inventory_alert_sent_' . $branchId . '_' . date('Y_m_d');
    echo " - cacheKey: $cacheKey -> " . (Cache::has($cacheKey) ? 'PRESENT' : 'MISSING') . "\n";
    $recips = DB::table('users')->whereIn('role', ['admin','admin_assistant'])
        ->where(function($q) use ($branchId) {
            // Note: using raw query builder closure not available here, so we'll do simple whereRaw
        })->get();
    // Because DB::table closures aren't straightforward, run raw SQL
    $sql = "select id, name, role, branch_id from users where role in ('admin','admin_assistant') and (branch_id is null or branch_id = ?)";
    $users = DB::select($sql, [$branchId]);
    echo " - recipients: " . count($users) . "\n";
    foreach ($users as $u) {
        echo "   - id={$u->id} name={$u->name} role={$u->role} branch_id=" . ($u->branch_id ?? 'NULL') . "\n";
    }
}

if (empty($grouped)) echo "No unnotified low items found.\n";

echo "Done.\n";
