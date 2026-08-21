<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Partnership;
use App\Models\PartnershipInquiry;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use App\Services\WhatsAppMessageService;

class PartnershipController extends Controller
{
    public function __invoke(WhatsAppMessageService $whatsApp)
    {
        return view('frontend.partnership.index', [
            'settings' => WebsiteSetting::current(),
            'whatsappLink' => $whatsApp->ownerLink('Halo MalMin!, saya mau kerjasama dengan MalCafe nih'),
            'featuredPartnership' => Partnership::where('status', 'active')->where('is_featured', true)->first(),
            'partnerships' => Partnership::where('status', 'active')->where('is_featured', false)->orderBy('sort_order')->latest()->get(),
        ]);
    }

    public function storeInquiry(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'organization_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:40'],
            'partnership_type' => ['required', 'in:Brand Collaboration,Community Event,Creator Partnership,Product Campaign,UMKM Collaboration,Other'],
            'proposal_title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
            'link' => ['nullable', 'url', 'max:255'],
            'proposal_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('proposal_file')) {
            $validated['proposal_file'] = $request->file('proposal_file')->store('partnership-inquiries', 'public');
        }

        PartnershipInquiry::create($validated + ['status' => 'pending']);

        return back()->with('partnership_success', 'Your collaboration proposal has been submitted.');
    }
}
