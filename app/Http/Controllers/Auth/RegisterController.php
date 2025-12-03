<?php
// app/Http\Controllers/Auth/RegisterController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date',
            'adresse' => 'nullable|string|max:500',
            'ville' => 'nullable|string|max:255',
            'code_postal' => 'nullable|string|max:10',
            'pays' => 'nullable|string|max:255',
            'profession' => 'nullable|string|max:255',
            'niveau_etudes' => 'nullable|string|max:255',
            'source' => 'nullable|string|max:255',
            'newsletter' => 'boolean',
            'accept_conditions' => 'required|accepted',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $user = User::create([
                // ❌ SUPPRIMEZ CETTE LIGNE :
                // 'name' => $request->prenom . ' ' . $request->nom,
                
                // ✅ GARDEZ SEULEMENT CES CHAMPS :
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'telephone' => $request->telephone,
                'date_naissance' => $request->date_naissance,
                'adresse' => $request->adresse,
                'ville' => $request->ville,
                'code_postal' => $request->code_postal,
                'pays' => $request->pays,
                'profession' => $request->profession,
                'interets' => $request->interets ? json_encode($request->interets) : null,
                'niveau_etudes' => $request->niveau_etudes,
                'source' => $request->source,
                'newsletter' => $request->newsletter ?? false,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Votre compte a été créé avec succès !',
                'user' => [
                    'id' => $user->id,
                    'nom_complet' => $user->nom_complet, // Utilise l'accessor que nous avons créé
                    'email' => $user->email
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du compte : ' . $e->getMessage()
            ], 500);
        }
    }
}