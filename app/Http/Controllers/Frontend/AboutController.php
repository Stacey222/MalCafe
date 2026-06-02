<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;

class AboutController extends Controller
{
    public function __invoke()
    {
        return view('frontend.about.index', [
            'settings' => WebsiteSetting::current(),
        ]);
    }
}
