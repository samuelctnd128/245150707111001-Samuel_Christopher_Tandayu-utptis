<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/ping', function () {
    return response()->json(['message' => 'pong']);
});

// CRUD toko
Route::post('/store', [StoreController::class, 'addProduct']);
Route::get('/store', [StoreController::class, 'list']);
Route::get('/store/{id}', [StoreController::class, 'listById']);
Route::put('/store/{id}', [StoreController::class, 'updateProduct']);
Route::patch('/store/{id}', [StoreController::class, 'updateProduct']);
Route::delete('/store/{id}', [StoreController::class, 'deleteProduct']);