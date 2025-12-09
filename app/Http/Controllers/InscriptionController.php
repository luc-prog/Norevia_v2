<?php
// app/Http\Controllers/InscriptionController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inscription;
use Illuminate\Support\Facades\Auth;

class InscriptionController extends Controller
{
    public function show(Request $request)
    {
        $formationId = $request->query('formation', '1');
        
        $formations = [
            '1' => [
                'titre' => 'Initiation à l\'informatique',
                'prix' => '20$',
                'duree' => '2 semaines',
                'description' => 'Maîtrisez les bases essentielles de l\'informatique moderne',
                'montant' => 20
            ],
            '2' => [
                'titre' => 'Programmation Web & Mobile',
                'prix' => '30$', 
                'duree' => '4 semaines',
                'description' => 'Apprenez HTML, CSS, JavaScript, Python, SQL et React Native',
                'montant' => 30
            ],
            '3' => [
                'titre' => 'Marketing Digital & E-commerce',
                'prix' => '15$',
                'duree' => '3 semaines', 
                'description' => 'Développez votre présence en ligne et maîtrisez les stratégies de vente digitale',
                'montant' => 15
            ],
            '4' => [
                'titre' => 'Graphisme (Canva & Photoshop)',
                'prix' => '20$',
                'duree' => '2 semaines',
                'description' => 'Créez des visuels professionnels et développez votre créativité',
                'montant' => 20
            ],
            '5' => [
                'titre' => 'Maîtrise de l\'intelligence artificielle',
                'prix' => '50$',
                'duree' => '3 semaines',
                'description' => 'Maîtrisez les bases essentielles de l\'IA et découvrez ses applications',
                'montant' => 50
            ],
            '6' => [
                'titre' => 'Anglais Pratique Professionnel', 
                'prix' => '15$',
                'duree' => '4 semaines',
                'description' => 'Améliorez votre anglais professionnel pour exceller dans un environnement international',
                'montant' => 15
            ]
        ];

        $formation = $formations[$formationId] ?? $formations['1'];

        return view('inscription', compact('formation', 'formationId'));
    }

    public function process(Request $request)
    {
        // CORRECTION ICI : user_id ne doit pas être dans la validation
        // Validation des données
        $validated = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255', 
            'email' => 'required|email',
            'telephone' => 'required|string|max:20',
            'adresse' => 'required|string',
            'ville' => 'required|string',
            'pays' => 'required|string',
            'formation_id' => 'required',
            'montant' => 'required|numeric',
            'payment_method' => 'required|string|in:mobile_money,carte_bancaire,virement,especes',
            'terms_accepted' => 'required|accepted'
        ]);

        // Récupérer les infos de la formation
        $formations = [
            '1' => ['titre' => 'Initiation à l\'informatique'],
            '2' => ['titre' => 'Programmation Web & Mobile'],
            '3' => ['titre' => 'Marketing Digital & E-commerce'],
            '4' => ['titre' => 'Graphisme (Canva & Photoshop)'],
            '5' => ['titre' => 'Maîtrise de l\'intelligence artificielle'],
            '6' => ['titre' => 'Anglais Pratique Professionnel']
        ];

        $formationTitre = $formations[$validated['formation_id']]['titre'] ?? 'Formation inconnue';

        // Enregistrement dans la base de données
        $inscription = Inscription::create([
            'prenom' => $validated['prenom'],
            'nom' => $validated['nom'],
            'email' => $validated['email'],
            'telephone' => $validated['telephone'],
            'adresse' => $validated['adresse'],
            'ville' => $validated['ville'],
            'pays' => $validated['pays'],
            'formation_id' => $validated['formation_id'],
            'formation_titre' => $formationTitre,
            'montant' => $validated['montant'],
            'payment_method' => $validated['payment_method'],
            'statut' => 'en_attente',
            'user_id' => Auth::check() ? Auth::id() : null,
            'date_inscription' => now() // Ajoutez ce champ
        ]);

        // Redirection vers la page de confirmation
        return redirect()->route('confirmation')->with([
            'success' => 'Votre inscription a été enregistrée avec succès !',
            'prenom' => $validated['prenom'],
            'formation' => $formationTitre,
            'inscription_id' => $inscription->id
        ]);
    }
}