<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::get('/tambah', [MahasiswaController::class, 'create']);
Route::post('/simpan', [MahasiswaController::class, 'store']);
Route::get('/edit/{id}', [MahasiswaController::class, 'edit']);
Route::post('/update/{id}', [MahasiswaController::class, 'update']);
Route::post('/hapus/{id}', [MahasiswaController::class, 'destroy']);

Route::get('/books', [BookController::class, 'index']);

Route::get('/books/create', [BookController::class, 'create']);

Route::post('/books/store', [BookController::class, 'store']);

Route::get('/books/edit/{id}', [BookController::class, 'edit']);

Route::post('/books/update/{id}', [BookController::class, 'update']);
Route::post('/books/delete/{id}', [BookController::class, 'destroy']);