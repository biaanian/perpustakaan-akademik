<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('buku', BukuController::class)->except(['show'])->parameters(['buku' => 'buku']);
Route::get('buku-export/pdf', [BukuController::class, 'exportPdf'])->name('buku.export.pdf');
Route::get('buku-export/excel', [BukuController::class, 'exportExcel'])->name('buku.export.excel');
Route::get('buku/{buku}/qrcode', [BukuController::class, 'qrcode'])->name('buku.qrcode');
Route::get('buku/{buku}/barcode', [BukuController::class, 'barcode'])->name('buku.barcode');
Route::resource('anggota', AnggotaController::class)->except(['show'])->parameters(['anggota' => 'anggota']);

Route::get('peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
Route::get('peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
Route::post('peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
Route::delete('peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');

Route::get('pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
Route::get('peminjaman/{peminjaman}/pengembalian', [PengembalianController::class, 'create'])->name('pengembalian.create');
Route::post('peminjaman/{peminjaman}/pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');

Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
