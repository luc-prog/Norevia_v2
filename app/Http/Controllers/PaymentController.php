<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function process(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'telephone' => 'required|string',
            'adresse' => 'required|string',
            'ville' => 'required|string',
            'pays' => 'required|string',
            'payment_method' => 'required|string',
            'formation_id' => 'required|integer',
            'montant' => 'required|numeric'
        ]);

        // Log pour débogage
        Log::info('Tentative de paiement reçue', $validated);

        // Simulation de traitement
        try {
            if ($request->payment_method === 'card') {
                return $this->processCardPayment($request);
            } else {
                return $this->processMobileMoney($request);
            }
        } catch (\Exception $e) {
            Log::error('Erreur de paiement: ' . $e->getMessage());
            return back()->with('error', 'Une erreur est survenue lors du traitement du paiement.');
        }
    }

    private function processCardPayment($request)
    {
        // Simulation de traitement carte bancaire
        sleep(2); // Simulation du temps de traitement
        
        return redirect()->route('confirmation')->with([
            'success' => 'Paiement par carte confirmé ! Votre inscription est validée.',
            'transaction_id' => 'TRX-' . time(),
            'montant' => $request->montant . '€',
            'formation' => $this->getFormationName($request->formation_id)
        ]);
    }

    private function processMobileMoney($request)
    {
        // Simulation de traitement Mobile Money
        sleep(2); // Simulation du temps de traitement
        
        return redirect()->route('confirmation')->with([
            'info' => 'Demande de paiement Mobile Money envoyée. Attendez la confirmation par SMS.',
            'transaction_id' => 'MM-' . time(),
            'montant' => $request->montant . '€',
            'formation' => $this->getFormationName($request->formation_id)
        ]);
    }

    private function getFormationName($formationId)
    {
        $formations = [
            1 => 'Initiation à l\'informatique',
            2 => 'Programmation Web & Mobile', 
            3 => 'Marketing Digital & E-commerce',
            4 => 'Graphisme (Canva & Photoshop)',
            5 => 'Maîtrise de l\'IA et ses applications',
            6 => 'Langue Anglaise Professionnelle'
        ];

        return $formations[$formationId] ?? 'Formation inconnue';
    }
}