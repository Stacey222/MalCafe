<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Community;

class CommunityController extends Controller
{
    public function index()
    {
        return view('admin.communities.index', [
            'communities' => Community::latest()->paginate(12),
        ]);
    }

    public function approve(Community $community)
    {
        if ($community->total_members < 10) {
            return back()->withErrors(['community' => 'Community must have at least 10 members.']);
        }

        if (blank($community->leader_whatsapp)) {
            return back()->withErrors(['community' => 'Leader WhatsApp is required before approval.']);
        }

        $community->update(['status' => 'approved']);

        return back()->with('success', 'Community approved.');
    }

    public function reject(Community $community)
    {
        $community->update(['status' => 'rejected']);

        return back()->with('success', 'Community rejected.');
    }
}
