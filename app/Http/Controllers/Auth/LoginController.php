<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    /**
     * Show the login form.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            Log::info('User logged in', [
                'user' => auth()->user()->name,
                'user_id' => auth()->user()->id,
                'role' => auth()->user()->role,
                'session_id' => $request->session()->getId(),
                'csrf_token' => $request->session()->token(),
            ]);
            return redirect()->intended($this->redirectTo());
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Log the user out.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Log::info('Logout request received', [
            'user' => auth()->user() ? auth()->user()->name : 'No user',
            'user_id' => auth()->user() ? auth()->user()->id : 'None',
            'role' => auth()->user() ? auth()->user()->role : 'None',
            'session_id' => $request->session()->getId(),
            'csrf_token' => $request->session()->token(),
            'request_token' => $request->input('_token'),
            'session_data' => $request->session()->all(),
            'request_headers' => $request->headers->all(),
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Log::info('Logout successful, redirecting to login', [
            'new_session_id' => $request->session()->getId(),
        ]);

        return redirect()->route('login');
    }

    /**
     * Get a fresh CSRF token.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCsrfToken(Request $request)
    {
        Log::info('CSRF token requested', [
            'session_id' => $request->session()->getId(),
            'csrf_token' => $request->session()->token(),
        ]);

        return response()->json([
            'token' => $request->session()->token(),
        ]);
    }

    /**
     * Where to redirect users after login.
     *
     * @return string
     */
    protected function redirectTo()
    {
        return route('dashboard');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except(['logout', 'getCsrfToken']);
    }
}