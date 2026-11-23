<?php

use App\Http\Controllers\MediaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// CRUD Standar & Pencarian Media
Route::apiResource('media', MediaController::class);

// Custom Action untuk Koleksi Pengguna
Route::get('/users/{user}/collection', [MediaController::class, 'userCollection']);
Route::post('/users/{user}/collection', [MediaController::class, 'addToCollection']);
Route::delete('/users/{user}/collection/{medium}', [MediaController::class, 'removeFromCollection']);
