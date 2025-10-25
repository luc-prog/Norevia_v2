<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'formation_id',
        'formation_title',
        'student_info',
        'payment_info',
        'transaction_reference',
        'status',
        'amount',
        'currency'
    ];

    protected $casts = [
        'student_info' => 'array',
        'payment_info' => 'array',
        'amount' => 'decimal:2',
    ];

    // Statuts possibles
    const STATUS_PENDING = 'pending';
    const STATUS_PAID = 'paid';
    const STATUS_FAILED = 'failed';
    const STATUS_CANCELLED = 'cancelled';

    public static function getStatuses()
    {
        return [
            self::STATUS_PENDING => 'En attente',
            self::STATUS_PAID => 'Payé',
            self::STATUS_FAILED => 'Échoué',
            self::STATUS_CANCELLED => 'Annulé',
        ];
    }

    public function isPaid()
    {
        return $this->status === self::STATUS_PAID;
    }

    public function getFullNameAttribute()
    {
        $studentInfo = $this->student_info ?? [];
        return ($studentInfo['prenom'] ?? '') . ' ' . ($studentInfo['nom'] ?? '');
    }

    public function getEmailAttribute()
    {
        return $this->student_info['email'] ?? null;
    }

    public function getPhoneAttribute()
    {
        return $this->student_info['telephone'] ?? null;
    }
}