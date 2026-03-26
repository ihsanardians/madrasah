<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PpdbController;
use Illuminate\Support\Facades\Route;
use App\Models\Guru;
use App\Models\Murid;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ppdb', function () {
    return view('ppdb');
});

Route::post('/ppdb', [PpdbController::class, 'store'])
    ->name('ppdb.store')
    ->middleware('throttle:3,60');

Route::post('/ppdb', [PpdbController::class, 'store'])->name('ppdb.store');

Route::get('/dashboard', function () {
    // Mengambil data statistik dari database
    $total_guru = Guru::count();
    $total_murid = Murid::count();
    
    // Mengambil 5 data pendaftar terbaru diurutkan dari yang paling baru
    $murid_baru = Murid::orderBy('created_at', 'desc')->take(5)->get();

    return view('dashboard', compact('total_guru', 'total_murid', 'murid_baru'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
