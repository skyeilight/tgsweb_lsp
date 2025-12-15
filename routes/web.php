<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LspController;

// --- LOGIN ---
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// --- LOGOUT ---
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- HALAMAN WEBSITE ---
Route::get('/', [LspController::class, 'index'])->name('beranda');
Route::get('/profil', [LspController::class, 'profil']);
Route::get('/asesor', [LspController::class, 'struktur']);
Route::get('/skema', [LspController::class, 'skema']);
Route::get('/jadwal', [LspController::class, 'jadwal']);
Route::get('/pengumuman', [LspController::class, 'pengumuman'])->name('pengumuman');
