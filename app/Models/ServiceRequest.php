<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_type',
        'nom',
        'email',
        'telephone',
        'entreprise',
        'details',
        'statut'
    ];

    protected $casts = [
        'details' => 'array'
    ];
}