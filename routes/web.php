<?php

use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\MesFormationsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\UserController;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
})->name('home'); // Ajoutez un nom à cette route

Route::get('/home', function () {
    return view('home');
});

// Routes d'inscription (publiques)
Route::get('/inscription', [InscriptionController::class, 'show'])->name('inscription.show');
Route::post('/inscription/process', [InscriptionController::class, 'process'])->name('inscription.process');

// Routes pour les demandes de service
Route::post('/service-request', [ServiceRequestController::class, 'store'])->name('service-request.store');

// ========== ROUTES D'AUTHENTIFICATION ==========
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

// AJOUTEZ CETTE ROUTE ESSENTIELLE POUR LA PAGE DE CONNEXION
Route::get('/login', function () {
    return redirect('/')->with('info', 'Veuillez vous connecter');
})->name('login'); // Ceci définit la route nommée 'login'

// ========== ROUTES PROTÉGÉES ==========
// OPTION 1: Utilisez 'auth' au lieu de 'auth:sanctum' pour l'authentification web
Route::middleware(['auth'])->group(function () {
    // API
    Route::get('/user', function (\Illuminate\Http\Request $request) {
        return $request->user(); // Retourne l'utilisateur, pas besoin de JSON pour les vues web
    });
    
    // Pages web
    Route::get('/mon-compte', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/mon-profil', [UserController::class, 'profile'])->name('user.profile');
    Route::post('/mon-profil', [UserController::class, 'updateProfile'])->name('user.profile.update');
    
    // Mes formations
       // Mes formations
    Route::get('/mes-formations', [MesFormationsController::class, 'index'])->name('mes-formations');
    Route::get('/mes-formations/{id}', [MesFormationsController::class, 'show'])->name('formation-details');
    Route::post('/mes-formations/{id}/confirmer', [MesFormationsController::class, 'updateStatut'])->name('confirmer-inscription');
});

// ========== ROUTES PUBLIQUES ==========
Route::get('/confirmation', function () {
    // Récupérer les données de session
    $data = session()->all();
    return view('confirmation', $data);
})->name('confirmation');