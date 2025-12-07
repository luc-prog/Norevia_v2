<?php
// app/Http/Controllers/Auth/AuthController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\VerificationEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth; // AJOUTER CETTE LIGNE
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * Enregistrer un nouvel utilisateur
     */
    public function register(Request $request)
    {
        // Forcer la réponse en JSON
        $request->headers->set('Accept', 'application/json');
        
        \Log::info('Registration request received:', $request->all());
        
        // Validation des données
        $validator = Validator::make($request->all(), [
            'nom_complet' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'password_confirmation' => 'required|string|same:password', // AJOUTER CETTE VALIDATION
            'telephone' => 'nullable|string|max:20',
            'pays' => 'nullable|string|max:100',
            'profession' => 'nullable|string|max:255',
            'accept_terms' => 'required|accepted',
            'interets' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            \Log::warning('Validation failed:', $validator->errors()->toArray());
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

            // Générer le code de vérification
            $verification_code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            // Créer l'utilisateur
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
                'verification_code' => $verification_code,
                'verification_code_expires_at' => Carbon::now()->addMinutes(15),
            ]);

            \Log::info('User created successfully:', ['user_id' => $user->id, 'email' => $user->email]);

            // Essayer d'envoyer l'email de vérification
            try {
                Mail::to($user->email)->send(new VerificationEmail($user));
                \Log::info('Verification email sent to:', ['email' => $user->email]);
            } catch (\Exception $mailError) {
                \Log::error('Email sending failed:', ['error' => $mailError->getMessage()]);
                // Continuer même si l'email échoue
            }

            return response()->json([
                'success' => true,
                'message' => 'Inscription réussie ! Veuillez vérifier votre email pour activer votre compte.',
                'user' => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'nom_complet' => $user->nom_complet ?? $user->prenom . ' ' . $user->nom
                ]
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Registration error:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'inscription. Veuillez réessayer.'
            ], 500);
        }
    }

    /**
     * Connexion utilisateur
     */
    public function login(Request $request)
    {
        $request->headers->set('Accept', 'application/json');
        
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Vérifier si l'email est vérifié
            // if (!$user->email_verified_at) {
            //     Auth::logout();
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'Veuillez vérifier votre email avant de vous connecter.'
            //     ], 403);
            // }

            // Créer un token Sanctum
            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Connexion réussie',
                'token' => $token,
                'user' => [
                    'id' => $user->id,
                    'nom_complet' => $user->prenom . ' ' . $user->nom,
                    'email' => $user->email,
                    'telephone' => $user->telephone,
                    'pays' => $user->pays,
                    'profession' => $user->profession
                ],
                'redirect' => '/mon-compte'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Email ou mot de passe incorrect.'
        ], 401);
    }

    /**
     * Vérifier l'email
     */
    public function verifyEmail(Request $request)
    {
        $request->headers->set('Accept', 'application/json');
        
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'verification_code' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé.'
            ], 404);
        }

        // Vérifier le code
        if ($user->verification_code !== $request->verification_code) {
            return response()->json([
                'success' => false,
                'message' => 'Code de vérification incorrect.'
            ], 422);
        }

        // Vérifier l'expiration
        if (Carbon::now()->gt($user->verification_code_expires_at)) {
            return response()->json([
                'success' => false,
                'message' => 'Le code de vérification a expiré.'
            ], 422);
        }

        // Activer le compte
        $user->email_verified_at = Carbon::now();
        $user->verification_code = null;
        $user->verification_code_expires_at = null;
        $user->save();

        // Connecter l'utilisateur automatiquement après vérification
        Auth::login($user);
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Email vérifié avec succès ! Vous êtes maintenant connecté.',
            'token' => $token,
            'user' => $user,
            'redirect' => '/mon-compte'
        ]);
    }

    /**
     * Vérifier la disponibilité de l'email
     */
    public function checkEmailAvailability(Request $request)
    {
        $request->headers->set('Accept', 'application/json');
        
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Email invalide.'
            ], 422);
        }

        $exists = User::where('email', $request->email)->exists();

        return response()->json([
            'available' => !$exists,
            'message' => $exists ? 'Cet email est déjà utilisé.' : 'Email disponible.'
        ]);
    }

    /**
     * Déconnexion
     */
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Déconnexion réussie.'
        ]);
    }

    /**
     * Renvoyer le code de vérification
     */
    public function resendVerificationCode(Request $request)
    {
        $request->headers->set('Accept', 'application/json');
        
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Email non trouvé.'
            ], 422);
        }

        $user = User::where('email', $request->email)->first();
        
        if ($user->email_verified_at) {
            return response()->json([
                'success' => false,
                'message' => 'Ce compte est déjà vérifié.'
            ], 400);
        }

        // Générer un nouveau code
        $verification_code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        $user->verification_code = $verification_code;
        $user->verification_code_expires_at = Carbon::now()->addMinutes(15);
        $user->save();

        // Envoyer l'email
        try {
            Mail::to($user->email)->send(new VerificationEmail($user));
        } catch (\Exception $e) {
            \Log::error('Failed to resend verification email:', ['error' => $e->getMessage()]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Nouveau code de vérification envoyé.'
        ]);
    }
}