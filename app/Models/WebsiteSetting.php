<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebsiteSetting extends Model
{
    protected $fillable = [
        'logo',
        'cafe_name',
        'address',
        'whatsapp',
        'instagram',
        'opening_hours',
        'maps_embed',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'cafe_name' => 'MalCafe',
            'opening_hours' => 'Daily, 08:00 - 22:00',
        ]);
    }
}
