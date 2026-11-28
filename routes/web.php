<?php

use App\Http\Controllers\Admin\ArtistProfileController;
use App\Http\Controllers\Admin\PhotoController;
use App\Http\Controllers\Admin\SingleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/sencillos/{single:slug}', [PublicController::class, 'showSingle'])->name('singles.show');
Route::get('/sencillos/{single:slug}/descargar', [PublicController::class, 'downloadSingle'])->name('singles.download');

Route::get('/dashboard', function () {
    return redirect()->route('admin.singles.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/artist', [ArtistProfileController::class, 'edit'])->name('artist.edit');
    Route::put('/artist', [ArtistProfileController::class, 'update'])->name('artist.update');
    Route::post('/photos', [PhotoController::class, 'store'])->name('photos.store');
    Route::delete('/photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');
    Route::resource('singles', SingleController::class)->except(['show']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
