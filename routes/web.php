<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AspirasiController;
use Illuminate\Support\Facades\Route;

// ======================
// HALAMAN AWAL
// ======================
Route::get('/', function () {
    return view('welcome');
});

// ======================
// 👤 USER (ANGGOTA)
// ======================

// daftar anggota
Route::get('/daftar', [AnggotaController::class, 'create']);
Route::post('/daftar', [AnggotaController::class, 'store']);

// ======================
// 💬 ASPIRASI
// ======================

Route::get('/aspirasi', [AspirasiController::class, 'create']);
Route::post('/aspirasi', [AspirasiController::class, 'store']);

// ======================
// 🛠️ ADMIN
// ======================

// dashboard
Route::get('/admin', [AdminController::class, 'index']);

// CRUD anggota (admin)
Route::resource('/admin/anggota', AnggotaController::class)->except(['create', 'store']);

// CRUD aspirasi (admin)
Route::resource('/admin/aspirasi', AspirasiController::class)->except(['create', 'store']);