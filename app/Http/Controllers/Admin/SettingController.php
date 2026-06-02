<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function index()
    {
        $this->authorize('view settings');
        $settings = Setting::orderBy('group')->orderBy('label')->get()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $this->authorize('edit settings');

        foreach ($request->settings ?? [] as $key => $value) {
            Setting::where('key', $key)->update(['value' => $value]);
        }

        // Handle image uploads for logo/favicon
        foreach (['logo', 'favicon'] as $imageKey) {
            if ($request->hasFile($imageKey)) {
                $path = $request->file($imageKey)->store("settings/{$imageKey}", 'public');
                Setting::where('key', $imageKey)->update(['value' => $path]);
            }
        }

        // Bust all settings cache
        Cache::forget('app_settings');
        Cache::forget('app_settings_group_general');
        Cache::forget('app_settings_group_contact');
        Cache::forget('app_settings_group_social');
        Cache::forget('app_settings_group_seo');

        activity()->causedBy(auth()->user())->log('Updated company settings');

        return back()->with('success', 'Settings saved successfully.');
    }
}
