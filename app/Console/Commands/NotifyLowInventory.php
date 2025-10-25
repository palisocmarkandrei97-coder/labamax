<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\InventoryItem;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotifyLowInventory extends Command
{
    protected $signature = 'notify:low-inventory';
    protected $description = 'Run low inventory notification dispatch (debug)';

    public function handle()
    {
        $lowInventory = InventoryItem::where('quantity', '<', 20)->whereNull('low_notified_at')->get();
        if ($lowInventory->isEmpty()) {
            $this->info('No low-unnotified items found');
            return 0;
        }
        $grouped = $lowInventory->groupBy('branch_id');
        foreach ($grouped as $branchId => $branchItems) {
            $cacheKey = 'low_inventory_alert_sent_' . $branchId . '_' . now()->format('Y_m_d');
            Log::info('CLI NotifyLowInventory: processing branch', ['branch_id' => $branchId, 'items' => $branchItems->pluck('id')->toArray()]);
            if (Cache::has($cacheKey)) {
                Log::info('CLI NotifyLowInventory: cache key present, skipping', ['cacheKey' => $cacheKey]);
                continue;
            }
            // recipients for this branch
            $recipientUsers = \App\Models\User::whereIn('role', ['admin', 'admin_assistant'])
                ->where(function($q) use ($branchId) {
                    $q->whereNull('branch_id')->orWhere('branch_id', $branchId);
                })->get();

            if ($recipientUsers->isEmpty()) {
                try { Log::warning('CLI NotifyLowInventory: no branch-specific recipients found, falling back to all admins', ['branch_id'=>$branchId]); } catch (\Exception $__e) {}
                $recipientUsers = \App\Models\User::whereIn('role', ['admin', 'admin_assistant'])->get();
            }

            $emails = $recipientUsers->pluck('email')->filter()->unique();
            if ($emails->isNotEmpty()) {
                try { Mail::to($emails->toArray())->send(new \App\Mail\LowInventoryAlert($branchItems)); } catch (\Exception $e) { Log::error('CLI LowInventory email failed: '.$e->getMessage()); }
            }

            foreach ($recipientUsers as $recipientUser) {
                try {
                    $payload = [
                        'id' => (string) \Illuminate\Support\Str::uuid(),
                        'type' => 'LowInventoryNotification',
                        'notifiable_type' => 'App\\Models\\User',
                        'notifiable_id' => $recipientUser->id,
                        'data' => json_encode(['message' => 'Low inventory items detected', 'audience' => 'admin_assistant', 'items' => $branchItems->map(function($i){ return ['id'=>$i->id,'name'=>$i->name,'quantity'=>$i->quantity]; })->values()]),
                        'read_at' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    Log::info('CLI NotifyLowInventory: inserting notification', ['recipient_id' => $recipientUser->id, 'payload' => $payload]);
                    \Illuminate\Support\Facades\DB::table('notifications')->insert($payload);
                } catch (\Exception $e) {
                    Log::error('CLI NotifyLowInventory: failed to insert notification: '.$e->getMessage(), ['recipient_id' => $recipientUser->id]);
                }
            }

            Cache::put($cacheKey, true, now()->addDay());
            InventoryItem::whereIn('id', $branchItems->pluck('id')->toArray())->update(['low_notified_at' => now()]);
        }

        $this->info('Done');
        return 0;
    }
}
