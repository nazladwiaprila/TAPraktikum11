<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LoanController;

// ===================================
// BUKU: DAPAT DIAKSES TANPA LOGIN
// ===================================

Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{id}', [BookController::class, 'show']);
Route::get('/books/{id}/cover', [BookController::class, 'cover']);

// ===================================
// AUTHENTICATION: REGISTER DAN LOGIN
// ===================================

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ===================================
// ROUTE: WAJIB LOGIN
// ===================================

Route::middleware('auth:sanctum')->group(function () {

    // Buku
    Route::post('/books', [BookController::class, 'store']);
    Route::put('/books/{id}', [BookController::class, 'update']);
    Route::patch('/books/{id}', [BookController::class, 'update']);
    Route::delete('/books/{id}', [BookController::class, 'destroy']);
    Route::post('/books', [BookController::class, 'store']);

    // Peminjaman
    Route::get('/loans', [LoanController::class, 'index']);
    Route::get('/loans/{id}', [LoanController::class, 'show']);
    Route::post('/loans', [LoanController::class, 'store']);
    Route::put('/loans/{id}', [LoanController::class, 'update']);
    Route::patch('/loans/{id}', [LoanController::class, 'update']);
    Route::delete('/loans/{id}', [LoanController::class, 'destroy']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

});
