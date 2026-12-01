<?php

use App\Http\Controllers\Api\ChatbotController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\KhaoSatController;

// Nạp các route dành cho admin:
require __DIR__ . '/admin.php';

// Authentication
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');
Route::get('refresh-csrf-token', function () {
    return response()->json([
        'csrf_token' => csrf_token(),
    ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
})->name('csrf.refresh');

// Route::prefix('api')->name('api.')->group(function () {
//     Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])->name('ask');
// });

// Public routes
Route::prefix('')->name('khao-sat.')->group(function () {
    Route::get('/', [KhaoSatController::class, 'index'])->name('index');
    Route::post('/{dotKhaoSat}', [KhaoSatController::class, 'store'])->name('store');
    Route::get('/review', [KhaoSatController::class, 'review'])->name('review');
    Route::get('/review-history/{phieuKhaoSat}', [KhaoSatController::class, 'reviewHistory'])->name('reviewHistory');
    Route::get('/thank-you', [KhaoSatController::class, 'thanks'])->name('thanks');
    Route::get('/{dotKhaoSat}', [KhaoSatController::class, 'show'])->name('show');
});