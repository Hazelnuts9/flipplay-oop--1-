<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// CRUD Media: index, show, store, update, destroy
// parameters() memastikan nama parameter route tetap {media}
// (supaya Route Model Binding cocok dengan "Media $media" di Controller)
Route::apiResource('media', MediaController::class)
    ->parameters(['media' => 'media']);

// Pengguna: cukup lihat daftar & detail
Route::apiResource('users', UserController::class)
    ->only(['index', 'show']);

// Custom action: koleksi media milik pengguna (mengubah relasi pivot media_user)
Route::get('users/{user}/collection', [UserController::class, 'collection']);
Route::post('users/{user}/collection', [UserController::class, 'addToCollection']);
Route::delete('users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);