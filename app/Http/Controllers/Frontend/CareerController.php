<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Career;
use App\Models\CareerApplication;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index()
    {
        return view('frontend.career.index', [
            'settings' => WebsiteSetting::current(),
            'careers' => Career::where('is_active', true)->latest()->get(),
        ]);
    }

    public function apply(Request $request)
    {
        $validated = $request->validate([
            'career_id' => ['nullable', 'exists:careers,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'message' => ['nullable', 'string'],
            'cv_path' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:4096'],
        ]);

        if ($request->hasFile('cv_path')) {
            $validated['cv_path'] = $request->file('cv_path')->store('career-applications', 'public');
        }

        CareerApplication::create($validated + ['status' => 'pending']);

        return back()->with('success', 'Application sent. Our team will contact you soon.');
    }
}
