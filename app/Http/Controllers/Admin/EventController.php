<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        return view('admin.events.index', [
            'events' => Event::latest()->paginate(12),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'poster' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', 'in:coming_soon,ongoing,completed'],
            'event_date' => ['nullable', 'date'],
            'event_url' => ['nullable', 'url', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('events', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        Event::create($validated);

        return back()->with('success', 'Event saved.');
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'poster' => ['nullable', 'image', 'max:2048'],
            'status' => ['required', 'in:coming_soon,ongoing,completed'],
            'event_date' => ['nullable', 'date'],
            'event_url' => ['nullable', 'url', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('poster')) {
            if ($event->poster) {
                Storage::disk('public')->delete($event->poster);
            }

            $validated['poster'] = $request->file('poster')->store('events', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $event->update($validated);

        return redirect()->route('admin.events.index')->with('success', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        if ($event->poster) {
            Storage::disk('public')->delete($event->poster);
        }

        $event->delete();

        return back()->with('success', 'Event deleted.');
    }
}
