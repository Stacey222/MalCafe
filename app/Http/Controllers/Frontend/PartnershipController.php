<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use App\Services\WhatsAppMessageService;

class PartnershipController extends Controller
{
    public function __invoke(WhatsAppMessageService $whatsApp)
    {
        return view('frontend.partnership.index', [
            'settings' => WebsiteSetting::current(),
            'whatsappLink' => $whatsApp->ownerLink('Halo MalCafe, saya ingin berdiskusi tentang partnership/investor.'),
        ]);
    }
}
