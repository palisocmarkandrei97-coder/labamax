<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\InventoryItem;
use App\Http\Controllers\LaundryTransactionController;
use Illuminate\Support\Facades\DB;

// Create or find a test admin_assistant for branch 2
$admin = User::where('email', 'test-admin-branch2@example.com')->first();
if (!$admin) {
    $admin = User::create([
        'name' => 'TestAdminBranch2',
        'email' => 'test-admin-branch2@example.com',
        'password' => bcrypt('secret123'),
        'role' => 'admin_assistant',
        'branch_id' => 2,
    ]);
    echo "Created test admin user id={$admin->id}\n";
} else {
    echo "Found test admin user id={$admin->id}\n";
}

$item = InventoryItem::find(134);
if (!$item) { echo "Item 134 not found\n"; exit(1); }

// Simulate a transition from 25 to 16
$old = 25;
$new = 16;

echo "Calling handleInventoryQuantityChange for item 134 with old={$old} new={$new}\n";
$ctl = new LaundryTransactionController();
// Call private method via reflection
$ref = new \ReflectionMethod(LaundryTransactionController::class, 'handleInventoryQuantityChange');
$ref->setAccessible(true);
$ref->invoke($ctl, $item, $old, $new);

echo "Done invoking handler.\n";
