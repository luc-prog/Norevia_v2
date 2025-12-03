<?php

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
        'statut'
    ];
}