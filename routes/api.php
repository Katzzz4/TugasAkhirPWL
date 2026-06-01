<?php

use App\Http\Controllers\APIController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [APIController::class, 'login']);
Route::get('/book', [APIController::class, 'books'])->middleware('auth:sanctum');
Route::post('/book', [APIController::class, 'store'])->middleware('auth:sanctum');
Route::match(['put', 'patch'], '/book/{id}', [APIController::class, 'update'])->middleware('auth:sanctum');
Route::delete('/book/{id}', [APIController::class, 'destroy'])->middleware('auth:sanctum');
