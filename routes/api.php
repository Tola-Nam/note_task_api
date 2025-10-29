<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ListNoteController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:api')->group(function () {
    // crud category
    Route::get('category/all', [CategoryController::class, 'allCategories']);
    Route::get('category', [CategoryController::class, 'index']);
    Route::post('category', [CategoryController::class, 'store']);
    Route::get('category/{id}', [CategoryController::class, 'show']);
    Route::put('category/{category_id}', [CategoryController::class, 'update']);
    Route::delete('category/{category_id}', [CategoryController::class, 'destroy']);

    // crud nore list
    Route::get('/notes', [ListNoteController::class, 'index']);
    Route::get('/notes/{id}', [ListNoteController::class, 'show']);
    Route::post('/notes', [ListNoteController::class, 'store']);
    Route::put('/notes/{id}', [ListNoteController::class, 'update']);
    Route::delete('/notes/{id}', [ListNoteController::class, 'destroy']);
});
