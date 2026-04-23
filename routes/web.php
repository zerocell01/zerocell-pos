<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\ServisController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\SparepartController;

Route::get('/', function () {
    return view('welcome');
});


// ============================
// LOGIN
// ============================

Route::get('/login',[AuthController::class,'login']);
Route::post('/login',[AuthController::class,'proses']);
Route::get('/logout',[AuthController::class,'logout']);


// ============================
// DASHBOARD
// ============================

Route::get('/dashboard',[DashboardController::class,'index'])->middleware('admin');


// ============================
// BARANG
// ============================

Route::get('/barang',[BarangController::class,'index'])->middleware('admin');
Route::get('/barang/tambah',[BarangController::class,'create'])->middleware('admin');
Route::post('/barang/simpan',[BarangController::class,'store'])->middleware('admin');
Route::get('/barang/edit/{id}',[BarangController::class,'edit'])->middleware('admin');
Route::post('/barang/update/{id}',[BarangController::class,'update'])->middleware('admin');
Route::get('/barang/hapus/{id}',[BarangController::class,'hapus'])->middleware('admin');
Route::get('/barang/export', [BarangController::class, 'export']);


// ============================
// PENJUALAN (POS BARU)
// ============================

Route::get('/kasir-pos',[PosController::class,'index']);
Route::post('/kasir-pos/simpan',[PosController::class,'simpan']);
Route::get('/kasir-pos/edit/{id}',[PosController::class,'edit']);
Route::post('/kasir-pos/update/{id}',[PosController::class,'update']);
Route::get('/kasir-pos/hapus/{id}',[PosController::class,'hapus']);
Route::get('/kasir-pos/detail/{id}',[PosController::class,'detail']);
Route::get('/struk/{id}', [PosController::class, 'struk']);
Route::get('/kasir-pos/cari', [PosController::class,'cari']);

// ============================
// PEMASUKAN
// ============================

Route::get('/pemasukan',[PemasukanController::class,'index'])->middleware('admin');
Route::post('/pemasukan/simpan',[PemasukanController::class,'store'])->middleware('admin');
Route::get('/pemasukan/edit/{id}',[PemasukanController::class,'edit'])->middleware('admin');
Route::post('/pemasukan/update/{id}',[PemasukanController::class,'update'])->middleware('admin');
Route::get('/pemasukan/hapus/{id}',[PemasukanController::class,'hapus'])->middleware('admin');


// ============================
// PENGELUARAN
// ============================

Route::get('/pengeluaran',[PengeluaranController::class,'index'])->middleware('admin');
Route::post('/pengeluaran/simpan',[PengeluaranController::class,'store'])->middleware('admin');
Route::get('/pengeluaran/edit/{id}',[PengeluaranController::class,'edit'])->middleware('admin');
Route::post('/pengeluaran/update/{id}',[PengeluaranController::class,'update'])->middleware('admin');
Route::get('/pengeluaran/hapus/{id}',[PengeluaranController::class,'hapus'])->middleware('admin');


// ============================
// LAPORAN
// ============================

Route::get('/laporan',[LaporanController::class,'index'])->middleware('admin');


// ============================
// KASIR
// ============================

Route::get('/kasir',[KasirController::class,'index'])->middleware('admin');
Route::post('/kasir/simpan',[KasirController::class,'store'])->middleware('admin');
Route::get('/kasir/edit/{id}',[KasirController::class,'edit'])->middleware('admin');
Route::post('/kasir/update/{id}',[KasirController::class,'update'])->middleware('admin');
Route::get('/kasir/hapus/{id}',[KasirController::class,'hapus'])->middleware('admin');


// ============================
// SERVIS HP
// ============================

Route::get('/servis',[ServisController::class,'index'])->middleware('admin');
Route::post('/servis/simpan',[ServisController::class,'store'])->middleware('admin');
Route::get('/servis/edit/{id}',[ServisController::class,'edit'])->middleware('admin');
Route::post('/servis/update/{id}',[ServisController::class,'update'])->middleware('admin');
Route::get('/servis/hapus/{id}',[ServisController::class,'hapus'])->middleware('admin');


// ============================
// STRUK POS
// ============================

Route::get('/struk/{id}',[PosController::class,'struk'])->middleware('admin');


// ============================
// SPAREPART
// ============================
Route::get('/sparepart',[SparepartController::class,'index']);
Route::post('/sparepart/simpan',[SparepartController::class,'store']);
Route::get('/sparepart/edit/{id}',[SparepartController::class,'edit']);
Route::post('/sparepart/update/{id}',[SparepartController::class,'update']);
Route::get('/sparepart/hapus/{id}',[SparepartController::class,'hapus']);

// ============================
// BACK-UP DATABASE
// ============================
Route::get('/backup', [App\Http\Controllers\BackupController::class, 'backup']);


Route::get('/dashboard/detail', [DashboardController::class, 'detailTanggal']);

Route::get('/dashboard/weekly', [DashboardController::class, 'weeklyDetail'])->middleware('admin');

Route::post('/dashboard/update-target', [DashboardController::class, 'updateTarget']);
Route::post('/dashboard/update-target-bulanan', [DashboardController::class, 'updateTargetBulanan']);