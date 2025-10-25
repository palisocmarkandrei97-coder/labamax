<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdminOrAssistant
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['admin', 'admin_assistant'])) {
            Log::warning('Unauthorized access attempt', [
                'user_id' => $user ? $user->id : null,
                'role' => $user ? $user->role : 'guest',
                'path' => $request->path(),
            ]);
            return redirect()->route('dashboard')->with('error', 'Unauthorized: Only admins and admin assistants can perform this action.');
        }
        return $next($request);
    }
}