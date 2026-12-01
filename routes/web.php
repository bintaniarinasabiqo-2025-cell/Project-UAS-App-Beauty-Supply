<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PenjualanController;

// ====================================================
// 1. HALAMAN LOGIN & LOGOUT
// ====================================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ====================================================
// 2. HALAMAN UTAMA (/) -> CEK LOGIN DULU -> MASTER DATA (7 VIEW)
// ====================================================
Route::get('/', function () {
    if (!session()->has('id_user')) {
        return redirect()->route('login');
    }
    return app(MasterController::class)->index();
})->name('master.index');

// CUD Master Barang (Lengkap: Tambah, Edit Detail & Status, Hapus)
Route::post('/barang/store', [MasterController::class, 'storeBarang'])->name('barang.store');
Route::post('/barang/update', [MasterController::class, 'updateBarang'])->name('barang.update');
Route::post('/barang/update-harga', [MasterController::class, 'updateHarga'])->name('barang.updateHarga');
Route::post('/katalog/status', [MasterController::class, 'ubahStatus'])->name('katalog.status');
Route::post('/katalog/hapus', [MasterController::class, 'nonaktifkanBarang'])->name('katalog.hapus');

// CUD Master Vendor
Route::post('/vendor/store', [MasterController::class, 'storeVendor'])->name('vendor.store');
Route::post('/vendor/update', [MasterController::class, 'updateVendor'])->name('vendor.update');
Route::post('/vendor/hapus', [MasterController::class, 'destroyVendor'])->name('vendor.destroy');

// CUD Master Satuan
Route::post('/satuan/store', [MasterController::class, 'storeSatuan'])->name('satuan.store');
Route::post('/satuan/update', [MasterController::class, 'updateSatuan'])->name('satuan.update');
Route::post('/satuan/hapus', [MasterController::class, 'destroySatuan'])->name('satuan.destroy');

// CUD Master Margin Penjualan
Route::post('/margin/store', [MasterController::class, 'storeMargin'])->name('margin.store');
Route::post('/margin/update', [MasterController::class, 'updateMargin'])->name('margin.update');
Route::post('/margin/hapus', [MasterController::class, 'destroyMargin'])->name('margin.destroy');

// CUD Master User (Khusus Superadmin)
Route::post('/user/store', [MasterController::class, 'storeUser'])->name('user.store');
Route::post('/user/update', [MasterController::class, 'updateUser'])->name('user.update');
Route::post('/user/hapus', [MasterController::class, 'destroyUser'])->name('user.destroy');

// CUD Master Role (Khusus Superadmin)
Route::post('/role/store', [MasterController::class, 'storeRole'])->name('role.store');
Route::post('/role/update', [MasterController::class, 'updateRole'])->name('role.update');
Route::post('/role/hapus', [MasterController::class, 'destroyRole'])->name('role.destroy');

// ====================================================
// 3. HALAMAN PENGADAAN (/pengadaan) - WAJIB LOGIN
// ====================================================
Route::get('/pengadaan', [PengadaanController::class, 'index'])->name('pengadaan.index');
Route::post('/pengadaan/store', [PengadaanController::class, 'store'])->name('pengadaan.store');
Route::post('/pengadaan/setujui', [PengadaanController::class, 'setujui'])->name('pengadaan.setujui');
Route::post('/pengadaan/hapus', [PengadaanController::class, 'destroy'])->name('pengadaan.destroy');

// ====================================================
// 4. HALAMAN PENERIMAAN (/penerimaan) - WAJIB LOGIN
// ====================================================
Route::get('/penerimaan', [PenerimaanController::class, 'index'])->name('penerimaan.index');
Route::post('/penerimaan/store', [PenerimaanController::class, 'store'])->name('penerimaan.store');

// ====================================================
// 5. HALAMAN PENJUALAN (/penjualan) - WAJIB LOGIN
// ====================================================
Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
Route::post('/penjualan/store', [PenjualanController::class, 'store'])->name('penjualan.store');

// ====================================================
// 6. HALAMAN KARTU STOK (/kartu-stok) - WAJIB LOGIN
// ====================================================
Route::get('/kartu-stok', [MasterController::class, 'kartuStok'])->name('kartustok.index');
