<?php
use App\Http\Controllers\HaloController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "Hello World!";
});
Route::get('/halo', function () {
  return view('halo');
    });

    Route::get('/halo', [HaloController::class, 'perkenalan']);
    Route::get('/produk', [ProdukController::class, 'list']);

