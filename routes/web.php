<?php

use App\Http\Controllers\BukuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/buku/new', [BukuController::class, 'form'])->name('form.buku');
Route::post('/buku/insert', [BukuController::class, 'store'])->name('form.simpan');
Route::get('/buku/data', [BukuController::class, 'data'])->name('data.buku');
Route::get('/buku/edit/{id}', [BukuController::class, 'edit'])->name('form.edit');
Route::put('/buku/update/{id}', [BukuController::class, 'update'])->name('buku.update');
Route::delete('/buku/delete/{id}', [BukuController::class, 'hapus'])->name('buku.hapus');

