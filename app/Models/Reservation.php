<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    public const STATUSES = ['pending', 'approved', 'cancelled', 'completed'];

    protected $fillable = [
        'reservation_code',
        'name',
        'phone',
        'reservation_date',
        'reservation_time',
        'guest_count',
        'seating_area',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'guest_count' => 'integer',
        ];
    }
}
