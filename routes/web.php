<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\PeriodController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\PostController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('periods', PeriodController::class);
        Route::resource('members', MemberController::class);
        Route::resource('posts', PostController::class);

        // Route Pengaturan Website (Admin)
        Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');

        // Route Galeri (Album & Photo)
        Route::resource('albums', App\Http\Controllers\Admin\AlbumController::class);
        Route::post('albums/{album}/photos', [App\Http\Controllers\Admin\PhotoController::class, 'store'])->name('albums.photos.store');
        Route::delete('photos/{photo}', [App\Http\Controllers\Admin\PhotoController::class, 'destroy'])->name('photos.destroy');
        Route::resource('heroes', App\Http\Controllers\Admin\HeroController::class)->except(['show']);
        Route::resource('aspirations', App\Http\Controllers\Admin\AspirationController::class)->only(['index', 'show', 'destroy']);
    });
});

// Route untuk halaman detail berita
// {slug} adalah placeholder variable yang akan dikirim ke controller
Route::get('/berita', [HomeController::class, 'posts'])->name('posts.index');
Route::get('/berita/{slug}', [HomeController::class, 'show'])->name('posts.show');

// Route Galeri Publik
Route::get('/galeri', [App\Http\Controllers\GalleryController::class, 'index'])->name('gallery.index');
Route::get('/galeri/{slug}', [App\Http\Controllers\GalleryController::class, 'show'])->name('gallery.show');

// Route Serap Aspirasi
Route::get('/serap-aspirasi', [App\Http\Controllers\AspirationController::class, 'create'])->name('aspirations.create');
Route::post('/serap-aspirasi', [App\Http\Controllers\AspirationController::class, 'store'])->name('aspirations.store');

// Route Tentang Kami
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');

// Route Anggota Publik
Route::get('/anggota', [HomeController::class, 'members'])->name('members.index');

require __DIR__ . '/auth.php';
