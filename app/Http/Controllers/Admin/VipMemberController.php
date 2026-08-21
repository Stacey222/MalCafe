<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VipMember;
use Illuminate\Http\Request;

class VipMemberController extends Controller
{
    public function index()
    {
        return view('admin.vip-members.index', [
            'members' => VipMember::latest()->paginate(12),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'points' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['points'] = (int) ($validated['points'] ?? 0);
        $validated['phone'] = $validated['whatsapp'];
        $validated['tier'] = VipMember::tierForPoints($validated['points']);

        VipMember::create($validated);

        return back()->with('success', 'VIP member saved.');
    }

    public function update(Request $request, VipMember $vipMember)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:30'],
            'points' => ['required', 'integer', 'min:0'],
        ]);

        $validated['phone'] = $validated['whatsapp'];
        $validated['tier'] = VipMember::tierForPoints((int) $validated['points']);

        $vipMember->update($validated);

        return back()->with('success', 'VIP member updated.');
    }

    public function destroy(VipMember $vipMember)
    {
        $vipMember->delete();

        return back()->with('success', 'VIP member deleted.');
    }
}
