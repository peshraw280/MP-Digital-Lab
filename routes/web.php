<?php

use Illuminate\Support\Facades\Route;
use App\Models\HeroSection;
use App\Http\Controllers\Admin\HeroSectionController;
use App\Http\Controllers\Admin\WorkController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\ServiceController;

/*
|--------------------------------------------------------------------------
| Frontend
|--------------------------------------------------------------------------
*/

// Home page route
Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    // Hero Section
    Route::get('/hero', [HeroSectionController::class, 'edit'])->name('admin.hero.edit');
    Route::post('/hero', [HeroSectionController::class, 'update'])->name('admin.hero.update');

    // Works / Solutions Section
    Route::get('/works', [WorkController::class, 'index'])->name('admin.work.index');
    Route::get('/works/create', [WorkController::class, 'create'])->name('admin.work.create');
    Route::post('/works', [WorkController::class, 'store'])->name('admin.work.store');
    Route::get('/works/{work}/edit', [WorkController::class, 'edit'])->name('admin.work.edit');
    Route::put('/works/{work}', [WorkController::class, 'update'])->name('admin.work.update');
    Route::delete('/works/{work}', [WorkController::class, 'destroy'])->name('admin.work.destroy');

    // Services Section
    Route::get('/services', [ServiceController::class, 'index'])->name('admin.services.index');
    Route::get('/services/create', [ServiceController::class, 'create'])->name('admin.services.create');
    Route::post('/services', [ServiceController::class, 'store'])->name('admin.services.store');
    Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])->name('admin.services.edit');
    Route::put('/services/{service}', [ServiceController::class, 'update'])->name('admin.services.update');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');

    // About Section
Route::get('/about', [App\Http\Controllers\Admin\AboutSectionController::class, 'edit'])->name('admin.about.edit');
Route::post('/about', [App\Http\Controllers\Admin\AboutSectionController::class, 'update'])->name('admin.about.update');

// About Reasons
Route::get('/about/reasons', [App\Http\Controllers\Admin\AboutReasonController::class, 'index'])->name('admin.about.reasons.index');
Route::get('/about/reasons/create', [App\Http\Controllers\Admin\AboutReasonController::class, 'create'])->name('admin.about.reasons.create');
Route::post('/about/reasons', [App\Http\Controllers\Admin\AboutReasonController::class, 'store'])->name('admin.about.reasons.store');
Route::get('/about/reasons/{reason}/edit', [App\Http\Controllers\Admin\AboutReasonController::class, 'edit'])->name('admin.about.reasons.edit');
Route::put('/about/reasons/{reason}', [App\Http\Controllers\Admin\AboutReasonController::class, 'update'])->name('admin.about.reasons.update');
Route::delete('/about/reasons/{reason}', [App\Http\Controllers\Admin\AboutReasonController::class, 'destroy'])->name('admin.about.reasons.destroy');


});
