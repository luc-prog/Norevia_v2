<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', // Garder pour la compatibilité
        'nom',
        'prenom', 
        'email',
        'password',
        'telephone',
        'date_naissance',
        'adresse',
        'ville',
        'code_postal',
        'pays',
        'profession',
        'interets',
        'niveau_etudes',
        'source',
        'newsletter',
        'actif'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'interets' => 'array',
        'date_naissance' => 'date',
        'newsletter' => 'boolean',
        'actif' => 'boolean',
    ];

    // Accessor pour la compatibilité
    public function getNomAttribute()
    {
        return $this->attributes['nom'] ?? $this->getNameFromDefault();
    }

    public function getPrenomAttribute()
    {
        return $this->attributes['prenom'] ?? $this->getFirstNameFromDefault();
    }

    private function getNameFromDefault()
    {
        if (isset($this->attributes['name'])) {
            $nameParts = explode(' ', $this->attributes['name'], 2);
            return $nameParts[1] ?? $nameParts[0] ?? '';
        }
        return '';
    }

    private function getFirstNameFromDefault()
    {
        if (isset($this->attributes['name'])) {
            $nameParts = explode(' ', $this->attributes['name'], 2);
            return $nameParts[0] ?? '';
        }
        return '';
    }

    public function getNomCompletAttribute()
    {
        if ($this->nom && $this->prenom) {
            return $this->prenom . ' ' . $this->nom;
        }
        return $this->name ?? '';
    }
}