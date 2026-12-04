<?php

use App\Http\Controllers\DosenController;
use App\Http\Controllers\FrontendDosenController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dahsboard', function () {
    return view('dahsboard');
})->middleware(['auth', 'verified'])->name('dashboard');



Route::resource('registrasi', RegistrasiController::class)->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/formcari', [FrontendDosenController::class, 'formcari'])->name('dosen.formcari');
Route::get('/cari', [FrontendDosenController::class, 'cari'])->name('dosen.cari');
// Route::resource('dosen', DosenController::class); //CRUD untuk dosen

require __DIR__.'/auth.php';
