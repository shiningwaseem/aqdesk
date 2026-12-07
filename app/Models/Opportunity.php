<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opportunity extends Model
{
    protected $fillable = [
        'created_by',
        'title',
        'company_name',
        'type',
        'location',
        'description',
        'requirements',
        'deadline',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(OpportunityApplication::class);
    }

    public function isOpen(): bool
    {
        if ($this->status !== 'published') {
            return false;
        }

        if (!$this->deadline) {
            return true;
        }

        return $this->deadline->isToday()
            || $this->deadline->isFuture();
    }
}