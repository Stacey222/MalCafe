<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VipMember extends Model
{
    protected $fillable = ['name', 'phone', 'tier'];
}
