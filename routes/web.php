<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterOrganizationController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetStatusRequestController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\ReportController;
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

    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::resource('branches', BranchController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);

    Route::get('assets-lookup', [AssetController::class, 'lookup'])->name('assets.lookup');
    Route::get('assets/{asset}/card', [AssetController::class, 'card'])->name('assets.card');
    Route::resource('assets', AssetController::class);

    // الصيانة: الموظف يطلب، المدير يعتمد، الموظف يستلم
    Route::get('maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
    Route::get('maintenance/create', [MaintenanceController::class, 'create'])->name('maintenance.create');
    Route::post('maintenance', [MaintenanceController::class, 'store'])->name('maintenance.store');
    Route::post('maintenance/{maintenance}/approve', [MaintenanceController::class, 'approve'])->name('maintenance.approve');
    Route::post('maintenance/{maintenance}/receive', [MaintenanceController::class, 'receive'])->name('maintenance.receive');

    // طلبات تغيير الحالة (تالف / تم التخلص منه): الموظف يطلب، المدير يوافق
    Route::get('asset-status', [AssetStatusRequestController::class, 'index'])->name('asset-status.index');
    Route::get('asset-status/create', [AssetStatusRequestController::class, 'create'])->name('asset-status.create');
    Route::post('asset-status', [AssetStatusRequestController::class, 'store'])->name('asset-status.store');
    Route::post('asset-status/{statusRequest}/approve', [AssetStatusRequestController::class, 'approve'])->name('asset-status.approve');
    Route::post('asset-status/{statusRequest}/reject', [AssetStatusRequestController::class, 'reject'])->name('asset-status.reject');

    Route::get('inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
    Route::post('inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::get('inventory/{count}', [InventoryController::class, 'show'])->name('inventory.show');
    Route::post('inventory/{count}/scan', [InventoryController::class, 'scan'])->name('inventory.scan');
    Route::post('inventory/{count}/submit', [InventoryController::class, 'submit'])->name('inventory.submit');
    Route::post('inventory/{count}/approve', [InventoryController::class, 'approve'])->name('inventory.approve');
    Route::post('inventory/{count}/reopen', [InventoryController::class, 'reopen'])->name('inventory.reopen');
    Route::post('inventory/{count}/hide', [InventoryController::class, 'hide'])->name('inventory.hide');
    Route::delete('inventory/{count}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
    Route::post('inventory/{count}/report', [InventoryController::class, 'report'])->name('inventory.report');
    Route::post('inventory/{count}/exceptions/{exception}/resolve', [InventoryController::class, 'resolve'])->name('inventory.resolve');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/{type}', [ReportController::class, 'show'])->name('reports.show');
});
