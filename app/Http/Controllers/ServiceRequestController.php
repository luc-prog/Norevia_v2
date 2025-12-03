<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ServiceRequest;

class ServiceRequestController extends Controller
{
    public function store(Request $request)
    {
        // Validation de base
        $validated = $request->validate([
            'service_type' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'telephone' => 'required|string|max:20',
            'entreprise' => 'nullable|string|max:255',
        ]);

        // Récupérer tous les autres champs comme détails
        $details = $request->except(['_token', 'service_type', 'nom', 'email', 'telephone', 'entreprise']);

        // Créer la demande de service
        $serviceRequest = ServiceRequest::create([
            'service_type' => $validated['service_type'],
            'nom' => $validated['nom'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'],
            'entreprise' => $validated['entreprise'] ?? null,
            'details' => $details,
            'statut' => 'en_attente'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Votre demande a été envoyée avec succès ! Nous vous contacterons rapidement.',
            'data' => $serviceRequest
        ]);
    }
}