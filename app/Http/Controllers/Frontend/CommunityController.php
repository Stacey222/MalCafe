<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommunityRequest;
use App\Models\Community;
use App\Models\Gallery;
use App\Models\WebsiteSetting;

class CommunityController extends Controller
{
    public function index()
    {
        return view('frontend.community.index', [
            'settings' => WebsiteSetting::current(),
            'communities' => Community::where('status', 'approved')->latest()->get(),
            'galleries' => Gallery::where('category', 'community')->latest()->take(6)->get(),
        ]);
    }

    public function store(StoreCommunityRequest $request)
    {
        Community::create($request->validated() + ['status' => 'pending']);

        return back()->with('success', 'Community registration received and waiting for admin review.');
    }
}
