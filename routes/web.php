<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\SuperAdminUserController;
use App\Http\Controllers\SuperAdminCanteenController;
use App\Http\Controllers\ProfileController;

// Public routes
Route::get('/', function () {
    return Auth::check() ? redirect('dashboard') : redirect('login');
});

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.store');

Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.store');

// Protected routes - All authenticated users
Route::middleware('auth')->group(function () {
    // Main dashboard (redirects based on role)
    Route::get('dashboard', function () {
        $role = Auth::user()?->role?->name;
        
        return match($role) {
            'siswa' => redirect('siswa/dashboard'),
            'admin_kantin' => redirect('admin/dashboard'),
            'super_admin' => redirect('superadmin/dashboard'),
            default => redirect('login'),
        };
    })->name('dashboard');

    // Profile routes (same for all roles)
    Route::get('profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('pengaturan', [ProfileController::class, 'settings'])->name('profile.settings');
    Route::put('profil/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('pengaturan/update', [ProfileController::class, 'updateSettings'])->name('profile.update-settings');
    
    // Logout
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
});

// SISWA (Student) Routes
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('menus', [SiswaController::class, 'menus'])->name('menus');
    Route::get('pesanan', [SiswaController::class, 'orders'])->name('orders');
    Route::post('pesanan/store', [SiswaController::class, 'storeOrder'])->name('orders.store');
    Route::put('pesanan/{order}/cancel', [SiswaController::class, 'cancelOrder'])->name('orders.cancel');
    Route::get('saldo', [SiswaController::class, 'balance'])->name('balance');
});

// ADMIN KANTIN Routes
Route::middleware(['auth', 'role:admin_kantin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('menus', AdminMenuController::class);
    Route::resource('orders', AdminOrderController::class)->only(['index', 'show', 'update']);
    Route::get('laporan', [AdminController::class, 'reports'])->name('reports');
});

// SUPER ADMIN Routes
Route::middleware(['auth', 'role:super_admin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('users', SuperAdminUserController::class);
    Route::resource('canteens', SuperAdminCanteenController::class);
    Route::get('reports', [SuperAdminController::class, 'reports'])->name('reports');
    Route::get('settings', [SuperAdminController::class, 'settings'])->name('settings');
});
