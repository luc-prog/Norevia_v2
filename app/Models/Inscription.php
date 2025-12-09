<?php
// app/Models/Inscription.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'prenom',
        'nom', 
        'email',
        'telephone',
        'adresse',
        'ville',
        'pays',
        'formation_id',
        'formation_titre',
        'montant',
        'payment_method',
        'statut',
        'user_id',  // Ajoutez cette ligne
        'date_inscription',
        'date_debut',
        'date_fin',
        'progression'
    ];

    protected $casts = [
        'date_inscription' => 'datetime',
        'date_debut' => 'date',
        'date_fin' => 'date',
        'montant' => 'decimal:2',
        'progression' => 'integer'
    ];

    // Relation avec l'utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope pour les inscriptions confirmées
    public function scopeConfirmees($query)
    {
        return $query->where('statut', 'confirmee');
    }

    // Scope pour les inscriptions de l'utilisateur connecté
    public function scopePourUtilisateur($query, $userId = null)
    {
        if (!$userId && auth()->check()) {
            $userId = auth()->id();
        }
        
        return $query->where('user_id', $userId);
    }
}