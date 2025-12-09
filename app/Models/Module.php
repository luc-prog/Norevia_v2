<?php
// app/Models/Module.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'formation_id',
        'titre',
        'description',
        'ordre',
        'duree_estimee',
        'contenu',
        'ressources',
        'video_url',
        'actif'
    ];

    protected $casts = [
        'ordre' => 'integer',
        'duree_estimee' => 'integer'
    ];

    // Relation avec la formation
    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }

    // Relation avec les exercices
    public function exercices()
    {
        return $this->hasMany(Exercice::class);
    }
}