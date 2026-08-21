<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barista;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BaristaController extends Controller
{
    public function index()
    {
        return view('admin.baristas.index', [
            'baristas' => Barista::latest()->paginate(10),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'photo' => ['required', 'image', 'max:2048', 'dimensions:ratio=9/16'],
        ]);

        $validated['photo'] = $request->file('photo')->store('baristas', 'public');

        Barista::create($validated);

        return back()->with('success', 'Barista added.');
    }

    public function edit(Barista $barista)
    {
        return view('admin.baristas.edit', compact('barista'));
    }

    public function update(Request $request, Barista $barista)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'max:2048', 'dimensions:ratio=9/16'],
        ]);

        if ($request->hasFile('photo')) {
            Storage::disk('public')->delete($barista->photo);
            $validated['photo'] = $request->file('photo')->store('baristas', 'public');
        }

        $barista->update($validated);

        return redirect()->route('admin.baristas.index')->with('success', 'Barista updated.');
    }

    public function destroy(Barista $barista)
    {
        Storage::disk('public')->delete($barista->photo);
        $barista->delete();

        return back()->with('success', 'Barista deleted.');
    }
}
