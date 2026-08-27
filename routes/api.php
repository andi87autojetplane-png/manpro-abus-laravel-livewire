<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegionController;
use App\Http\Controllers\Api\CompanyRegistrationController;

Route::post('/v1/login', [AuthController::class, 'login']);
// Endpoint Pengambilan Wilayah berjenjang (Tanpa Auth)
Route::get('/regions/provinces', [RegionController::class, 'getProvinces']);
Route::get('/regions/cities/{provinceCode}', [RegionController::class, 'getCities']);
Route::get('/regions/districts/{cityCode}', [RegionController::class, 'getDistricts']);
Route::get('/regions/villages/{districtCode}', [RegionController::class, 'getVillages']);

// Endpoint Registrasi Perusahaan dan User
Route::post('/register-company', [CompanyRegistrationController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/v1/logout', [AuthController::class, 'logout']);

    Route::get('/v1/me', function (Request $request) {
        return response()->json([
            'user' => $request->user()->load('company'),
            'roles' => $request->user()->getRoleNames()
        ]);
    });
});
