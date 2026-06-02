<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomepageController extends Controller
{
    public function index()
    {
        $this->authorize('view homepage');
        $sections = HomepageSection::orderBy('sort_order')->get();
        return view('admin.homepage.index', compact('sections'));
    }

    public function update(Request $request)
    {
        $this->authorize('edit homepage');

        foreach ($request->sections ?? [] as $key => $data) {
            HomepageSection::where('section_key', $key)->update([
                'title'      => $data['title'] ?? null,
                'subtitle'   => $data['subtitle'] ?? null,
                'body'       => $data['body'] ?? null,
                'is_active'  => isset($data['is_active']),
                'sort_order' => $data['sort_order'] ?? 0,
                'meta'       => isset($data['meta']) ? json_decode($data['meta'], true) : null,
            ]);
            Cache::forget("homepage_section_{$key}");
        }

        Cache::forget('homepage_sections_all');
        activity()->causedBy(auth()->user())->log('Updated homepage sections');

        return back()->with('success', 'Homepage content updated.');
    }
}
