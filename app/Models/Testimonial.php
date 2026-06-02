<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'customer_name',
        'rating',
        'review',
        'avatar',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
        ];
    }
}
