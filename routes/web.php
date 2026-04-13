<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ItemsController;
use App\Http\Controllers\AdminsController;
use App\Http\Controllers\OperatorsController;
use App\Http\Controllers\LendingsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\AuthController;

  Route::middleware('guest')->group(function () {

    Route::get('/', function () {
        return view('pages.auth.signin', ['title' => 'Sign In']);
    })->name('signin');

    Route::post('/login', [AuthController::class, 'login'])->name('login');

});

// Admin only
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('categories', CategoriesController::class)->only('index', 'create', 'store', 'edit', 'update', 'destroy');
    Route::resource('items', ItemsController::class)->only('index', 'create', 'store', 'edit', 'update', 'destroy');
    Route::get('/items/{id}/lending', [ItemsController::class, 'lending'])
    ->name('items.lending');
    Route::resource('admins', AdminsController::class)->only('index', 'create', 'store', 'edit', 'update', 'destroy');
    Route::resource('operators', OperatorsController::class)->only('index', 'create', 'store', 'edit', 'update', 'destroy');

    Route::get('/export-items', [ItemsController::class, 'export'])->name('export-items');
    Route::get('/export-admins', [AdminsController::class, 'export'])->name('export-admins');
    Route::get('/export-operators', [OperatorsController::class, 'export'])->name('export-operators');

    Route::post('/operators/{id}/reset-password', [OperatorsController::class, 'resetPassword'])
    ->name('operators.reset-password');
});

// Staff only
Route::middleware(['auth', 'role:staff'])->group(function () {
    Route::resource('lendings', LendingsController::class)->only('index', 'create', 'store', 'edit', 'update', 'destroy');
    Route::get('/items-staff', [ItemsController::class, 'staff'])->name('items-staff');

    Route::get('/edit-user', [OperatorsController::class, 'edit'])->name('edit-user');
    Route::put('/edit-user', [OperatorsController::class, 'update'])->name('edit-user.update');



    Route::get('/export-lending', [LendingsController::class, 'export'])->name('export-lending');

});

// Untuk yg sudah login
Route::middleware('auth')->group(function () {
    // dashboard pages
    Route::get('/dashboard', function () {
        return view('pages.dashboard.dashboard', ['title' => 'Dashboard']);
    })->name('dashboard');


});

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
