<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResepController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', [ResepController::class, 'index']);
Route::get('/cari', [ResepController::class, 'cari']);
Route::get('/detail/{id}', [ResepController::class, 'detail']);
Route::get('/kategori', [ResepController::class, 'kategori']);
Route::get('/kategori/{nama}', [ResepController::class, 'filter']);
