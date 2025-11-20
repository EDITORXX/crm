<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\BrokerController;
use App\Http\Controllers\BrokerEmployeeController;
use App\Http\Controllers\CompanyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them
| will be assigned to the "web" middleware group.
|
*/

// Public routes (no authentication required)
Route::get('/', function () {
    return redirect()->route('login');
});

// Test page for login links (development only)
Route::get('/test/login-links', function () {
    return view('test.login-links');
})->name('test.login-links');

// API route for fetching employees by broker (public for form)
Route::get('/api/brokers/{brokerId}/employees', function ($brokerId) {
    $employees = \App\Models\BrokerEmployee::where('broker_id', $brokerId)
        ->where('status', 'active')
        ->select('id', 'employee_name')
        ->get();
    
    return response()->json(['employees' => $employees]);
})->name('api.brokers.employees');

// Public Registration Routes
Route::get('/register/customer', [App\Http\Controllers\RegistrationController::class, 'showCustomerForm'])->name('registration.customer');
Route::post('/register/customer', [App\Http\Controllers\RegistrationController::class, 'registerCustomer']);

Route::get('/register/broker', [App\Http\Controllers\RegistrationController::class, 'showBrokerForm'])->name('registration.broker');
Route::post('/register/broker', [App\Http\Controllers\RegistrationController::class, 'registerBroker']);

// Authentication routes - Role-specific logins
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login']);

Route::get('/manager/login', [AuthController::class, 'showLoginForm'])->name('manager.login');
Route::post('/manager/login', [AuthController::class, 'login']);

Route::get('/broker/login', [AuthController::class, 'showLoginForm'])->name('broker.login');
Route::post('/broker/login', [AuthController::class, 'login']);

Route::get('/crm/login', [AuthController::class, 'showLoginForm'])->name('crm.login');
Route::post('/crm/login', [AuthController::class, 'login']);

// Default login route (redirects to CRM login)
Route::get('/login', function () {
    return redirect()->route('crm.login');
})->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated routes (require login)
Route::middleware(['auth', 'active'])->group(function () {
    
    // Dashboard (all roles)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    
    // API route for lead details (for modal) - must be before regular leads routes
    Route::get('/api/leads/{id}', [LeadController::class, 'show'])->name('api.leads.show');

    // Lead routes (all roles can access, but with different permissions)
    Route::prefix('leads')->name('leads.')->group(function () {
        Route::get('/', [LeadController::class, 'index'])->name('index');
        Route::get('/create', [LeadController::class, 'create'])->name('create');
        Route::post('/', [LeadController::class, 'store'])->name('store');
        Route::get('/{id}', [LeadController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [LeadController::class, 'edit'])->name('edit');
        Route::put('/{id}', [LeadController::class, 'update'])->name('update');
        Route::delete('/{id}', [LeadController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/status', [LeadController::class, 'updateStatus'])->name('status');
        Route::post('/{id}/force-unlock', [LeadController::class, 'forceUnlock'])->name('force-unlock');
        Route::get('/{id}/check-reassign', [LeadController::class, 'checkReassignPermission'])->name('check-reassign');
    });
    
    // Visit routes
    Route::prefix('visits')->name('visits.')->group(function () {
        Route::get('/', [VisitController::class, 'index'])->name('index');
        Route::get('/create/{customerId}', [VisitController::class, 'create'])->name('create');
        Route::post('/{customerId}', [VisitController::class, 'store'])->name('store');
        Route::put('/{customerId}', [VisitController::class, 'update'])->name('update');
    });
    
    // Broker routes
    Route::prefix('brokers')->name('brokers.')->group(function () {
        Route::get('/', [BrokerController::class, 'index'])->name('index');
        Route::get('/create', [BrokerController::class, 'create'])->name('create');
        Route::post('/', [BrokerController::class, 'store'])->name('store');
        Route::get('/{id}', [BrokerController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [BrokerController::class, 'edit'])->name('edit');
        Route::put('/{id}', [BrokerController::class, 'update'])->name('update');
        Route::delete('/{id}', [BrokerController::class, 'destroy'])->name('destroy');
        
        // Admin only routes
        Route::middleware('role:admin')->group(function () {
            Route::post('/{id}/verify', [BrokerController::class, 'verify'])->name('verify');
            Route::post('/{id}/reject', [BrokerController::class, 'reject'])->name('reject');
            Route::post('/{id}/assign-manager', [BrokerController::class, 'assignManager'])->name('assign-manager');
            Route::post('/{id}/remove-manager', [BrokerController::class, 'removeManager'])->name('remove-manager');
            Route::post('/{id}/status', [BrokerController::class, 'updateStatus'])->name('status');
        });
        
        // Broker Employee routes
        Route::prefix('{brokerId}/employees')->name('employees.')->group(function () {
            Route::get('/', [BrokerEmployeeController::class, 'index'])->name('index');
            Route::get('/create', [BrokerEmployeeController::class, 'create'])->name('create');
            Route::post('/', [BrokerEmployeeController::class, 'store'])->name('store');
            Route::get('/{id}', [BrokerEmployeeController::class, 'show'])->name('show');
            Route::post('/{id}/reset-pin', [BrokerEmployeeController::class, 'resetPin'])->name('reset-pin');
            Route::post('/{id}/activate', [BrokerEmployeeController::class, 'activate'])->name('activate');
            Route::post('/{id}/deactivate', [BrokerEmployeeController::class, 'deactivate'])->name('deactivate');
            Route::delete('/{id}', [BrokerEmployeeController::class, 'destroy'])->name('destroy');
        });
    });
    
    // Company routes (if needed)
    Route::prefix('companies')->name('companies.')->group(function () {
        Route::get('/', [CompanyController::class, 'index'])->name('index');
        Route::get('/create', [CompanyController::class, 'create'])->name('create');
        Route::post('/', [CompanyController::class, 'store'])->name('store');
        Route::get('/{id}', [CompanyController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [CompanyController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CompanyController::class, 'update'])->name('update');
        Route::delete('/{id}', [CompanyController::class, 'destroy'])->name('destroy');
    });
    
    // Notification routes
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [App\Http\Controllers\NotificationController::class, 'index'])->name('index');
        Route::post('/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('read');
        Route::post('/read-all', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('read-all');
        Route::get('/preferences', [App\Http\Controllers\NotificationController::class, 'preferences'])->name('preferences');
        Route::post('/preferences', [App\Http\Controllers\NotificationController::class, 'updatePreferences'])->name('preferences.update');
    });
    
    // Lock-in configuration routes (Admin only)
    Route::middleware('role:admin')->prefix('lockin')->name('lockin.')->group(function () {
        Route::get('/settings', [App\Http\Controllers\LockInConfigurationController::class, 'index'])->name('settings');
        Route::post('/settings', [App\Http\Controllers\LockInConfigurationController::class, 'update'])->name('settings.update');
    });

    // Form Configuration routes (Admin only)
    Route::middleware('role:admin')->prefix('admin/forms')->name('admin.forms.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\FormConfigurationController::class, 'index'])->name('index');
        Route::post('/fields', [App\Http\Controllers\Admin\FormConfigurationController::class, 'store'])->name('store');
        Route::get('/fields/{id}', [App\Http\Controllers\Admin\FormConfigurationController::class, 'show'])->name('show');
        Route::put('/fields/{id}', [App\Http\Controllers\Admin\FormConfigurationController::class, 'update'])->name('update');
        Route::delete('/fields/{id}', [App\Http\Controllers\Admin\FormConfigurationController::class, 'destroy'])->name('destroy');
        Route::post('/fields/{id}/toggle-visibility', [App\Http\Controllers\Admin\FormConfigurationController::class, 'toggleVisibility'])->name('toggle-visibility');
        Route::post('/reorder', [App\Http\Controllers\Admin\FormConfigurationController::class, 'reorder'])->name('reorder');
    });
});

