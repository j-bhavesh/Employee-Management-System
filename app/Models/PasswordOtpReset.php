<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordOtpReset extends Model
{
    protected $fillable = [
        'email',
        'otp',
        'expires_at',
        'is_used',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'is_used' => 'boolean',
        ];
    }
}
