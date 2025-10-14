<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ActivityTypeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Authentication Routes
Auth::routes();

// Protected Routes - Require Authentication
Route::middleware(['auth'])->group(function () {
    
    // Redirect root to activities index
    Route::get('/', function () {
        return redirect()->route('activities.index');
    });

    // Activity Routes
    Route::prefix('activities')->name('activities.')->group(function () {
        Route::get('/', [ActivityController::class, 'index'])->name('index');
        Route::post('/', [ActivityController::class, 'store'])->name('store');
        Route::put('/{activity}', [ActivityController::class, 'update'])->name('update');
        Route::get('/daily-view', [ActivityController::class, 'dailyView'])->name('daily-view');
        Route::get('/reports', [ActivityController::class, 'reports'])->name('reports');
    });

    // Activity Type Routes
    Route::resource('activity-types', ActivityTypeController::class)->except(['show', 'create', 'edit', 'destroy']);
});

// Home route for authenticated users
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');