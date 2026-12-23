<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\RentalAccessoryController;
use App\Http\Controllers\RentalItemController;
use App\Http\Controllers\RentalCategoryController;
use App\Http\Controllers\RentalDivisionController;
use App\Http\Controllers\RentalTransferController;
use App\Http\Controllers\RentalDivisiController;
use App\Http\Controllers\RentalStockMovementController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\ProblemController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\DebtServiceController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\MaintenanceAccessoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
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
        Route::get('/reports', [ReportController::class, 'index'])->middleware('role:superAdmin|manager|admin')->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->middleware('role:superAdmin|manager|admin')->name('reports.export');
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/{id}', [NotificationController::class, 'read'])->name('notifications.read');
        Route::resource('customers', CustomerController::class)->middleware('role:superAdmin|admin|manager');
        Route::get('/rentals', [RentalController::class, 'index'])->middleware('role:superAdmin|admin|manager|gudang')->name('rentals.index');
        Route::get('/rentals/{rental}', [RentalController::class, 'show'])->middleware('role:superAdmin|admin|manager|gudang')->name('rentals.show');
        Route::resource('rentals', RentalController::class)->except(['index', 'show'])->middleware('role:superAdmin|admin|manager');
        Route::resource('transfers', RentalTransferController::class)->only(['index','create','store','show']);
        Route::get('/rental-divisi', [RentalDivisiController::class, 'index'])->name('rental-divisi.index');
        Route::get('/rental-divisi/create', [RentalDivisiController::class, 'create'])->name('rental-divisi.create');
        Route::post('/rental-divisi', [RentalDivisiController::class, 'store'])->name('rental-divisi.store');
        Route::get('/rental-divisi/{rentalDivisi}', [RentalDivisiController::class, 'show'])->name('rental-divisi.show');
        Route::patch('/rental-divisi/{rentalDivisi}/approve', [RentalDivisiController::class, 'approve'])->middleware('role:superAdmin|manager|admin')->name('rental-divisi.approve');
        Route::patch('/rental-divisi/{rentalDivisi}/dispatch', [RentalDivisiController::class, 'dispatch'])->middleware('role:superAdmin|manager|admin|gudang')->name('rental-divisi.dispatch');
        Route::patch('/rental-divisi/{rentalDivisi}/return', [RentalDivisiController::class, 'returnLoan'])->middleware('role:superAdmin|manager|admin|gudang')->name('rental-divisi.return');
        Route::patch('/rental-divisi/{rentalDivisi}/reject', [RentalDivisiController::class, 'reject'])->middleware('role:superAdmin|manager|admin')->name('rental-divisi.reject');
        Route::patch('/transfers/{transfer}/approve', [RentalTransferController::class, 'approve'])->name('transfers.approve');
        Route::patch('/transfers/{transfer}/ship', [RentalTransferController::class, 'ship'])->name('transfers.ship');
        Route::patch('/transfers/{transfer}/receive', [RentalTransferController::class, 'receive'])->name('transfers.receive');
        Route::patch('/transfers/{transfer}/reject', [RentalTransferController::class, 'reject'])->name('transfers.reject');
        Route::post('/rentals/{rental}/debts', [DebtController::class, 'store'])->middleware('role:superAdmin|admin|manager')->name('rentals.debts.store');
        Route::delete('/rentals/{rental}/debts/{debt}', [DebtController::class, 'destroy'])->middleware('role:superAdmin|admin|manager')->name('rentals.debts.destroy');
        Route::post('/rentals/{rental}/problems', [ProblemController::class, 'store'])->name('rentals.problems.store');
        Route::get('/problems', [ProblemController::class, 'index'])->name('problems.index');
        Route::get('/maintenances', [MaintenanceController::class, 'index'])->name('maintenances.index');
        Route::get('/maintenances/create', [MaintenanceController::class, 'create'])->name('maintenances.create');
        Route::post('/maintenances', [MaintenanceController::class, 'store'])->name('maintenances.store');
        Route::patch('/maintenances/{maintenance}/start', [MaintenanceController::class, 'start'])->name('maintenances.start');
        Route::patch('/maintenances/{maintenance}/complete', [MaintenanceController::class, 'complete'])->name('maintenances.complete');
        Route::get('/services', [ServiceController::class, 'index'])->middleware('role:superAdmin|manager|admin')->name('services.index');
        Route::get('/services/create', [ServiceController::class, 'create'])->middleware('role:superAdmin|manager|admin')->name('services.create');
        Route::get('/services/{service}', [ServiceController::class, 'show'])->middleware('role:superAdmin|manager|admin')->name('services.show');
        Route::post('/services/{service}/payments', [DebtServiceController::class, 'store'])->middleware('role:superAdmin|manager|admin')->name('services.payments.store');
        Route::delete('/services/{service}/payments/{payment}', [DebtServiceController::class, 'destroy'])->middleware('role:superAdmin|manager|admin')->name('services.payments.destroy');
        Route::post('/services', [ServiceController::class, 'store'])->middleware('role:superAdmin|manager|admin')->name('services.store');
        Route::patch('/services/{service}/status', [ServiceController::class, 'updateStatus'])->middleware('role:superAdmin|manager|admin')->name('services.status');
        Route::get('/banks', [BankController::class, 'index'])->middleware('role:superAdmin|manager|admin')->name('banks.index');
        Route::post('/banks', [BankController::class, 'store'])->middleware('role:superAdmin|manager|admin')->name('banks.store');
        Route::delete('/banks/{bank}', [BankController::class, 'destroy'])->middleware('role:superAdmin|manager|admin')->name('banks.destroy');
        Route::get('/maintenance-accessories', [MaintenanceAccessoryController::class, 'index'])->name('maintenance-accessories.index');
        Route::get('/maintenance-accessories/create', [MaintenanceAccessoryController::class, 'create'])->name('maintenance-accessories.create');
        Route::post('/maintenance-accessories', [MaintenanceAccessoryController::class, 'store'])->name('maintenance-accessories.store');
        Route::patch('/maintenance-accessories/{maintenanceAccessory}/complete', [MaintenanceAccessoryController::class, 'complete'])->name('maintenance-accessories.complete');
        Route::patch('/problems/{problem}/resolve', [ProblemController::class, 'resolve'])->name('problems.resolve');
        Route::resource('accessories', RentalAccessoryController::class)->except(['show']);
        Route::get('/stock-movements', [RentalStockMovementController::class, 'index'])->name('stock-movements.index');
        Route::patch('/accessories/{accessory}/stock', [RentalAccessoryController::class, 'adjustStock'])->name('accessories.stock');
        Route::resource('items', RentalItemController::class)->except(['show']);
        Route::get('/categories', [RentalCategoryController::class, 'index'])->middleware('role:superAdmin|manager|admin')->name('categories.index');
        Route::post('/categories', [RentalCategoryController::class, 'store'])->middleware('role:superAdmin|manager|admin')->name('categories.store');
        Route::put('/categories/{category}', [RentalCategoryController::class, 'update'])->middleware('role:superAdmin|manager|admin')->name('categories.update');
        Route::delete('/categories/{category}', [RentalCategoryController::class, 'destroy'])->middleware('role:superAdmin|manager|admin')->name('categories.destroy');
        Route::get('/divisions', [RentalDivisionController::class, 'index'])->middleware('role:superAdmin|manager|admin')->name('divisions.index');
        Route::post('/divisions', [RentalDivisionController::class, 'store'])->middleware('role:superAdmin|manager|admin')->name('divisions.store');
        Route::put('/divisions/{division}', [RentalDivisionController::class, 'update'])->middleware('role:superAdmin|manager|admin')->name('divisions.update');
        Route::delete('/divisions/{division}', [RentalDivisionController::class, 'destroy'])->middleware('role:superAdmin|manager|admin')->name('divisions.destroy');
        Route::patch('/rentals/{rental}/approve', [RentalController::class, 'approve'])->middleware('role:superAdmin|admin|manager|gudang')->name('rentals.approve');
        Route::patch('/rentals/{rental}/return', [RentalController::class, 'returnRental'])->middleware('role:superAdmin|admin|manager|gudang')->name('rentals.return');
        Route::delete('/customers/{customer}/images', [CustomerController::class, 'deleteImage'])->middleware('role:superAdmin|admin|manager')->name('customers.images.destroy');
        Route::redirect('/home', '/dashboard')->name('home');
    });
