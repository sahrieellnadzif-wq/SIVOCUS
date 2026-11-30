<?php

use App\Http\Controllers\Api\MockBridgeApiController;
use Illuminate\Support\Facades\Route;

// Endpoint Bridge API v2 (Sesuai Postman Collection eCampuz)
Route::prefix('v2')->group(function () {
    Route::post('/portal/login', [MockBridgeApiController::class, 'login']);
    Route::get('/profil', [MockBridgeApiController::class, 'profile']);
});
