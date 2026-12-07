<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterOrganizationController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/login', [LoginController::class, 'showForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterOrganizationController::class, 'showForm'])->name('register');
Route::post('/register', [RegisterOrganizationController::class, 'register']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // المرحلة الثالثة
    Route::resource('branches', BranchController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);

    // المرحلة الرابعة
    Route::get('assets/{asset}/card', [AssetController::class, 'card'])->name('assets.card');
    Route::resource('assets', AssetController::class);

    // المرحلة الخامسة
    Route::resource('maintenance', MaintenanceController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);

    // المرحلة السادسة: الجرد
    Route::get('inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
    Route::post('inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::get('inventory/{count}', [InventoryController::class, 'show'])->name('inventory.show');
    Route::post('inventory/{count}/scan', [InventoryController::class, 'scan'])->name('inventory.scan');
    Route::post('inventory/{count}/items/{item}', [InventoryController::class, 'toggle'])->name('inventory.toggle');
    Route::post('inventory/{count}/submit', [InventoryController::class, 'submit'])->name('inventory.submit');
    Route::post('inventory/{count}/approve', [InventoryController::class, 'approve'])->name('inventory.approve');
});
