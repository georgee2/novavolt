<x-layouts.admin>
@section('title', 'Edit Project')
@section('breadcrumb')
    <a href="{{ route('admin.projects.index') }}" class="hover:text-primary">Projects</a>
    <svg class="w-4 h-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    {{ Str::limit($project->title, 40) }}
@endsection

<div class="max-w-4xl">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-xl font-bold text-primary">Edit Project</h1>
        <a href="{{ route('projects.show', $project) }}" target="_blank" class="btn-ghost btn-sm text-xs">View on site ↗</a>
    </div>

    <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf @method('PUT')
        @include('admin.projects._form', ['project' => $project, 'categories' => $categories])
        <div class="flex items-center gap-4 pt-4 border-t border-slate-100">
            <button type="submit" class="btn-primary">Save Changes</button>
            <a href="{{ route('admin.projects.index') }}" class="btn-ghost">Back</a>
            <button form="delete-project-form" type="submit" class="btn text-red-600 hover:text-red-800 text-sm font-semibold ml-auto">Delete Project</button>
        </div>
    </form>

    <form id="delete-project-form" action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="hidden" x-data @submit.prevent="if(confirm('Delete this project?')) $el.submit()">
        @csrf @method('DELETE')
    </form>

    {{-- Gallery Management --}}
    <div class="mt-10 pt-8 border-t border-slate-100">
        <h2 class="text-lg font-bold text-primary mb-4">Gallery</h2>

        @if($gallery->isNotEmpty())
            <div class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 mb-6">
                @foreach($gallery as $media)
                    <div class="relative group">
                        <img src="{{ $media->getUrl() }}" class="w-full aspect-square object-cover rounded-lg" alt="">
                        <button
                            type="button"
                            class="absolute top-1 right-1 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity text-xs"
                            onclick="if(confirm('Remove this image?')) { fetch('{{ route('admin.projects.gallery.delete', [$project, $media]) }}', {method:'DELETE', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}', 'Accept':'application/json'}}).then(() => this.closest('.group').remove()) }"
                        >✕</button>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-text-muted mb-4">No gallery images yet.</p>
        @endif

        {{-- Upload new images --}}
        <form
            action="{{ route('admin.projects.gallery.upload', $project) }}"
            method="POST"
            enctype="multipart/form-data"
            x-data="{ files: [] }"
            class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center hover:border-primary/40 transition-colors"
            id="gallery-upload-form"
        >
            @csrf
            <input
                type="file"
                name="images[]"
                id="gallery-input"
                multiple
                accept="image/*"
                class="hidden"
                @change="files = Array.from($event.target.files)"
                x-ref="fileInput"
            >
            <button type="button" @click="$refs.fileInput.click()" class="btn-outline btn-sm mb-3">
                Choose Images
            </button>
            <p class="text-xs text-text-muted">Max 10MB per image. JPG, PNG, WebP.</p>
            <template x-if="files.length > 0">
                <div>
                    <p class="text-sm font-semibold text-primary mt-3 mb-2" x-text="files.length + ' image(s) selected'"></p>
                    <button type="submit" class="btn-primary btn-sm">Upload Gallery</button>
                </div>
            </template>
        </form>
    </div>
</div>
</x-layouts.admin>
