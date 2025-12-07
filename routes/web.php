<?php

use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\UserController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

// Routes d'inscription simplifiées
Route::get('/inscription', [InscriptionController::class, 'show'])->name('inscription.show');
Route::post('/inscription/process', [InscriptionController::class, 'process'])->name('inscription.process');

// Routes pour les demandes de service
Route::post('/service-request', [ServiceRequestController::class, 'store'])->name('service-request.store');

// ========== ROUTES D'AUTHENTIFICATION ==========
// UNIQUEMENT CE BLOC - PAS DE DOUBLONS
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::post('/check-email', [AuthController::class, 'checkEmailAvailability']);
    Route::post('/email/verify', [AuthController::class, 'verifyEmail']);
    Route::post('/email/resend', [AuthController::class, 'resendVerificationCode']);
    Route::post('/password/email', [AuthController::class, 'sendPasswordResetCode']);
    Route::post('/password/verify', [AuthController::class, 'verifyPasswordResetCode']);
    Route::post('/password/reset', [AuthController::class, 'resetPassword']);
});

// ========== ROUTES PROTÉGÉES ==========
Route::middleware(['auth:sanctum'])->group(function () {
    // API
    Route::get('/user', function (\Illuminate\Http\Request $request) {
        return response()->json($request->user());
    });
    
    // Pages web
    Route::get('/mon-compte', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/mon-profil', [UserController::class, 'profile'])->name('user.profile');
    Route::post('/mon-profil', [UserController::class, 'updateProfile'])->name('user.profile.update');
});

// ========== ROUTES PUBLIQUES ==========
Route::get('/confirmation', function () {
    return view('confirmation');
})->name('confirmation');

// PAS DE ROUTES EN DOUBLE