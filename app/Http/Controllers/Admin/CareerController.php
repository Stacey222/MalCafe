<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCareerRequest;
use App\Models\Career;
use App\Models\CareerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CareerController extends Controller
{
    public function index()
    {
        return view('admin.careers.index', [
            'careers' => Career::latest()->paginate(10),
            'applications' => CareerApplication::with('career')->latest()->take(10)->get(),
        ]);
    }

    public function store(StoreCareerRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        $data['is_active'] = $request->boolean('is_active', true);

        Career::create($data);

        return back()->with('success', 'Career position created.');
    }

    public function edit(Career $career)
    {
        return view('admin.careers.edit', compact('career'));
    }

    public function update(StoreCareerRequest $request, Career $career)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($career->title !== $data['title']) {
            $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        }

        $career->update($data);

        return redirect()->route('admin.careers.index')->with('success', 'Career position updated.');
    }

    public function destroy(Career $career)
    {
        $career->delete();

        return back()->with('success', 'Career position deleted.');
    }

    public function updateApplication(Request $request, CareerApplication $application)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,reviewed,rejected,accepted'],
        ]);

        $application->update($validated);

        return back()->with('success', 'Application status updated.');
    }
}
