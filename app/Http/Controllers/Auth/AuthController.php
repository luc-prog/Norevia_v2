<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\VerificationCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationEmail;
use App\Mail\PasswordResetEmail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AuthController extends Controller
{
    // Inscription
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom_complet' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'telephone' => 'nullable|string|max:20',
            'pays' => 'nullable|string|max:100',
            'profession' => 'nullable|string|max:255',
            'accept_terms' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Extraire nom et prénom
            $nom_parts = explode(' ', $request->nom_complet);
            $prenom = $nom_parts[0] ?? '';
            $nom = isset($nom_parts[1]) ? implode(' ', array_slice($nom_parts, 1)) : '';

            // Créer l'utilisateur (non vérifié)
            $user = User::create([
                'prenom' => $prenom,
                'nom' => $nom,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'telephone' => $request->telephone,
                'pays' => $request->pays,
                'profession' => $request->profession,
                'interets' => $request->interets ? json_encode($request->interets) : null,
                'email_verified_at' => null,
                'verification_code' => str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT),
                'verification_code_expires_at' => Carbon::now()->addMinutes(15),
            ]);

            // Envoyer l'email de vérification
            Mail::to($user->email)->send(new VerificationEmail($user));

            return response()->json([
                'success' => true,
                'message' => 'Inscription réussie ! Veuillez vérifier votre email.',
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'inscription : ' . $e->getMessage()
            ], 500);
        }
    }

    // Vérification d'email
    public function verifyEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'code' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::where('email', $request->email)->first();

            // Vérifier le code et l'expiration
            if ($user->verification_code !== $request->code) {
                return response()->json([
                    'success' => false,
                    'message' => 'Code de vérification invalide.'
                ], 400);
            }

            if (Carbon::now()->gt($user->verification_code_expires_at)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le code de vérification a expiré.'
                ], 400);
            }

            // Marquer l'email comme vérifié
            $user->email_verified_at = Carbon::now();
            $user->verification_code = null;
            $user->verification_code_expires_at = null;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Email vérifié avec succès !',
                'user' => [
                    'id' => $user->id,
                    'nom_complet' => $user->nom_complet,
                    'email' => $user->email
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la vérification : ' . $e->getMessage()
            ], 500);
        }
    }

    // Renvoyer le code de vérification
    public function resendVerificationCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Email non trouvé.'
            ], 404);
        }

        try {
            $user = User::where('email', $request->email)->first();

            // Générer un nouveau code
            $user->verification_code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $user->verification_code_expires_at = Carbon::now()->addMinutes(15);
            $user->save();

            // Renvoyer l'email
            Mail::to($user->email)->send(new VerificationEmail($user));

            return response()->json([
                'success' => true,
                'message' => 'Nouveau code envoyé !'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi du code : ' . $e->getMessage()
            ], 500);
        }
    }

    // Connexion
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:8'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->remember)) {
            $user = Auth::user();

            // Vérifier si l'email est vérifié
            if (!$user->email_verified_at) {
                Auth::logout();
                return response()->json([
                    'success' => false,
                    'message' => 'Veuillez vérifier votre email avant de vous connecter.'
                ], 401);
            }

            // Créer un token Sanctum
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Connexion réussie',
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'nom_complet' => $user->nom_complet,
                    'email' => $user->email,
                    'prenom' => $user->prenom
                ],
                'redirect' => '/mon-compte'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Email ou mot de passe incorrect.'
        ], 401);
    }

    // Mot de passe oublié - Envoyer le code
    public function sendPasswordResetCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun compte trouvé avec cet email.'
            ], 404);
        }

        try {
            $user = User::where('email', $request->email)->first();

            // Générer un code de réinitialisation
            $resetCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            
            // Stocker le code
            $user->password_reset_code = $resetCode;
            $user->password_reset_code_expires_at = Carbon::now()->addMinutes(15);
            $user->save();

            // Envoyer l'email
            Mail::to($user->email)->send(new PasswordResetEmail($user, $resetCode));

            return response()->json([
                'success' => true,
                'message' => 'Code de réinitialisation envoyé !'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi du code : ' . $e->getMessage()
            ], 500);
        }
    }

    // Vérifier le code de réinitialisation
    public function verifyPasswordResetCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'code' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation'
            ], 422);
        }

        try {
            $user = User::where('email', $request->email)->first();

            // Vérifier le code
            if ($user->password_reset_code !== $request->code) {
                return response()->json([
                    'success' => false,
                    'message' => 'Code invalide.'
                ], 400);
            }

            if (Carbon::now()->gt($user->password_reset_code_expires_at)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le code a expiré.'
                ], 400);
            }

            // Créer un token pour la réinitialisation
            $token = Str::random(60);
            $user->password_reset_token = Hash::make($token);
            $user->password_reset_token_expires_at = Carbon::now()->addMinutes(30);
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Code vérifié',
                'token' => $token
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de vérification : ' . $e->getMessage()
            ], 500);
        }
    }

    // Réinitialiser le mot de passe
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::where('email', $request->email)->first();

            // Vérifier le token
            if (!Hash::check($request->token, $user->password_reset_token)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token invalide.'
                ], 400);
            }

            if (Carbon::now()->gt($user->password_reset_token_expires_at)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le token a expiré.'
                ], 400);
            }

            // Mettre à jour le mot de passe
            $user->password = Hash::make($request->password);
            $user->password_reset_code = null;
            $user->password_reset_code_expires_at = null;
            $user->password_reset_token = null;
            $user->password_reset_token_expires_at = null;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Mot de passe réinitialisé avec succès !'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la réinitialisation : ' . $e->getMessage()
            ], 500);
        }
    }

    // Vérifier la disponibilité de l'email
    public function checkEmailAvailability(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'available' => false,
                'message' => 'Format d\'email invalide'
            ]);
        }

        $exists = User::where('email', $request->email)->exists();

        return response()->json([
            'available' => !$exists,
            'message' => $exists ? 'Email déjà utilisé' : 'Email disponible'
        ]);
    }

    // Déconnexion
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie'
        ]);
    }
}