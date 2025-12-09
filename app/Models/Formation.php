<?php
// app/Models/Formation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'duree_semaines',
        'duree_heures',
        'prix',
        'niveau',
        'categorie',
        'image_url',
        'instructeur_id',
        'actif'
    ];

    protected $casts = [
        'prix' => 'decimal:2',
        'duree_semaines' => 'integer',
        'duree_heures' => 'integer',
        'actif' => 'boolean'
    ];

    // Relation avec les inscriptions
    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'formation_id', 'id');
    }

    // Relation avec les modules
    public function modules()
    {
        return $this->hasMany(Module::class);
    }

    // Relation avec l'instructeur
    public function instructeur()
    {
        return $this->belongsTo(User::class, 'instructeur_id');
    }
}