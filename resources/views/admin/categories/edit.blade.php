<x-layouts.admin>
@section('title', 'Edit Category')
@section('breadcrumb')
    <a href="{{ route('admin.categories.index') }}" class="hover:text-primary">Categories</a>
    <svg class="w-4 h-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    Edit
@endsection

<div class="max-w-2xl">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-xl font-bold text-primary">Edit Category</h1>
    </div>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="card p-6 space-y-6">
        @csrf @method('PUT')
        
        <div>
            <label for="name" class="form-label">Name <span class="text-red-500">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required class="form-control">
            @error('name') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="slug" class="form-label">Slug</label>
            <input type="text" id="slug" name="slug" value="{{ old('slug', $category->slug) }}" class="form-control">
            @error('slug') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
        </div>

        <div>
            <label for="sort_order" class="form-label">Sort Order</label>
            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" class="form-control w-32">
        </div>

        <div class="pt-4 flex items-center gap-4 border-t border-slate-100">
            <button type="submit" class="btn-primary">Save Changes</button>
            <a href="{{ route('admin.categories.index') }}" class="btn-ghost">Back</a>
            
            <button form="delete-form" type="submit" class="text-xs font-semibold text-red-500 hover:text-red-700 ml-auto">Delete Category</button>
        </div>
    </form>
    
    <form id="delete-form" action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="hidden" x-data @submit.prevent="if(confirm('Delete this category?')) $el.submit()">
        @csrf @method('DELETE')
    </form>
</div>
</x-layouts.admin>
