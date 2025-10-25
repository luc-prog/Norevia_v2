<?php

use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

// Routes d'inscription
Route::get('/inscription/{formation}', [InscriptionController::class, 'show'])->name('inscription.show');
Route::post('/inscription/process', [InscriptionController::class, 'process'])->name('inscription.process');

// Routes de paiement
Route::post('/payment/process', [PaymentController::class, 'processPayment'])->name('payment.process');
Route::get('/payment/success/{transaction}', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/error/{transaction}', [PaymentController::class, 'error'])->name('payment.error');
Route::post('/payment/webhook/maishapay', [PaymentController::class, 'webhook'])->name('payment.webhook.maishapay');
// Route pour la confirmation
Route::get('/confirmation', function () {
    return view('confirmation');
})->name('confirmation');

