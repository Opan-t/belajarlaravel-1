<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GambarAlatApiController;

Route::get('/gambar-alat', [GambarAlatApiController::class, 'index']);
Route::post('/gambar-alat', [GambarAlatApiController::class, 'store']);
Route::put('/gambar-alat/{id}', [GambarAlatApiController::class, 'update']);
Route::delete('/gambar-alat/{id}', [GambarAlatApiController::class, 'destroy']);
