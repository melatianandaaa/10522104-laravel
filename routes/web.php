<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PelangganController; // <-- Pastikan ini ter-import
use App\Http\Controllers\LoginController;

// --- RUTE PRODUK ---
Route::get('/produk', [ProdukController::class, 'index']);
Route::get('/produk/create', [ProdukController::class, 'create']);
Route::post('/produk/create', [ProdukController::class, 'store']);

// --- RUTE PELANGGAN ---
Route::get('/pelanggan', [PelangganController::class, 'index']);
Route::get('/pelanggan/create', [PelangganController::class, 'create']);
Route::post('/pelanggan/create', [PelangganController::class, 'store']);

Route::get('/login', [LoginController::class, 'index']);
Route::get('/redirect/google', [LoginController::class, 'redirectToGoogle']);
Route::get('/callback/google', [LoginController::class, 'googleCallback']);
Route::get('/auth/google/callback', [LoginController::class, 'handleGoogleCallback']);
Route::get('/', function () {return view('dashboard');});