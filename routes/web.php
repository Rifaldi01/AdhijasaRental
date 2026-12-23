<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\RentalAccessoryController;
use App\Http\Controllers\RentalItemController;
use App\Http\Controllers\RentalCategoryController;
use App\Http\Controllers\RentalDivisionController;
use App\Http\Controllers\RentalTransferController;
use App\Http\Controllers\RentalStockMovementController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\ProblemController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\DebtServiceController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\MaintenanceAccessoryController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Auth::routes([
    'verify' => true,
    'register' => false,
]);

Route::middleware(['auth', 'verified', 'role:superAdmin|admin|manager|gudang'])
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/{id}', [NotificationController::class, 'read'])->name('notifications.read');
        Route::resource('customers', CustomerController::class)->middleware('role:superAdmin|admin|manager');
        Route::resource('rentals', RentalController::class)->middleware('role:superAdmin|admin|manager');
        Route::post('/rentals/{rental}/debts', [DebtController::class, 'store'])->middleware('role:superAdmin|admin|manager')->name('rentals.debts.store');
        Route::delete('/rentals/{rental}/debts/{debt}', [DebtController::class, 'destroy'])->middleware('role:superAdmin|admin|manager')->name('rentals.debts.destroy');
        Route::post('/rentals/{rental}/problems', [ProblemController::class, 'store'])->name('rentals.problems.store');
        Route::get('/problems', [ProblemController::class, 'index'])->name('problems.index');
        Route::get('/maintenances', [MaintenanceController::class, 'index'])->name('maintenances.index');
        Route::get('/maintenances/create', [MaintenanceController::class, 'create'])->name('maintenances.create');
        Route::post('/maintenances', [MaintenanceController::class, 'store'])->name('maintenances.store');
        Route::patch('/maintenances/{maintenance}/start', [MaintenanceController::class, 'start'])->name('maintenances.start');
        Route::patch('/maintenances/{maintenance}/complete', [MaintenanceController::class, 'complete'])->name('maintenances.complete');
        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/services/create', [ServiceController::class, 'create'])->name('services.create');
        Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');
        Route::post('/services/{service}/payments', [DebtServiceController::class, 'store'])->name('services.payments.store');
        Route::delete('/services/{service}/payments/{payment}', [DebtServiceController::class, 'destroy'])->name('services.payments.destroy');
        Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
        Route::patch('/services/{service}/status', [ServiceController::class, 'updateStatus'])->name('services.status');
        Route::get('/banks', [BankController::class, 'index'])->name('banks.index');
        Route::post('/banks', [BankController::class, 'store'])->name('banks.store');
        Route::delete('/banks/{bank}', [BankController::class, 'destroy'])->name('banks.destroy');
        Route::get('/maintenance-accessories', [MaintenanceAccessoryController::class, 'index'])->name('maintenance-accessories.index');
        Route::get('/maintenance-accessories/create', [MaintenanceAccessoryController::class, 'create'])->name('maintenance-accessories.create');
        Route::post('/maintenance-accessories', [MaintenanceAccessoryController::class, 'store'])->name('maintenance-accessories.store');
        Route::patch('/maintenance-accessories/{maintenanceAccessory}/complete', [MaintenanceAccessoryController::class, 'complete'])->name('maintenance-accessories.complete');
        Route::patch('/problems/{problem}/resolve', [ProblemController::class, 'resolve'])->name('problems.resolve');
        Route::resource('accessories', RentalAccessoryController::class)->except(['show']);
        Route::get('/stock-movements', [RentalStockMovementController::class, 'index'])->name('stock-movements.index');
        Route::patch('/accessories/{accessory}/stock', [RentalAccessoryController::class, 'adjustStock'])->name('accessories.stock');
        Route::resource('items', RentalItemController::class)->except(['show']);
        Route::get('/categories', [RentalCategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [RentalCategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [RentalCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [RentalCategoryController::class, 'destroy'])->name('categories.destroy');
        Route::get('/divisions', [RentalDivisionController::class, 'index'])->name('divisions.index');
        Route::post('/divisions', [RentalDivisionController::class, 'store'])->name('divisions.store');
        Route::put('/divisions/{division}', [RentalDivisionController::class, 'update'])->name('divisions.update');
        Route::delete('/divisions/{division}', [RentalDivisionController::class, 'destroy'])->name('divisions.destroy');
        Route::patch('/rentals/{rental}/approve', [RentalController::class, 'approve'])->middleware('role:superAdmin|admin|manager')->name('rentals.approve');
        Route::patch('/rentals/{rental}/return', [RentalController::class, 'returnRental'])->middleware('role:superAdmin|admin|manager|gudang')->name('rentals.return');
        Route::delete('/customers/{customer}/images', [CustomerController::class, 'deleteImage'])->name('customers.images.destroy');
        Route::redirect('/home', '/dashboard')->name('home');
    });
