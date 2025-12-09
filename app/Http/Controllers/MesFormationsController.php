<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Inscription;
use Carbon\Carbon;

class MesFormationsController extends Controller
{
    /**
     * Afficher la liste des formations de l'utilisateur
     */
    public function index()
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter pour accéder à vos formations.');
        }
        
        // Récupérer les inscriptions de l'utilisateur
        $inscriptions = Inscription::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($inscription) {
                // Formater les dates pour la vue
                $inscription->date_inscription_formatted = $inscription->date_inscription 
                    ? $inscription->date_inscription->format('d/m/Y')
                    : $inscription->created_at->format('d/m/Y');
                    
                $inscription->date_debut_formatted = $inscription->date_debut 
                    ? $inscription->date_debut->format('d/m/Y')
                    : 'À définir';
                    
                $inscription->date_fin_formatted = $inscription->date_fin 
                    ? $inscription->date_fin->format('d/m/Y')
                    : 'À définir';
                
                // Ajouter la couleur selon la formation
                $inscription->couleur = $this->getCouleurFormation($inscription->formation_id);
                
                // Calculer la progression si non définie
                if (!$inscription->progression) {
                    $inscription->progression = $this->calculerProgression($inscription->statut);
                }
                
                return $inscription;
            });
        
        return view('mes-formations', [
            'user' => $user,
            'inscriptions' => $inscriptions,
            'nombre_formations' => $inscriptions->count(),
            'formations_terminees' => $inscriptions->where('statut', 'terminé')->count(),
            'formations_en_cours' => $inscriptions->where('statut', 'en cours')->count(),
        ]);
    }
    
    /**
     * Calculer la progression en fonction du statut
     */
    private function calculerProgression($statut): int
    {
        switch (strtolower($statut)) {
            case 'terminé':
            case 'terminee':
                return 100;
            case 'en cours':
                return 50;
            case 'confirmé':
            case 'confirmee':
                return 25;
            case 'en attente':
                return 10;
            default:
                return 0;
        }
    }
    
    /**
     * Obtenir une couleur pour la formation
     */
    private function getCouleurFormation($formationId): string
    {
        $couleurs = [
            1 => '#8b0000',  // Initiation informatique - Rouge
            2 => '#0066cc',  // Développement Web - Bleu
            3 => '#00a86b',  // Marketing Digital - Vert
            4 => '#ff6b6b',  // Graphisme - Rose
            5 => '#9b59b6',  // IA - Violet
            6 => '#f39c12',  // Anglais - Orange
        ];
        
        return $couleurs[$formationId] ?? '#8b0000';
    }
    
    /**
     * Afficher les détails d'une formation
     */
    public function show($id)
    {
        $inscription = Inscription::findOrFail($id);
        $user = Auth::user();
        
        // Vérifier que l'utilisateur a accès à cette formation
        if ($user->id !== $inscription->user_id) {
            abort(403, 'Accès non autorisé');
        }
        
        return view('formation-details', [
            'inscription' => $inscription,
            'user' => $user
        ]);
    }
    
    /**
     * Confirmer une inscription
     */
    public function updateStatut(Request $request, $id)
    {
        $inscription = Inscription::findOrFail($id);
        $user = Auth::user();
        
        // Vérifier les permissions
        if ($user->id !== $inscription->user_id) {
            return redirect()->back()->with('error', 'Action non autorisée.');
        }
        
        // Mettre à jour le statut
        $inscription->update([
            'statut' => 'confirmee',
            'date_inscription' => now(),
            'date_debut' => now(),
            'date_fin' => now()->addDays(30) // Par défaut 30 jours
        ]);
        
        return redirect()->back()->with('success', 'Inscription confirmée avec succès !');
    }
}