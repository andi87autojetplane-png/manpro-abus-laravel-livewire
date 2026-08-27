<?php

use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Livewire\LandingPage;
use App\Http\Controllers\Api\RegionController;
use App\Http\Controllers\Api\CompanyRegistrationController;
use App\Livewire\Auth\RegisterCompany;

// Endpoint Pengambilan Wilayah berjenjang (Tanpa Auth)
Route::get('/regions/provinces', [RegionController::class, 'getProvinces']);
Route::get('/regions/cities/{provinceCode}', [RegionController::class, 'getCities']);
Route::get('/regions/districts/{cityCode}', [RegionController::class, 'getDistricts']);
Route::get('/regions/villages/{districtCode}', [RegionController::class, 'getVillages']);

// Endpoint Registrasi Perusahaan dan User
Route::get('/register-company', RegisterCompany::class)->name('register.company');


Route::get('/', LandingPage::class)->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/login');
    })->name('logout');

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
