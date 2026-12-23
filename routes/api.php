<?php

use App\Http\Controllers\Api\IntegrationApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('integration/v1')
    ->middleware('integration.token')
    ->group(function () {
        Route::get('/catalog', [IntegrationApiController::class, 'catalog']);
        Route::post('/transfers', [IntegrationApiController::class, 'storeTransfer']);
        Route::get('/transfers/{uuid}', [IntegrationApiController::class, 'transferStatus']);
        Route::patch('/transfers/{uuid}/status', [IntegrationApiController::class, 'updateRemoteStatus']);
    });
