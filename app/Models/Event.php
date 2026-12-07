<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Event extends Model
{
    protected $fillable = [
        'created_by',
        'title',
        'slug',
        'type',
        'description',
        'location',
        'meeting_url',
        'starts_at',
        'ends_at',
        'capacity',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'capacity' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(
            EventRegistration::class
        );
    }

    public function registeredUsers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'event_registrations'
        )
            ->withPivot([
                'status',
                'registered_at',
            ])
            ->withTimestamps();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}