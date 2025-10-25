<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use App\Http\Controllers\LaundryTransactionController;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot()
    {
        // Define the 'isAdmin' Gate
        Gate::define('isAdmin', function ($user) {
            return $user->role === 'admin';
        });

        // Use Bootstrap 5 for pagination
        Paginator::useBootstrapFive();

        // View composer for closest transaction date in layouts.app
        View::composer('layouts.app', function ($view) {
            if (Auth::check()) {
                $controller = new LaundryTransactionController();
                $closestDate = $controller->getClosestTransactionDate();
                $view->with('closestTransactionDate', $closestDate);
            }
        });
    }
}