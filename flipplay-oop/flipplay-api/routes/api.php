<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

// ===================== PUBLIC (tanpa token) =====================
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::apiResource('media', MediaController::class)
    ->only(['index', 'show'])
    ->parameters(['media' => 'media']);

// ===================== PROTECTED (wajib token -> auth:api) =====================
Route::middleware('auth:api')->group(function () {

    // Semua user yang sudah login (user & creator)
    Route::prefix('auth')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });

    // Koleksi pribadi: pemilik diambil dari token, bukan dari URL
    Route::get('collection', [CollectionController::class, 'index']);
    Route::post('collection', [CollectionController::class, 'store']);
    Route::delete('collection/{media}', [CollectionController::class, 'destroy']);

    // CREATOR STUDIO: hanya role creator (urutan: auth:api dulu, baru role:creator)
    Route::middleware('role:creator')
        ->prefix('creator')
        ->name('creator.')
        ->group(function () {
            Route::apiResource('media', MediaController::class)
                ->parameters(['media' => 'media']);
        });
});