<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Barista extends Model
{
    protected $fillable = [
        'name',
        'position',
        'instagram',
        'photo',
    ];

    public function photoUrl(): string
    {
        if (Str::startsWith($this->photo, ['http://', 'https://'])) {
            return $this->photo;
        }

        if (Str::startsWith($this->photo, ['assets/', 'images/'])) {
            return asset($this->photo);
        }

        return Storage::url($this->photo);
    }

    public function instagramUrl(): string
    {
        if (blank($this->instagram)) {
            return '#.';
        }

        if (Str::startsWith($this->instagram, ['http://', 'https://'])) {
            return $this->instagram;
        }

        $username = ltrim($this->instagram, '@');

        return 'https://www.instagram.com/'.$username;
    }
}
