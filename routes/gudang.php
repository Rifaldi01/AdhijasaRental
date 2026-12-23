<?php

use Illuminate\Support\Facades\Route;

Route::prefix('gudang')->name('gudang.')->group(function () {
    Route::redirect('/overview', '/dashboard')->name('overview');
});
