<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\NewsController;
use App\Http\Controllers\BookmarkController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PostController;

// ==========================================
// ROUTE PENGUNJUNG / FRONTEND
// ==========================================

// Halaman utama
Route::get('/', [NewsController::class, 'home'])
    ->name('home');

// Pencarian berita
Route::get('/cari', [NewsController::class, 'search'])
    ->name('news.search');

// Detail berita
Route::get('/berita/{post:slug}', [NewsController::class, 'show'])
    ->name('news.show');

// Berita berdasarkan kategori
Route::get('/kategori/{category:slug}', [NewsController::class, 'category'])
    ->name('news.category');

// ==========================================
// ROUTE BOOKMARK (TANPA LOGIN)
// ==========================================

// Halaman daftar bookmark
Route::get('/bookmark', [BookmarkController::class, 'index'])
    ->name('bookmarks.index');

// Tambah atau hapus bookmark
Route::post('/berita/{post:slug}/bookmark', [BookmarkController::class, 'toggle'])
    ->name('bookmarks.toggle');

// ==========================================
// ROUTE ADMIN
// ==========================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // CRUD kategori
        Route::resource('categories', CategoryController::class)
            ->except('show');

        // CRUD berita
        Route::resource('posts', PostController::class)
            ->except('show');
    });
