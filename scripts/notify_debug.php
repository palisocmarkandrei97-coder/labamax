<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Starting notify debug script...\n";

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

// Delete test notifications
$deleted = DB::table('notifications')->where('type', 'Test')->delete();
echo "Deleted Test notifications: $deleted\n";

// Find branches with low items
$branches = DB::select('select distinct branch_id from inventory_items where quantity < 20');
foreach ($branches as $b) {
    $branchId = $b->branch_id;
    $cacheKey = 'low_inventory_alert_sent_' . $branchId . '_' . date('Y_m_d');
    if (Cache::has($cacheKey)) {
        Cache::forget($cacheKey);
        echo "Forgot cache key: $cacheKey\n";
    } else {
        echo "No cache key present: $cacheKey\n";
    }
}

// Call DashboardController@index to trigger notifications
echo "Calling DashboardController@index()...\n";
$admin = \App\Models\User::where('role','admin')->first();
if ($admin) {
    \Illuminate\Support\Facades\Auth::loginUsingId($admin->id);
    echo "Logged in as admin id={$admin->id}\n";
} else {
    echo "No admin user found, proceeding unauthenticated (may fail)\n";
}

$controller = new App\Http\Controllers\DashboardController();
$view = $controller->index();

echo "DashboardController returned view: " . (is_object($view) ? get_class($view) : gettype($view)) . "\n";

$count = DB::table('notifications')->count();
echo "Notifications count after run: $count\n";

$rows = DB::table('notifications')->orderBy('created_at', 'desc')->limit(5)->get();
echo "Recent notifications:\n";
foreach ($rows as $r) {
    echo " - id={$r->id} type={$r->type} notifiable_id={$r->notifiable_id} data={$r->data}\n";
}

echo "Done.\n";
