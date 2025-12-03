<?php

use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

// Routes d'inscription simplifiées
Route::get('/inscription', [InscriptionController::class, 'show'])->name('inscription.show');
Route::post('/inscription/process', [InscriptionController::class, 'process'])->name('inscription.process');


// Routes d'enregistrement des utilisateurs

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');
Route::post('/check-email', [RegisterController::class, 'checkEmail'])->name('check.email');

// Routes pour les demandes de service
Route::post('/service-request', [ServiceRequestController::class, 'store'])->name('service-request.store');

// Routes protégées pour les utilisateurs connectés
Route::middleware(['auth'])->group(function () {
    Route::get('/mon-compte', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/mon-profil', [UserController::class, 'profile'])->name('user.profile');
    Route::post('/mon-profil', [UserController::class, 'updateProfile'])->name('user.profile.update');
});

// Route pour la confirmation
Route::get('/confirmation', function () {
    return view('confirmation');
})->name('confirmation');

