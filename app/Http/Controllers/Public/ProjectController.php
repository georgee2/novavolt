<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\SeoSetting;
use Artesaos\SEOTools\Facades\SEOTools;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $seo = SeoSetting::forPage('projects');
        SEOTools::setTitle($seo?->meta_title ?? 'Projects | ' . config('app.name'));
        SEOTools::setDescription($seo?->meta_description ?? 'Browse NovaVolt\'s portfolio of completed and ongoing electrical engineering projects.');

        $query = Project::with('category')
            ->whereNull('deleted_at');

        // Filter by category slug
        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        // Filter by status
        if ($request->filled('status') && in_array($request->status, ['active', 'completed', 'ongoing'])) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('client', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $projects   = $query->latest('completion_date')->paginate(12)->withQueryString();
        $categories = ProjectCategory::orderBy('sort_order')->get();

        return view('public.projects.index', compact('projects', 'categories'));
    }

    public function show(Project $project)
    {
        if ($project->trashed()) {
            abort(404);
        }

        $project->load(['category', 'images']);

        $seo = $project->seoSetting;
        SEOTools::setTitle($seo?->meta_title ?? $project->title . ' | ' . config('app.name'));
        SEOTools::setDescription($seo?->meta_description ?? \Illuminate\Support\Str::limit(strip_tags($project->description ?? ''), 160));

        $featuredImage = $project->getFirstMediaUrl('featured_image', 'large');
        if ($seo?->og_image) {
            SEOTools::opengraph()->addImage($seo->og_image);
        } elseif ($featuredImage = $project->getFirstMediaUrl('featured_image')) {
            SEOTools::opengraph()->addImage($featuredImage);
        }

        return view('public.projects.show', compact('project', 'featuredImage'));
    }
}
