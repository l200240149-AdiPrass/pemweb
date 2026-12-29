<?php

/**
 * Daftar URL aplikasi. Rute publik menampilkan katalog; rute admin dilindungi middleware auth dan admin.
 */


use App\Http\Controllers\AdminController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/organisasi', [CatalogController::class, 'organizations'])->name('organizations');
Route::get('/organisasi/{organization}', [CatalogController::class, 'organization'])->name('organization');
Route::get('/kategori', [CatalogController::class, 'categories'])->name('categories');
Route::get('/kegiatan', [CatalogController::class, 'activities'])->name('activities');
Route::get('/kegiatan/{activity}', [CatalogController::class, 'activity'])->name('activity');
Route::get('/admin/login', [LoginController::class, 'show'])->name('login');
Route::post('/admin/login', [LoginController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::prefix('{jenis}')->where(['jenis' => 'kategori|organisasi|kegiatan'])->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/tambah', [AdminController::class, 'create'])->name('create');
        Route::post('/', [AdminController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminController::class, 'edit'])->whereNumber('id')->name('edit');
        Route::put('/{id}', [AdminController::class, 'update'])->whereNumber('id')->name('update');
        Route::get('/{id}/hapus', [AdminController::class, 'confirm'])->whereNumber('id')->name('confirm');
        Route::delete('/{id}', [AdminController::class, 'destroy'])->whereNumber('id')->name('destroy');
    });
});
