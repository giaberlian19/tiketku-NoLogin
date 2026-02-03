<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('halaman');
})->name('halaman');



Route::resource('ferry', App\Http\Controllers\FerryController::class);
Route::resource('bus', App\Http\Controllers\busController::class);
Route::resource('kereta', App\Http\Controllers\keretaController::class);
Route::resource('pesawat', App\Http\Controllers\pesawatController::class);