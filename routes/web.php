<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LostItemController;
use App\Http\Controllers\FoundItemController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\PasswordResetController;

// ==========================
// CLAIM / PENGAJUAN KLAIM
// ==========================

Route::middleware('auth')->group(function () {

    Route::get(
        '/claims/{lostId}/{foundId}/create',
        [ClaimController::class, 'create']
    )->name('claims.create');

    Route::post(
        '/claims/{lostId}/{foundId}',
        [ClaimController::class, 'store']
    )->name('claims.store');

});

// ==========================
// HALAMAN UTAMA
// ==========================

Route::get('/', function () {
    return view('welcome');
});

// ==========================
// AUTHENTICATION
// ==========================

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// ==========================
// LUPA PASSWORD
// ==========================

Route::get('/forgot-password', [
    PasswordResetController::class,
    'showForgotForm'
])->name('password.request');

Route::post('/forgot-password', [
    PasswordResetController::class,
    'sendResetLink'
])->name('password.email');

Route::get('/reset-password/{token}', [
    PasswordResetController::class,
    'showResetForm'
])->name('password.reset');

Route::post('/reset-password', [
    PasswordResetController::class,
    'resetPassword'
])->name('password.update');

// ==========================
// LOST ITEMS
// ==========================

Route::get('/lost-items', [LostItemController::class, 'index'])
    ->name('lost-items.index');

Route::middleware('auth')->group(function () {
    Route::get('/lost-items/create', [LostItemController::class, 'create'])
        ->name('lost-items.create');

    Route::post('/lost-items', [LostItemController::class, 'store'])
        ->name('lost-items.store');
});

// ==========================
// MATCHING BARANG
// ==========================

Route::get('/lost-items/{id}/matches', [MatchController::class, 'show'])
    ->name('lost-items.matches');

// ==========================
// FOUND ITEMS
// ==========================

Route::get('/found-items', [FoundItemController::class, 'index'])
    ->name('found-items.index');

Route::middleware('auth')->group(function () {
    Route::get('/found-items/create', [FoundItemController::class, 'create'])
        ->name('found-items.create');

    Route::post('/found-items', [FoundItemController::class, 'store'])
        ->name('found-items.store');
});
