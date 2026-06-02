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
        if ($community->total_members < 25) {
            return back()->withErrors(['community' => 'Community must have at least 25 members.']);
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
