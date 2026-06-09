<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Instructor extends Model
{
    protected $guarded = [];

    protected $casts = [
        'languages' => 'array',
        'certifications' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Instructor $instructor) {
            if (blank($instructor->slug)) {
                $instructor->slug = Str::slug($instructor->name);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
