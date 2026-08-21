<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partnership;
use App\Models\PartnershipInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PartnershipController extends Controller
{
    public function index()
    {
        return view('admin.partnerships.index', [
            'partnerships' => Partnership::orderBy('sort_order')->latest()->paginate(10),
            'inquiries' => PartnershipInquiry::latest()->paginate(10, ['*'], 'inquiries_page'),
        ]);
    }

    public function create()
    {
        return view('admin.partnerships.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->boolean('is_featured')) {
            Partnership::where('is_featured', true)->update(['is_featured' => false]);
        }

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('partnerships', 'public');
        }

        if ($request->hasFile('campaign_image')) {
            $data['campaign_image'] = $request->file('campaign_image')->store('partnerships', 'public');
        }

        $data['slug'] = $data['slug'] ?: Str::slug($data['partner_name']).'-'.Str::lower(Str::random(5));
        $data['is_featured'] = $request->boolean('is_featured');

        Partnership::create($data);

        return redirect()->route('admin.partnerships.index')->with('success', 'Partnership created.');
    }

    public function edit(Partnership $partnership)
    {
        return view('admin.partnerships.edit', compact('partnership'));
    }

    public function update(Request $request, Partnership $partnership)
    {
        $data = $this->validated($request, $partnership->id);

        if ($request->boolean('is_featured')) {
            Partnership::where('id', '!=', $partnership->id)->where('is_featured', true)->update(['is_featured' => false]);
        }

        if ($request->hasFile('logo')) {
            if ($partnership->logo) {
                Storage::disk('public')->delete($partnership->logo);
            }
            $data['logo'] = $request->file('logo')->store('partnerships', 'public');
        }

        if ($request->hasFile('campaign_image')) {
            if ($partnership->campaign_image) {
                Storage::disk('public')->delete($partnership->campaign_image);
            }
            $data['campaign_image'] = $request->file('campaign_image')->store('partnerships', 'public');
        }

        $data['slug'] = $data['slug'] ?: $partnership->slug;
        $data['is_featured'] = $request->boolean('is_featured');

        $partnership->update($data);

        return redirect()->route('admin.partnerships.index')->with('success', 'Partnership updated.');
    }

    public function destroy(Partnership $partnership)
    {
        if ($partnership->logo) {
            Storage::disk('public')->delete($partnership->logo);
        }
        if ($partnership->campaign_image) {
            Storage::disk('public')->delete($partnership->campaign_image);
        }
        $partnership->delete();

        return back()->with('success', 'Partnership deleted.');
    }

    public function updateInquiry(Request $request, PartnershipInquiry $inquiry)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,reviewed,accepted,rejected'],
        ]);

        $inquiry->update($validated);

        return back()->with('success', 'Inquiry status updated.');
    }

    public function destroyInquiry(PartnershipInquiry $inquiry)
    {
        if ($inquiry->proposal_file) {
            Storage::disk('public')->delete($inquiry->proposal_file);
        }

        $inquiry->delete();

        return back()->with('success', 'Inquiry deleted.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'partner_name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:partnerships,slug'.($ignoreId ? ','.$ignoreId : '')],
            'logo' => ['nullable', 'image', 'max:2048'],
            'campaign_image' => ['nullable', 'image', 'max:2048'],
            'description' => ['nullable', 'string'],
            'partner_type' => ['required', 'in:Brand,Community,Creator,Event,UMKM'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['required', 'in:active,inactive'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
