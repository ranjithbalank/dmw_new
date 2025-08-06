<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PermissionController;

// Public welcome page (for guests)
Route::get('/', function () {
    return view('welcome');
});

// Authenticated dashboard
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// All other routes require authentication
Route::middleware(['auth'])->group(function () {

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Resource routes
    Route::resource('units', UnitController::class);
    Route::resource('departments', DepartmentController::class);
    Route::resource('permissions', PermissionController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('user-roles', UserRoleController::class)->only(['index', 'create', 'store', 'destroy']);

    // Authenticated home route (optional)
    Route::get('/home', function () {
        return view('home');
    })->name('home');
});

// This includes login, register, forgot password, etc.
require __DIR__.'/auth.php';
