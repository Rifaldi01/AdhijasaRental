<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('superadmin')->name('superadmin.')->group(function () {
    Route::redirect('/overview', '/dashboard')->name('overview');

    Route::resource('users', UserController::class)
        ->except(['show', 'destroy'])
        ->middleware('verified')
        ->names([
            'index' => 'users.index',
            'create' => 'users.create',
            'store' => 'users.store',
            'edit' => 'users.edit',
            'update' => 'users.update',
        ]);
});
