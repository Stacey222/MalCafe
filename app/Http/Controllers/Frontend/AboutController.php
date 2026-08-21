<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Barista;
use App\Models\WebsiteSetting;

class AboutController extends Controller
{
    public function __invoke()
    {
        $baristas = Barista::query()
            ->oldest()
            ->get()
            ->map(fn (Barista $barista): array => [
                'name' => $barista->name,
                'position' => $barista->position,
                'instagram_url' => $barista->instagramUrl(),
                'photo_url' => $barista->photoUrl(),
            ]);

        if ($baristas->isEmpty()) {
            $baristas = collect([
                [
                    'name' => 'Brandon',
                    'position' => 'Head Barista',
                    'instagram_url' => '#.',
                    'photo_url' => asset('assets/frontend/img/barista/brandon.png'),
                ],
                [
                    'name' => 'Jessica',
                    'position' => 'Coffee Specialist',
                    'instagram_url' => '#.',
                    'photo_url' => asset('assets/frontend/img/barista/jessica.png'),
                ],
                [
                    'name' => 'Rara',
                    'position' => 'Barista',
                    'instagram_url' => '#.',
                    'photo_url' => asset('assets/frontend/img/barista/rara.png'),
                ],
            ]);
        }

        return view('frontend.about.index', [
            'settings' => WebsiteSetting::current(),
            'baristas' => $baristas,
        ]);
    }
}
