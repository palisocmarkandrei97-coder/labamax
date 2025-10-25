<?php

use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\DailySubmissionController;
use App\Http\Controllers\LaundryTransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AdminOrAssistant;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Defines the application's routes, including public, authentication, and
| protected routes for dashboard, transactions, inventory, and admin features.
*/

// Landing page
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('home');

// Authentication routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/csrf-token', [LoginController::class, 'getCsrfToken'])->name('csrf-token');

// Protected routes (require authentication)
Route::middleware(['auth'])->group(function () {
    // Dashboard (accessible to all authenticated users)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Transaction routes
    Route::prefix('transactions')->group(function () {
    // Shared routes
    Route::get('/', [LaundryTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/export', [LaundryTransactionController::class, 'export'])->name('transactions.export');
    Route::get('/{transaction}/history', [LaundryTransactionController::class, 'history'])->name('transactions.history')->whereNumber('transaction');
    Route::get('/{transaction}/details', [LaundryTransactionController::class, 'show'])->name('transactions.details')->whereNumber('transaction');
    Route::get('/{transaction}', [LaundryTransactionController::class, 'show'])->name('transactions.show')->whereNumber('transaction');

    // Staff-only routes
    Route::middleware(\App\Http\Middleware\StaffOnly::class)->group(function () {
            Route::get('/create', [LaundryTransactionController::class, 'create'])->name('transactions.create');
            Route::post('/', [LaundryTransactionController::class, 'store'])->name('transactions.store');
            Route::get('/{transaction}/edit', [LaundryTransactionController::class, 'edit'])->name('transactions.edit')->whereNumber('transaction');
            Route::match(['patch','post'], '/{transaction}', [LaundryTransactionController::class, 'update'])->name('transactions.update')->whereNumber('transaction');
            Route::get('/get-service-items', [LaundryTransactionController::class, 'getServiceItems'])->name('transactions.getServiceItems');
            Route::match(['patch','post'], '/{transaction}/start-washing', [LaundryTransactionController::class, 'startWashing'])->name('transactions.startWashing')->whereNumber('transaction');
            Route::match(['patch','post'], '/{transaction}/finish', [LaundryTransactionController::class, 'finish'])->name('transactions.finish')->whereNumber('transaction');
            Route::match(['patch','post'], '/{transaction}/mark-picked-up', [LaundryTransactionController::class, 'markPickedUp'])->name('transactions.markPickedUp')->whereNumber('transaction');
            Route::match(['patch','post'], '/{transaction}/mark-delivered', [LaundryTransactionController::class, 'markDelivered'])->name('transactions.markDelivered')->whereNumber('transaction');
            Route::match(['patch','post'], '/{transaction}/cancel', [LaundryTransactionController::class, 'destroy'])->name('transactions.cancel')->whereNumber('transaction');
            Route::get('/{transaction}/complain', [LaundryTransactionController::class, 'complain'])->name('transactions.complain')->whereNumber('transaction');
            Route::post('/{transaction}/complain', [LaundryTransactionController::class, 'createComplaint'])->name('transactions.createComplaint')->whereNumber('transaction');
            Route::post('/{transaction}/complain/{complaint}/respond', [LaundryTransactionController::class, 'respondComplaint'])->name('transactions.complain.respond')->whereNumber('transaction')->whereNumber('complaint');
        });

        // AJAX route
        Route::get('/closest-transaction-date', [LaundryTransactionController::class, 'getClosestTransactionDate'])->name('transactions.closest-date');
    });

    // Inventory routes (accessible to all authenticated users)
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/low', [InventoryController::class, 'lowInventory'])->name('inventory.low');

    // Customer routes (accessible to all authenticated users)
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::get('/customers/search-by-phone', [CustomerController::class, 'searchByPhone'])->name('customers.search-by-phone');
    Route::post('/customers/{customer}/award-points', [CustomerController::class, 'awardPoints'])->name('customers.award-points');
    Route::post('/customers/{customer}/redeem-points', [CustomerController::class, 'redeemPoints'])->name('customers.redeem-points');
    Route::get('/customers/{customer}/print-loyalty', [CustomerController::class, 'printLoyaltyCard'])->name('customers.print-loyalty');

    // Analytics route (accessible to admin, admin_assistant, and staff)
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');

    // Staff-only routes
    Route::middleware(\App\Http\Middleware\StaffOnly::class)->group(function () {
        Route::get('/daily-submissions/create', [DailySubmissionController::class, 'create'])->name('daily-submissions.create');
        Route::post('/daily-submissions', [DailySubmissionController::class, 'store'])->name('daily-submissions.store');
    });

    // Admin and admin_assistant routes
    Route::middleware(AdminOrAssistant::class)->group(function () {
        // Inventory management (write operations)
        Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
        Route::patch('/inventory/{item}', [InventoryController::class, 'update'])->name('inventory.update');
        Route::delete('/inventory/{item}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
        Route::patch('/inventory/{item}/decrement', [InventoryController::class, 'decrement'])->name('inventory.decrement');

        // Service types management
        Route::get('/services/inventory-items', [ServiceTypeController::class, 'getInventoryItemsByBranch'])->name('services.inventory-items');
        Route::resource('services', ServiceTypeController::class)->except(['show']);

        // Staff management
        Route::prefix('admin')->group(function () {
            Route::get('/register-staff', [StaffController::class, 'create'])->name('admin.register_staff.create');
            Route::post('/register-staff', [StaffController::class, 'store'])->name('admin.register_staff.store');
            Route::get('/register-staff/{staff}/edit', [StaffController::class, 'edit'])->name('admin.register_staff.edit');
            Route::put('/register-staff/{staff}', [StaffController::class, 'update'])->name('admin.register_staff.update');
            Route::delete('/register-staff/{staff}', [StaffController::class, 'destroy'])->name('admin.register_staff.destroy');
        });

        // Promo management (admin/admin assistant only)
        Route::get('/promos', [\App\Http\Controllers\PromoController::class, 'index'])->name('promos.index');
        Route::get('/promos/create', [\App\Http\Controllers\PromoController::class, 'create'])->name('promos.create');
        Route::post('/promos', [\App\Http\Controllers\PromoController::class, 'store'])->name('promos.store');
        Route::get('/promos/{promo}/edit', [\App\Http\Controllers\PromoController::class, 'edit'])->name('promos.edit');
        Route::put('/promos/{promo}', [\App\Http\Controllers\PromoController::class, 'update'])->name('promos.update');
        Route::delete('/promos/{promo}', [\App\Http\Controllers\PromoController::class, 'destroy'])->name('promos.destroy');
    });

    // Admin-only routes
    Route::middleware('can:isAdmin')->group(function () {
        // Branch management
        Route::resource('branches', BranchController::class);

        // Analytics export
        Route::get('/analytics/customers', [AnalyticsController::class, 'customerAnalytics'])->name('analytics.customers');
        Route::get('/analytics/export', [AnalyticsController::class, 'export'])->name('analytics.export');
        Route::get('/analytics/export-pdf', [AnalyticsController::class, 'exportPdf'])->name('analytics.export-pdf');

        // Customer management (admin-only actions)
        Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

        // Daily submissions (admin view)
    Route::get('/daily-submissions', [DailySubmissionController::class, 'index'])->name('daily-submissions.index');
    Route::get('/daily-submissions/{dailySubmission}', [DailySubmissionController::class, 'show'])->name('daily-submissions.show');
    // Bulk action endpoint to process selected submissions (AJAX or form)
    Route::post('/daily-submissions/bulk-add', [DailySubmissionController::class, 'bulkAdd'])->name('daily-submissions.bulkAdd');
    });

    // AJAX route for upcoming transactions notifications
    Route::get('/transactions/upcoming-notifications', [LaundryTransactionController::class, 'getUpcomingTransactions'])->name('transactions.upcoming-notifications');

    // Unread notifications for header bell
    Route::get('/notifications/unread', [\App\Http\Controllers\NotificationController::class, 'unread'])->name('notifications.unread');

    // Temporary import past transactions page
    Route::get('/transactions/import-past', [LaundryTransactionController::class, 'showImportPast'])->name('transactions.importPastPage');
    Route::post('/transactions/import-past', [LaundryTransactionController::class, 'importPast'])->name('transactions.importPast');
    Route::post('/transactions/import-past/manual', [LaundryTransactionController::class, 'importPastManual'])->name('transactions.importPastManual');
    Route::get('/transactions/import-past/template', [LaundryTransactionController::class, 'downloadTemplate'])->name('transactions.downloadTemplate');

    // Service type import from past transactions
    Route::post('/service-types/import-add', [App\Http\Controllers\ServiceTypeController::class, 'storeFromImport'])->name('serviceTypes.storeFromImport');

    // Complaints routes (listing and admin/assistant response)
    Route::get('/transactions/{transaction}/complaints', [LaundryTransactionController::class, 'complaints'])
        ->name('transactions.complaints');

    Route::get('/complaints/{transaction}/{complaint}/respond', [LaundryTransactionController::class, 'respond'])
        ->name('complaints.respond');

    Route::post('/complaints/{transaction}/{complaint}/respond', [LaundryTransactionController::class, 'submitResponse'])
        ->name('complaints.submitResponse');

    // Staff-only: complaint creation (keep inside staff middleware group)
    Route::middleware(\App\Http\Middleware\StaffOnly::class)->group(function () {
        Route::get('/transactions/{transaction}/complain', [LaundryTransactionController::class, 'complain'])->name('transactions.complain')->whereNumber('transaction');
        Route::post('/transactions/{transaction}/complain', [LaundryTransactionController::class, 'createComplaint'])->name('transactions.createComplaint')->whereNumber('transaction');
    });
});