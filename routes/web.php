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
        
        Route::resource('categories', \App\Http\Controllers\CategoryController::class);
        Route::get('categories/edit/{category}', [\App\Http\Controllers\CategoryController::class, 'edit']);

        Route::get('items/export', [\App\Http\Controllers\ItemController::class, 'export'])->name('items.export');
        Route::get('items/lending', [\App\Http\Controllers\ItemController::class, 'lending'])->name('items.lending');
        Route::resource('items', \App\Http\Controllers\ItemController::class);

        Route::get('users/operator', [\App\Http\Controllers\UserController::class, 'operator'])->name('users.operator');
        Route::get('users/export', [\App\Http\Controllers\UserController::class, 'export'])->name('users.export');
        Route::resource('users', \App\Http\Controllers\UserController::class);
        Route::post('users/{user}/reset', [\App\Http\Controllers\UserController::class, 'resetPassword'])->name('users.reset');
        Route::get('users/edit/{id}', [\App\Http\Controllers\UserController::class, 'edit']);

    });
});

// Operator
Route::middleware(['auth', 'role:operator'])->group(function () {
    Route::get('/operator', function () {
        return view('operator.dashboard');
    });

    Route::prefix('operator')->name('operator.')->group(function () {
        Route::get('items', [\App\Http\Controllers\ItemController::class, 'operatorIndex'])->name('items.index');

        Route::get('lendings/export', [\App\Http\Controllers\LendingController::class, 'export'])->name('lendings.export');
        Route::resource('lendings', \App\Http\Controllers\LendingController::class)->only(['index', 'create', 'store', 'destroy']);
        Route::post('lendings/{lending}/returned', [\App\Http\Controllers\LendingController::class, 'returned'])->name('lendings.returned');

        Route::get('users/edit', [\App\Http\Controllers\UserController::class, 'operatorEdit'])->name('users.edit');
        Route::put('users', [\App\Http\Controllers\UserController::class, 'operatorUpdate'])->name('users.update');
    });
});
