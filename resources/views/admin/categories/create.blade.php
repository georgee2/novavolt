<x-layouts.admin>
@section('title', 'New Category')
@section('breadcrumb')
    <a href="{{ route('admin.categories.index') }}" class="hover:text-primary">Categories</a>
    <svg class="w-4 h-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    New
@endsection

<div class="max-w-2xl">
    <h1 class="text-xl font-bold text-primary mb-8">New Category</h1>

    <form action="{{ route('admin.categories.store') }}" method="POST" class="card p-6 space-y-6">
        @csrf
        
        <div>
            <label for="name" class="form-label">Name <span class="text-red-500">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required class="form-control">
            @error('name') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="slug" class="form-label">Slug</label>
            <input type="text" id="slug" name="slug" value="{{ old('slug') }}" class="form-control" placeholder="Leave blank to auto-generate">
            @error('slug') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div>
            <label for="sort_order" class="form-label">Sort Order</label>
            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" class="form-control w-32">
        </div>

        <div class="pt-4 flex items-center gap-4">
            <button type="submit" class="btn-primary">Create Category</button>
            <a href="{{ route('admin.categories.index') }}" class="btn-ghost">Cancel</a>
        </div>
    </form>
</div>
</x-layouts.admin>
