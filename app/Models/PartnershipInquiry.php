<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnershipInquiry extends Model
{
    protected $fillable = [
        'full_name',
        'organization_name',
        'email',
        'whatsapp',
        'partnership_type',
        'proposal_title',
        'description',
        'link',
        'proposal_file',
        'status',
    ];
}
