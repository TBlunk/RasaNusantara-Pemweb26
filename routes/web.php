<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MenuController;

Route::get('/', function () {
    return redirect('/kategori');
});

// Kategori
Route::get('/kategori', [KategoriController::class, 'index']);
Route::get('/kategori/tambah', [KategoriController::class, 'create']);
Route::post('/kategori/store', [KategoriController::class, 'store']);
Route::get('/kategori/edit/{id}', [KategoriController::class, 'edit']);
Route::put('/kategori/update/{id}', [KategoriController::class, 'update']);
Route::get('/kategori/hapus/{id}', [KategoriController::class, 'delete']);
Route::get('/kategori/destroy/{id}', [KategoriController::class, 'destroy']);

// Menu
Route::get('/menu', [MenuController::class, 'index']);
Route::get('/menu/tambah', [MenuController::class, 'create']);
Route::post('/menu/store', [MenuController::class, 'store']);
Route::get('/menu/edit/{id}', [MenuController::class, 'edit']);
Route::put('/menu/update/{id}', [MenuController::class, 'update']);
Route::get('/menu/hapus/{id}', [MenuController::class, 'delete']);
Route::get('/menu/destroy/{id}', [MenuController::class, 'destroy']);
Route::get('/menu/cetak', [MenuController::class, 'cetak']);
