<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AtmController;

Route::get('/', function () {
    return view('peta');
});

Route::get('/about', function () {  
    return view('about');
});

Route::get('/atm/tambah', [AtmController::class, 'tambahForm']);
Route::get('/atm/{id}/edit', [AtmController::class, 'editForm']); 
Route::put('/atm/{id}', [AtmController::class, 'update']);
Route::get('/dashboard', [AtmController::class, 'dashboard']);

Route::prefix('api')->group(function () {
    Route::get('/atm', [AtmController::class, 'index']);
    Route::post('/atm', [AtmController::class, 'store']);
    Route::delete('/atm/{id}', [AtmController::class, 'destroy']);
    Route::get('/analisis', [AtmController::class, 'analisis']);
    Route::get('/nearest', [AtmController::class, 'nearest']);
});