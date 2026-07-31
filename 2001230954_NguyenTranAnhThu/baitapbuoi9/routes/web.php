<?php

use App\Http\Controllers\Admin\TinTucAdminController;
use App\Http\Controllers\TinTucController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TinTucController::class, 'index'])->name('tin.index');
Route::get('/danhmuc/{slug}', [TinTucController::class, 'theoDanhMuc'])->name('tin.theodanhmuc');
Route::get('/tin/{id}', [TinTucController::class, 'show'])->name('tin.show');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('tintuc', TinTucAdminController::class);
});
