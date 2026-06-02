<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    private array $staticPages = ['home', 'about', 'services', 'projects', 'certifications', 'contact'];

    public function index()
    {
        $this->authorize('view seo');
        $seoSettings = collect($this->staticPages)->mapWithKeys(function ($page) {
            return [$page => SeoSetting::firstOrNew(['page_key' => $page])];
        });
        return view('admin.seo.index', compact('seoSettings'));
    }

    public function update(Request $request, string $pageKey)
    {
        $this->authorize('edit seo');

        if (!in_array($pageKey, $this->staticPages)) {
            abort(404);
        }

        $data = $request->validate([
            'meta_title'       => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'keywords'         => 'nullable|string|max:500',
            'canonical_url'    => 'nullable|url',
            'og_image'         => 'nullable|image|max:2048',
        ]);

        $seo = SeoSetting::firstOrNew(['page_key' => $pageKey]);
        $seo->fill($data)->save();

        if ($request->hasFile('og_image')) {
            $path = $request->file('og_image')->store("seo/{$pageKey}", 'public');
            $seo->update(['og_image' => asset('storage/' . $path)]);
        }

        return back()->with('success', ucfirst($pageKey) . ' SEO settings updated.');
    }
}
