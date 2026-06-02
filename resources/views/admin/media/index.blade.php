<x-layouts.admin>
@section('title', 'Media Library')
@section('breadcrumb', 'Media Library')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-bold text-primary">Media Library</h1>
</div>

<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search filename…" class="form-control py-2 flex-1 min-w-48 text-sm">
    <select name="type" class="form-control py-2 w-36 text-sm">
        <option value="">All Types</option>
        <option value="image" {{ request('type') === 'image' ? 'selected' : '' }}>Images</option>
        <option value="application" {{ request('type') === 'application' ? 'selected' : '' }}>Documents</option>
    </select>
    <button type="submit" class="btn-primary btn-sm">Filter</button>
    @if(request()->hasAny(['search', 'type']))
        <a href="{{ route('admin.media.index') }}" class="btn-ghost btn-sm">Clear</a>
    @endif
</form>

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-6">
    @forelse($media as $item)
        <div class="card p-2 group relative">
            <div class="aspect-square bg-slate-50 rounded-lg overflow-hidden flex items-center justify-center mb-2">
                @if(Str::startsWith($item->mime_type, 'image/'))
                    <img src="{{ $item->getUrl() ?? $item->getUrl() }}" class="w-full h-full object-cover" loading="lazy" alt="{{ $item->name }}">
                @else
                    <svg class="w-10 h-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                @endif
            </div>
            <div class="truncate text-[10px] text-text font-semibold px-1" title="{{ $item->file_name }}">{{ $item->file_name }}</div>
            <div class="flex items-center justify-between px-1 mt-1 text-[9px] text-text-muted">
                <span>{{ strtoupper(explode('/', $item->mime_type)[1] ?? 'FILE') }}</span>
                <span>{{ number_format($item->size / 1024, 0) }} KB</span>
            </div>

            <div class="absolute inset-0 bg-primary/90 opacity-0 group-hover:opacity-100 transition-opacity rounded-xl flex flex-col items-center justify-center gap-2">
                <a href="{{ $item->getUrl() }}" target="_blank" class="btn-sm bg-white text-primary hover:bg-slate-100 px-3 py-1 text-xs">View File</a>
                <form action="{{ route('admin.media.destroy', $item) }}" method="POST" class="m-0" x-data @submit.prevent="if(confirm('Delete this media file?')) $el.submit()">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-red-300 hover:text-red-400">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12 card text-text-muted text-sm">
            No media files found.
        </div>
    @endforelse
</div>

<div class="px-4 py-3">{{ $media->links() }}</div>

</x-layouts.admin>
