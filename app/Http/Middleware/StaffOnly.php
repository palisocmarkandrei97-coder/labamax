<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class StaffOnly
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('StaffOnly middleware executed', [
            'user' => auth()->check() ? auth()->user()->id : 'Unauthenticated',
            'role' => auth()->check() ? auth()->user()->role : 'None',
            'session_id' => $request->session()->getId(),
            'csrf_token' => $request->session()->token(),
            'route' => $request->path(),
        ]);

        if (auth()->check() && auth()->user()->role === 'staff') {
            Log::info('User is staff, proceeding.', [
                'user_id' => auth()->user()->id,
                'role' => auth()->user()->role,
            ]);
            return $next($request);
        }

        Log::info('User is not staff or unauthenticated, aborting with 403.', [
            'user' => auth()->check() ? auth()->user()->id : 'Unauthenticated',
            'role' => auth()->check() ? auth()->user()->role : 'None',
        ]);
        abort(403, 'Unauthorized action: Only staff can perform this action.');
    }
}