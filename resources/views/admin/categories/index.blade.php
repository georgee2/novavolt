<x-layouts.admin>
@section('title', 'Categories')
@section('breadcrumb', 'Categories')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-bold text-primary">Project Categories</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn-primary btn-sm">+ New Category</a>
</div>

<div class="card overflow-hidden max-w-4xl">
    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Slug</th>
                <th>Projects</th>
                <th>Order</th>
                <th class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr>
                    <td class="font-semibold">{{ $category->name }}</td>
                    <td class="text-text-muted">{{ $category->slug }}</td>
                    <td>
                        <span class="badge-secondary">{{ $category->projects_count }}</span>
                    </td>
                    <td class="text-text-muted">{{ $category->sort_order }}</td>
                    <td class="text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="text-xs font-semibold text-primary hover:text-primary-light">Edit</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" x-data @submit.prevent="if(confirm('Delete this category?')) $el.submit()">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-500 hover:text-red-700">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-8 text-text-muted text-sm">No categories found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-slate-100">{{ $categories->links() }}</div>
</div>
</x-layouts.admin>
