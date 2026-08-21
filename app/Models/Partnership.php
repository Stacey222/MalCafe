<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Partnership extends Model
{
    protected $fillable = [
        'partner_name',
        'slug',
        'logo',
        'campaign_image',
        'description',
        'partner_type',
        'is_featured',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function logoUrl(): ?string
    {
        return $this->logo ? Storage::url($this->logo) : null;
    }

    public function campaignImageUrl(): ?string
    {
        return $this->campaign_image ? Storage::url($this->campaign_image) : null;
    }
}
