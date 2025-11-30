<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AudreysprelovedController;

Route::get('/', function () {
    return redirect('/barang'); 
});
Route::get('/barang', [AudreysprelovedController::class, 'index']);
Route::get('/barang/create', [AudreysprelovedController::class, 'create']);
Route::post('/barang', [AudreysprelovedController::class, 'store']);
Route::get('/barang/{id}/edit', [AudreysprelovedController::class, 'edit']);
Route::put('/barang/{id}', [AudreysprelovedController::class, 'update']);
Route::get('/barang/{id}', [AudreysprelovedController::class, 'show']);
Route::delete('/barang/{id}', [AudreysprelovedController::class, 'destroy']);
