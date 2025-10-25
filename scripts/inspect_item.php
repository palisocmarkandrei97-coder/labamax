<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$id = $argv[1] ?? null;
if (!$id) {
    echo "Usage: php scripts/inspect_item.php <item_id>\n";
    exit(1);
}

echo "Inspecting inventory item id={$id}\n";
$item = DB::table('inventory_items')->where('id', $id)->first();
if (!$item) {
    echo "Item not found\n";
    exit(0);
}

echo "id: {$item->id}\n";
echo "name: {$item->name}\n";
echo "branch_id: " . ($item->branch_id ?? 'NULL') . "\n";
echo "quantity: {$item->quantity}\n";
echo "low_notified_at: " . ($item->low_notified_at ?? 'NULL') . "\n";
echo "created_at: {$item->created_at}\n";
echo "updated_at: {$item->updated_at}\n";

// show recent notifications that reference this item id in data JSON
$like = '%"id":' . (int)$id . '%';
$rows = DB::table('notifications')->where('data', 'like', $like)->orderBy('created_at', 'desc')->get();
echo "\nNotifications referencing this item (count: " . count($rows) . "):\n";
foreach ($rows as $r) {
    echo "- id={$r->id} notifiable_id={$r->notifiable_id} created_at={$r->created_at} read_at=" . ($r->read_at ?? 'NULL') . " data={$r->data}\n";
}

// show unread count for admin/admin_assistant recipients of the branch
$branchId = $item->branch_id;
$sql = "select id from users where role in ('admin','admin_assistant') and (branch_id is null or branch_id = ?)";
$users = DB::select($sql, [$branchId]);
echo "\nRecipients for branch {$branchId}: count=" . count($users) . "\n";
foreach ($users as $u) {
    $unread = DB::table('notifications')->where('notifiable_id', $u->id)->whereNull('read_at')->count();
    echo " - id={$u->id} name={$u->name} role={$u->role} unread_notifications={$unread}\n";
}

echo "Done.\n";
