<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

// =========================
// Test Welcome Route
// =========================
Route::get('/', function () {
    return response()->json(['message' => 'Welcome to the API']);
});

// =========================
// Registration
// =========================
Route::post('/register', [RegisterController::class, 'register']);

// =========================
// Login / Logout
// =========================
Route::post('/login', [LoginController::class, 'login']);
Route::middleware('jwt.verify')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

// =========================
// Forgot Password
// =========================
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail']);
Route::post('/reset-password', [ResetPasswordController::class, 'reset']);

// =========================
// Protected Dashboard
// =========================
Route::middleware('auth:api')->get('/dashboard', function () {
    return response()->json(['message' => 'Welcome to your dashboard']);
});
