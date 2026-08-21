<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        return view('admin.news.index', [
            'newsItems' => News::with('images')->latest()->paginate(10),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'featured_image' => ['nullable', 'image', 'max:2048'],
            'images.*' => ['nullable', 'image', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['title']).'-'.Str::lower(Str::random(5));
        $validated['content'] = $validated['description'];
        $validated['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('news', 'public');
        }

        $news = News::create($validated);

        foreach ($request->file('images', []) as $image) {
            $news->images()->create(['image' => $image->store('news', 'public')]);
        }

        return back()->with('success', 'News article saved.');
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', ['news' => $news->load('images')]);
    }

    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'featured_image' => ['nullable', 'image', 'max:2048'],
            'images.*' => ['nullable', 'image', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        if ($news->title !== $validated['title']) {
            $validated['slug'] = Str::slug($validated['title']).'-'.Str::lower(Str::random(5));
        }

        $validated['content'] = $validated['description'];
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('featured_image')) {
            if ($news->featured_image) {
                Storage::disk('public')->delete($news->featured_image);
            }

            $validated['featured_image'] = $request->file('featured_image')->store('news', 'public');
        }

        $news->update($validated);

        foreach ($request->file('images', []) as $image) {
            $news->images()->create(['image' => $image->store('news', 'public')]);
        }

        return redirect()->route('admin.news.index')->with('success', 'News article updated.');
    }

    public function destroy(News $news)
    {
        if ($news->featured_image) {
            Storage::disk('public')->delete($news->featured_image);
        }

        foreach ($news->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $news->delete();

        return back()->with('success', 'News article deleted.');
    }
}
