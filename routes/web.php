<?php

use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Livewire\LandingPage;
use App\Http\Controllers\Api\RegionController;
use App\Http\Controllers\Api\CompanyRegistrationController;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\ResetPassword;
use App\Livewire\Company\PendingStatus;
use App\Livewire\Admin\CompanyApproval;
use App\Livewire\Auth\RegisterCompany;

// Endpoint Pengambilan Wilayah berjenjang (Tanpa Auth)
Route::get('/regions/provinces', [RegionController::class, 'getProvinces']);
Route::get('/regions/cities/{provinceCode}', [RegionController::class, 'getCities']);
Route::get('/regions/districts/{cityCode}', [RegionController::class, 'getDistricts']);
Route::get('/regions/villages/{districtCode}', [RegionController::class, 'getVillages']);

// Endpoint Registrasi Perusahaan dan User
Route::get('/register-company', RegisterCompany::class)->name('register.company');
 Route::get('/company/pending', PendingStatus::class)->name('company.pending');

Route::get('/forgot-password', ForgotPassword::class)->middleware('guest')->name('password.request');
Route::get('/reset-password/{token}', ResetPassword::class)->middleware('guest')->name('password.reset');

Route::middleware(['auth', 'company.approved'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware(['auth', 'role:super-admin|system-support|system-auditor'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/companies', CompanyApproval::class)->name('admin.companies');
});


Route::get('/', LandingPage::class)->name('home');

Route::get('/login', Login::class)->name('login');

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

     // Tambahan: dashboard khusus admin internal
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard'); // sesuaikan dengan view yang ada
    })->name('admin.dashboard');
});
