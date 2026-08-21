<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'customer_name',
        'is_anonymous',
        'rating',
        'review',
        'avatar',
    ];

    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
            'rating' => 'integer',
        ];
    }
}
