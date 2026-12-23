<?php

use Illuminate\Support\Facades\Route;

Route::prefix('manager')->name('manager.')->group(function () {
    Route::redirect('/overview', '/dashboard')->name('overview');
});
