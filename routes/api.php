<?php

use App\Http\Controllers\SensorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/posts', [PostController::class, 'index']);
Route::post('/posts', [PostController::class, 'store']);
Route::get('/posts/{id}', [PostController::class, 'show']);
Route::put('/posts/{id}', [PostController::class, 'update']);
Route::delete('/posts/{id}', [PostController::class, 'destroy']);

// Sensors

Route::get('/sensors', [SensorController::class, 'index']);

// 2. Menyimpan data sensor baru
Route::post('/sensors', [SensorController::class, 'store']);

// 3. Mendapatkan data sensor tunggal berdasarkan ID
Route::get('/sensors/{id}', [SensorController::class, 'show']);

// 4. Mengubah data sensor berdasarkan ID
Route::put('/sensors/{id}', [SensorController::class, 'update']);

// 5. Menghapus data sensor berdasarkan ID
Route::delete('/sensors/{id}', [SensorController::class, 'destroy']);