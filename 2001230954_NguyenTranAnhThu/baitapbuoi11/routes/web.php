<?php

use App\Http\Controllers\Admin\TinTucAdminController;
use App\Http\Controllers\Admin\DanhMucController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\TinTucController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TinTucController::class, 'index'])->name('tin.index');
Route::get('/danhmuc/{slug}', [TinTucController::class, 'theoDanhMuc'])->name('tin.theodanhmuc');
Route::get('/tin/{id}', [TinTucController::class, 'show'])->name('tin.show');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.dashboard'))->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('tin', TinTucAdminController::class);
    Route::resource('danhmuc', DanhMucController::class);
    Route::post('tin/{tin}/restore', [TinTucAdminController::class, 'restore'])->name('tin.restore');
    Route::delete('tin/{tin}/force', [TinTucAdminController::class, 'forceDelete'])->name('tin.force-delete');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
