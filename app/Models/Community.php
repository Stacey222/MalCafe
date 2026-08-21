<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Community extends Model
{
    protected $fillable = [
        'community_name',
        'leader_name',
        'leader_whatsapp',
        'total_members',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_members' => 'integer',
        ];
    }
}
