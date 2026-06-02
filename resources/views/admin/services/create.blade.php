<x-layouts.admin>
@section('title', 'New Service')
@section('breadcrumb')
    <a href="{{ route('admin.services.index') }}" class="hover:text-primary">Services</a>
    <svg class="w-4 h-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    New
@endsection

<div class="max-w-4xl">
    <h1 class="text-xl font-bold text-primary mb-8">New Service</h1>

    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        
        <div class="lg:col-span-2 space-y-6">
            <div class="card p-6 space-y-6">
                <div>
                    <label for="title" class="form-label">Title <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required class="form-control">
                    @error('title') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug') }}" class="form-control">
                    @error('slug') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="short_description" class="form-label">Short Description</label>
                    <textarea id="short_description" name="short_description" rows="3" class="form-control">{{ old('short_description') }}</textarea>
                </div>

                <div>
                    <label for="full_description" class="form-label">Full Description</label>
                    <textarea id="full_description" name="full_description" rows="8" class="form-control">{{ old('full_description') }}</textarea>
                </div>
            </div>
            
            <div class="flex items-center gap-4">
                <button type="submit" class="btn-primary">Create Service</button>
                <a href="{{ route('admin.services.index') }}" class="btn-ghost">Cancel</a>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-5 space-y-4">
                <h3 class="text-sm font-bold text-primary border-b border-slate-100 pb-2">Status</h3>
                <div class="flex items-center gap-3">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="w-4 h-4 accent-secondary rounded">
                    <label for="is_active" class="text-sm font-semibold text-text cursor-pointer">Active / Published</label>
                </div>
            </div>

            <div class="card p-5 space-y-4">
                <h3 class="text-sm font-bold text-primary border-b border-slate-100 pb-2">Icon / Image</h3>
                <div>
                    <label for="icon_image" class="form-label text-xs">Upload Icon (Image)</label>
                    <input type="file" id="icon_image" name="icon_image" accept="image/*" class="text-sm text-text-muted w-full">
                    <p class="text-xs text-text-muted mt-1">SVG, PNG, or JPG recommended. Displayed on the homepage services grid.</p>
                </div>
            </div>
        </div>
    </form>
</div>
</x-layouts.admin>
