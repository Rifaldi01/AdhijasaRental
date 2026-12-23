<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('integration/v1')
    ->middleware('integration.token')
    ->group(function () {
        Route::get('/catalog', [\\App\\Http\\Controllers\\Api\\IntegrationApiController::class, 'catalog']);
        Route::post('/transfers', [\\App\\Http\\Controllers\\Api\\IntegrationApiController::class, 'storeTransfer']);
        Route::get('/transfers/{uuid}', [\\App\\Http\\Controllers\\Api\\IntegrationApiController::class, 'transferStatus']);
    });
