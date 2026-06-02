<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Spatie\Activitylog\Facades\LogActivity;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view projects');

        $query = Project::with('category')->withTrashed();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $projects   = $query->latest()->paginate(15)->withQueryString();
        $categories = ProjectCategory::orderBy('sort_order')->get();

        return view('admin.projects.index', compact('projects', 'categories'));
    }

    public function create()
    {
        $this->authorize('create projects');
        $categories = ProjectCategory::orderBy('sort_order')->get();
        return view('admin.projects.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorize('create projects');

        $validated = $this->validateProject($request);

        $project = Project::create($validated);

        // Featured image
        if ($request->hasFile('featured_image')) {
            $project->addMediaFromRequest('featured_image')
                ->toMediaCollection('featured_image');
        }

        activity()
            ->causedBy(auth()->user())
            ->performedOn($project)
            ->log('created');

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Project created successfully.');
    }

    public function edit(Project $project)
    {
        $this->authorize('edit projects');
        $categories = ProjectCategory::orderBy('sort_order')->get();
        $gallery    = $project->getMedia('gallery');
        $featured   = $project->getFirstMedia('featured_image');
        return view('admin.projects.edit', compact('project', 'categories', 'gallery', 'featured'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorize('edit projects');

        $validated = $this->validateProject($request, $project);
        $project->update($validated);

        if ($request->hasFile('featured_image')) {
            $project->clearMediaCollection('featured_image');
            $project->addMediaFromRequest('featured_image')
                ->toMediaCollection('featured_image');
        }

        activity()
            ->causedBy(auth()->user())
            ->performedOn($project)
            ->log('updated');

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete projects');
        $project->delete();

        activity()
            ->causedBy(auth()->user())
            ->performedOn($project)
            ->log('deleted');

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project moved to trash.');
    }

    public function uploadGallery(Request $request, Project $project)
    {
        $this->authorize('edit projects');
        $request->validate(['images.*' => 'required|image|max:10240']);

        foreach ($request->file('images', []) as $image) {
            $project->addMedia($image)->toMediaCollection('gallery');
        }

        return redirect()->back()->with('success', 'Gallery images uploaded successfully.');
    }

    public function deleteGalleryItem(Project $project, \Spatie\MediaLibrary\MediaCollections\Models\Media $media)
    {
        $this->authorize('edit projects');
        $media->delete();
        
        return redirect()->back()->with('success', 'Image removed from gallery.');
    }

    public function reorderGallery(Request $request, Project $project)
    {
        $this->authorize('edit projects');
        $request->validate(['order' => 'required|array', 'order.*' => 'integer']);

        foreach ($request->order as $position => $mediaId) {
            $project->media()->where('id', $mediaId)->update(['order_column' => $position + 1]);
        }

        return response()->json(['success' => true]);
    }

    private function validateProject(Request $request, ?Project $project = null): array
    {
        return $request->validate([
            'title'             => ['required', 'string', 'max:255'],
            'slug'              => ['nullable', 'string', 'max:255', 'unique:projects,slug' . ($project ? ",{$project->id}" : '')],
            'category_id'       => ['nullable', 'exists:project_categories,id'],
            'client'            => ['nullable', 'string', 'max:255'],
            'location'          => ['nullable', 'string', 'max:255'],
            'completion_date'   => ['nullable', 'date'],
            'status'            => ['required', 'in:active,completed,ongoing'],
            'is_featured'       => ['boolean'],
            'description'       => ['nullable', 'string'],
            'challenge'         => ['nullable', 'string'],
            'solution'          => ['nullable', 'string'],
            'results'           => ['nullable', 'string'],
            'voltage_level'     => ['nullable', 'string', 'max:100'],
            'power_capacity'    => ['nullable', 'string', 'max:100'],
            'project_duration'  => ['nullable', 'string', 'max:100'],
            'featured_image'    => ['nullable', 'image', 'max:10240'],
        ]);
    }
}
