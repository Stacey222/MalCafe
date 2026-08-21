<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VipMember extends Model
{
    protected $fillable = ['name', 'phone', 'whatsapp', 'points', 'tier'];

    protected function casts(): array
    {
        return [
            'points' => 'integer',
        ];
    }

    public static function tierForPoints(int $points): string
    {
        return match (true) {
            $points >= 500 => 'Mal Mates',
            $points >= 200 => 'Teman Mal',
            default => 'Sobat Mal',
        };
    }
}
