<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizLead extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'age',
        'height_cm',
        'weight_kg',
        'sex',
        'answers',
        'consent_at',
        'delete_after',
        'contacted_at',
        'telegram_link_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'encrypted',
            'phone' => 'encrypted',
            'age' => 'encrypted',
            'height_cm' => 'encrypted',
            'weight_kg' => 'encrypted',
            'sex' => 'encrypted',
            'answers' => 'encrypted:array',
            'consent_at' => 'datetime',
            'delete_after' => 'datetime',
            'contacted_at' => 'datetime',
            'telegram_link_sent_at' => 'datetime',
        ];
    }
}
