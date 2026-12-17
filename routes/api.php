<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\BarangController;
use App\Http\Controllers\Api\DetailBarangController;
use App\Http\Controllers\Api\PenyewaanController;
use App\Http\Controllers\Api\DetailPenyewaanController;
use App\Http\Controllers\Api\PembayaranController;


// ==========================================
// AUTHENTICATION
// ==========================================

Route::prefix('auth')->group(function () {

    Route::post('/register', [AuthController::class, 'register']);

    Route::post('/login-admin', [AuthController::class, 'loginAdmin']);

    Route::post('/login-pelanggan', [AuthController::class, 'loginPelanggan']);

    Route::middleware('auth:sanctum')->post(
        '/logout',
        [AuthController::class, 'logout']
    );
});


// ==========================================
// ADMIN DAN PELANGGAN
// ==========================================

Route::middleware('auth:sanctum')->group(function () {

    // ======================================
    // KATALOG BARANG
    // ======================================

    Route::get('/barang', [BarangController::class, 'index']);

    Route::get('/barang/{barang}', [BarangController::class, 'show']);


    // ======================================
    // PENYEWAAN
    // ======================================

    // Menampilkan penyewaan.
    // Controller membedakan data admin dan pelanggan.
    Route::get('/penyewaan', [PenyewaanController::class, 'index']);

    // Pelanggan membuat permintaan penyewaan.
    Route::post('/penyewaan', [PenyewaanController::class, 'store']);


    // ======================================
    // PEMBAYARAN PELANGGAN
    // ======================================

    Route::get(
        '/pembayaran-pelanggan',
        [PembayaranController::class, 'pembayaranPelanggan']
    );


    // ======================================
    // DETAIL PENYEWAAN
    // ======================================

    Route::post(
        '/detail-penyewaan',
        [DetailPenyewaanController::class, 'store']
    );
});


// ==========================================
// ADMIN ONLY
// ==========================================

Route::middleware(['auth:sanctum', 'admin'])->group(function () {

    // ======================================
    // KATEGORI
    // ======================================

    Route::apiResource('kategori', KategoriController::class);


    // ======================================
    // BARANG
    // ======================================

    Route::apiResource('barang', BarangController::class)
        ->except(['index', 'show']);


    // ======================================
    // DETAIL BARANG
    // ======================================

    Route::apiResource('detail-barang', DetailBarangController::class);


    // ======================================
    // PENYEWAAN
    // ======================================

    Route::get(
        '/penyewaan/{penyewaan}',
        [PenyewaanController::class, 'show']
    );

    Route::match(
        ['put', 'patch'],
        '/penyewaan/{penyewaan}',
        [PenyewaanController::class, 'update']
    );

    Route::delete(
        '/penyewaan/{penyewaan}',
        [PenyewaanController::class, 'destroy']
    );


    // ======================================
    // PENGEMBALIAN
    // ======================================

    Route::post(
        '/penyewaan/{id}/pengembalian',
        [PenyewaanController::class, 'pengembalian']
    );


    // ======================================
    // DETAIL PENYEWAAN
    // ======================================

    Route::get(
        '/detail-penyewaan',
        [DetailPenyewaanController::class, 'index']
    );

    Route::get(
        '/detail-penyewaan/{detail_penyewaan}',
        [DetailPenyewaanController::class, 'show']
    );

    Route::match(
        ['put', 'patch'],
        '/detail-penyewaan/{detail_penyewaan}',
        [DetailPenyewaanController::class, 'update']
    );

    Route::delete(
        '/detail-penyewaan/{detail_penyewaan}',
        [DetailPenyewaanController::class, 'destroy']
    );


    // ======================================
    // PEMBAYARAN ADMIN
    // ======================================

    Route::apiResource('pembayaran', PembayaranController::class);
});