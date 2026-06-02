<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $this->authorize('view categories');
        $categories = ProjectCategory::withCount('projects')->orderBy('sort_order')->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $this->authorize('create categories');
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create categories');
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'slug'        => 'nullable|string|max:120|unique:project_categories,slug',
            'description' => 'nullable|string|max:500',
            'sort_order'  => 'nullable|integer|min:0',
        ]);

        $category = ProjectCategory::create($data);
        activity()->causedBy(auth()->user())->performedOn($category)->log('created');

        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function edit(ProjectCategory $category)
    {
        $this->authorize('edit categories');
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, ProjectCategory $category)
    {
        $this->authorize('edit categories');
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'slug'        => 'nullable|string|max:120|unique:project_categories,slug,' . $category->id,
            'description' => 'nullable|string|max:500',
            'sort_order'  => 'nullable|integer|min:0',
        ]);

        $category->update($data);
        activity()->causedBy(auth()->user())->performedOn($category)->log('updated');

        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    public function destroy(ProjectCategory $category)
    {
        $this->authorize('delete categories');
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted.');
    }
}
