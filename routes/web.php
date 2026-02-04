<?php

use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/new-public-page', [MainController::class, 'newPublicPage'])->name('new_public_page');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// custom routes
Route::middleware(['auth'])->group(function() {
    Route::get('/new-page', [MainController::class, 'newPage'])->name('new_page');
    Route::get('/tests', [MainController::class, 'tests'])->name('tests');
});

require __DIR__.'/auth.php';
