<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateWebsiteSettingRequest;
use App\Models\WebsiteSetting;
use Illuminate\Support\Facades\Storage;

class WebsiteSettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings.edit', [
            'settings' => WebsiteSetting::current(),
        ]);
    }

    public function update(UpdateWebsiteSettingRequest $request)
    {
        $settings = WebsiteSetting::current();
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }

            $data['logo'] = $request->file('logo')->store('settings', 'public');
        }

        $settings->update($data);

        return back()->with('success', 'Website settings updated.');
    }
}
