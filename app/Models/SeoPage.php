<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoPage extends Model
{
    protected $fillable = [
        'page_key',
        'page_name',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'indexable',
    ];

    protected function casts(): array
    {
        return [
            'indexable' => 'boolean',
        ];
    }
}