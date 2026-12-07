<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consultation extends Model
{
    protected $fillable = [
        'reference',
        'user_id',
        'subject',
        'details',
        'preferred_at',
        'scheduled_at',
        'proposal_text',
        'proposal_status',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'preferred_at' => 'datetime',
            'scheduled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function updates(): HasMany
    {
        return $this->hasMany(
            ConsultationUpdate::class
        );
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }
}