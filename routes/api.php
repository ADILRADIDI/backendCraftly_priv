<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Controller;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::middleware('api')->group(function () {
//     Route::get('/blogs', [BlogController::class, 'index']);
//     Route::post('/blogs', [BlogController::class, 'store']);
//     Route::get('/blogs/{id}', [BlogController::class, 'show']);
//     Route::put('/blogs/{id}', [BlogController::class, 'update']);
//     Route::delete('/blogs/{id}', [BlogController::class, 'destroy']);
// });

Route::get('/blogs', [BlogController::class, 'index']);
Route::post('/blogs', [BlogController::class, 'store']);
Route::get('/blogs/{id}', [BlogController::class, 'show']);
    Route::put('/blogs/{id}', [BlogController::class, 'update']);
    Route::delete('/blogs/{id}', [BlogController::class, 'destroy']);
