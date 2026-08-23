<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/v1/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/v1/logout', [AuthController::class, 'logout']);

    Route::get('/v1/me', function (Request $request) {
        return response()->json([
            'user' => $request->user()->load('company'),
            'roles' => $request->user()->getRoleNames()
        ]);
    });
});
