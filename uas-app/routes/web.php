<?php

use App\Http\Controllers\TransaksiPeminjamanController;
use Illuminate\Support\Facades\Route;

Route::resource('transaksi', TransaksiPeminjamanController::class);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function(){
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'peran:admin'])->group(function() {
    Route::get('/peminjaman', [TransaksiPeminjamanController::class, 'index'])->name('transaksi.index');
});

Route::middleware(['auth', 'peran:admin,anggota'])->group(function () {
    Route::resource('transaksi', TransaksiPeminjamanController::class);
});