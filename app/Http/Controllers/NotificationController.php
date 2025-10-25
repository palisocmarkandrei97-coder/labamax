<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function unread(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json([], 200);
        }

        // Use the notifications table directly via the notifications relationship if available
        try {
            $notificationsQuery = $user->notifications()->whereNull('read_at')->orderBy('created_at', 'desc');
            // If notifications carry an 'audience' key in data, ensure user sees only relevant ones
            $notifications = $notificationsQuery->get()->filter(function ($n) use ($user) {
                $data = is_string($n->data) ? json_decode($n->data, true) : $n->data;
                if (isset($data['audience'])) {
                    $aud = $data['audience'];
                    // audience can be 'admin', 'admin_assistant', 'staff' or 'all'
                    if ($aud === 'all') return true;
                    if ($aud === 'staff' && $user->role === 'staff') return true;
                    if ($aud === 'admin' && $user->role === 'admin') return true;
                    if ($aud === 'admin_assistant' && in_array($user->role, ['admin_assistant','admin'])) return true;
                    return false;
                }
                return true;
            })->values();

            // Map to a minimal JSON shape our frontend expects
            $payload = $notifications->map(function ($n) {
                $data = is_string($n->data) ? json_decode($n->data, true) : $n->data;
                $url = null;
                if (isset($data['items']) && is_array($data['items']) && count($data['items']) > 0) {
                    $first = $data['items'][0];
                    if (isset($first['id'])) {
                        $url = route('inventory.low') . '?item_id=' . urlencode($first['id']);
                    }
                }
                return [
                    'id' => $n->id,
                    'type' => $n->type,
                    'data' => $data,
                    'created_at' => $n->created_at->toDateTimeString(),
                    'url' => $url,
                ];
            })->values();

            return response()->json($payload);
        } catch (\Exception $e) {
            // Fallback: query notifications table for this user
            $rows = \Illuminate\Support\Facades\DB::table('notifications')
                ->where('notifiable_type', 'App\\Models\\User')
                ->where('notifiable_id', $user->id)
                ->whereNull('read_at')
                ->orderBy('created_at', 'desc')
                ->get();

            $payload = $rows->map(function ($r) use ($user) {
                $data = is_string($r->data) ? json_decode($r->data, true) : $r->data;
                // Filter by audience for legacy DB rows if present
                if (isset($data['audience'])) {
                    $aud = $data['audience'];
                    $allowed = false;
                    if ($aud === 'all') $allowed = true;
                    if ($aud === 'staff' && $user->role === 'staff') $allowed = true;
                    if ($aud === 'admin' && $user->role === 'admin') $allowed = true;
                    if ($aud === 'admin_assistant' && in_array($user->role, ['admin_assistant','admin'])) $allowed = true;
                    if (!$allowed) return null;
                }

                $url = null;
                if (isset($data['items']) && is_array($data['items']) && count($data['items']) > 0) {
                    $first = $data['items'][0];
                    if (isset($first['id'])) {
                        $url = route('inventory.low') . '?item_id=' . urlencode($first['id']);
                    }
                }
                return [
                    'id' => $r->id,
                    'type' => $r->type,
                    'data' => $data,
                    'created_at' => $r->created_at,
                    'url' => $url,
                ];
            })->filter()->values();

            return response()->json($payload);
        }
    }
}
