<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\BorrowingController;
use App\Http\Middleware\RoleMiddleware;

// Cek user login
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);

// Categories: admin CRUD, user cuma lihat
Route::middleware(['auth:sanctum', RoleMiddleware::class . ':admin,user'])->group(function () {
    Route::get('/categories', [CategoryController::class, 'index']);
     Route::get('/categories/{id}', [CategoryController::class, 'show']); // admin & user bisa lihat

    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::post('/categories', [CategoryController::class, 'store']);  // admin tambah
        Route::put('/categories/{id}', [CategoryController::class, 'update']); // admin update
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']); // admin hapus
    });
});

// Books: admin CRUD, user cuma lihat
Route::middleware(['auth:sanctum', RoleMiddleware::class . ':admin,user'])->group(function () {
    Route::get('/books', [BookController::class, 'index']);
    Route::get('/books/{id}', [BookController::class, 'show']); // semua bisa lihat

    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::post('/books', [BookController::class, 'store']);   // admin tambah
        Route::put('/books/{id}', [BookController::class, 'update']); // admin update
        Route::delete('/books/{id}', [BookController::class, 'destroy']); // admin hapus
    });
});

// Borrowings / Peminjaman
Route::middleware(['auth:sanctum', RoleMiddleware::class . ':admin,user'])->group(function () {
    // Semua user & admin bisa lihat daftar peminjaman
    Route::get('/borrows', [BorrowingController::class, 'index']);
    Route::get('/borrows/{id}', [BorrowingController::class, 'show']);

    // Semua user & admin bisa buat peminjaman untuk dirinya sendiri
    Route::post('/borrows', [BorrowingController::class, 'store']);

    // Update / delete: admin bebas, user cuma peminjaman sendiri
    Route::put('/borrows/{id}', [BorrowingController::class, 'update']);
    Route::delete('/borrows/{id}', [BorrowingController::class, 'destroy']);
});
