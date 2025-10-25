<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Listing admin and admin_assistant users:\n";
$rows = DB::table('users')->whereIn('role', ['admin','admin_assistant'])->get();
foreach ($rows as $r) {
    echo "id={$r->id} name={$r->name} email={$r->email} role={$r->role} branch_id=" . ($r->branch_id ?? 'NULL') . "\n";
}
echo "Done.\n";
