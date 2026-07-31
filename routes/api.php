<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Core\AccessController;

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/access/validate', [AccessController::class, 'validar']);
});
