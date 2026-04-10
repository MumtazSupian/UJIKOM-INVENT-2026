<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return response()->view('errors.404', [], 404);
})->name('login');

Route::get('/access-denied', function () {
    return view('errors.404');
});

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/unauthorized', function () {
    return response()->view('errors.404', [], 404);
});

// Admin 
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    });

    Route::prefix('admin')->name('admin.')->group(function () {
        // categories as resource
        Route::resource('categories', \App\Http\Controllers\CategoryController::class);
        Route::get('categories/edit/{category}', [\App\Http\Controllers\CategoryController::class, 'edit']);

    });
});

// Operator
Route::middleware(['auth', 'role:operator'])->group(function () {
    Route::get('/operator', function () {
        return view('operator.dashboard');
    });
});
