<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index()
    {
        return view('admin.testimonials.index', [
            'testimonials' => Testimonial::latest()->paginate(10),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'is_anonymous' => ['nullable', 'boolean'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'review' => ['required', 'string'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['is_anonymous'] = $request->boolean('is_anonymous');

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('testimonials', 'public');
        }

        Testimonial::create($data);

        return back()->with('success', 'Testimonial created.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'is_anonymous' => ['nullable', 'boolean'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'review' => ['required', 'string'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['is_anonymous'] = $request->boolean('is_anonymous');

        if ($request->hasFile('avatar')) {
            if ($testimonial->avatar) {
                Storage::disk('public')->delete($testimonial->avatar);
            }

            $data['avatar'] = $request->file('avatar')->store('testimonials', 'public');
        }

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated.');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->avatar) {
            Storage::disk('public')->delete($testimonial->avatar);
        }

        $testimonial->delete();

        return back()->with('success', 'Testimonial deleted.');
    }
}
