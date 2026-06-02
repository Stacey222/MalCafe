<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\WebsiteSetting;

class GalleryController extends Controller
{
    public function __invoke()
    {
        return view('frontend.gallery.index', [
            'settings' => WebsiteSetting::current(),
            'galleries' => Gallery::latest()->paginate(12),
        ]);
    }
}
