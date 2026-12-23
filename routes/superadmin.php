<?php

use Illuminate\Support\Facades\Route;

Route::prefix('superadmin')->name('superadmin.')->group(function () {
    Route::redirect('/overview', '/dashboard')->name('overview');
});
