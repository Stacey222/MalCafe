<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:255'],
            'is_anonymous' => ['nullable', 'boolean'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'review' => ['required', 'string', 'max:2000'],
        ]);

        $validated['is_anonymous'] = $request->boolean('is_anonymous');
        $validated['customer_name'] = $validated['is_anonymous']
            ? ($validated['customer_name'] ?: 'Anonymous')
            : ($validated['customer_name'] ?: 'Guest');

        Testimonial::create($validated);

        return back()->with('testimonial_success', 'Thank you. Your review has been added.');
    }
}
