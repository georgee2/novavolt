<x-layouts.admin>
@section('title', 'Projects')
@section('breadcrumb', 'Projects')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-bold text-primary">Projects</h1>
    <a href="{{ route('admin.projects.create') }}" id="new-project-btn" class="btn-primary btn-sm">+ New Project</a>
</div>

{{-- Filters --}}
<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title…" class="form-control py-2 flex-1 min-w-48 text-sm">
    <select name="category" class="form-control py-2 w-44 text-sm">
        <option value="">All Categories</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
        @endforeach
    </select>
    <select name="status" class="form-control py-2 w-36 text-sm">
        <option value="">All Status</option>
        @foreach(['completed','ongoing','active'] as $s)
            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn-primary btn-sm">Filter</button>
    @if(request()->hasAny(['search','category','status']))
        <a href="{{ route('admin.projects.index') }}" class="btn-ghost btn-sm">Clear</a>
    @endif
</form>

<div class="card overflow-hidden">
    <table class="data-table">
        <thead>
            <tr>
                <th>Project</th>
                <th class="hidden md:table-cell">Category</th>
                <th class="hidden sm:table-cell">Status</th>
                <th class="hidden lg:table-cell">Featured</th>
                <th class="hidden lg:table-cell">Date</th>
                <th class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($projects as $project)
                <tr class="{{ $project->trashed() ? 'opacity-50' : '' }}">
                    <td>
                        <div class="flex items-center gap-3">
                            @if($project->getFirstMediaUrl('featured_image'))
                                <img src="{{ $project->getFirstMediaUrl('featured_image') }}" class="w-10 h-10 rounded-lg object-cover shrink-0" alt="">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-primary/8 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-primary/40" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16"/></svg>
                                </div>
                            @endif
                            <div>
                                <p class="font-semibold text-sm text-text">{{ $project->title }}</p>
                                @if($project->client) <p class="text-xs text-text-muted">{{ $project->client }}</p> @endif
                            </div>
                        </div>
                    </td>
                    <td class="hidden md:table-cell"><span class="badge-primary">{{ $project->category?->name ?? '—' }}</span></td>
                    <td class="hidden sm:table-cell">
                        @php $sc = ['completed'=>'badge-success','ongoing'=>'badge-warning','active'=>'badge-primary']; @endphp
                        <span class="{{ $sc[$project->status] ?? 'badge-muted' }}">{{ ucfirst($project->status) }}</span>
                    </td>
                    <td class="hidden lg:table-cell">
                        @if($project->is_featured)
                            <svg class="w-4 h-4 text-secondary" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @else
                            <span class="text-slate-200">—</span>
                        @endif
                    </td>
                    <td class="hidden lg:table-cell text-xs text-text-muted">{{ $project->completion_date?->format('M Y') ?? '—' }}</td>
                    <td class="text-right">
                        <div class="flex items-center justify-end gap-2">
                            @if(!$project->trashed())
                                <a href="{{ route('admin.projects.edit', $project) }}" class="text-xs font-semibold text-primary hover:text-primary-light">Edit</a>
                                <a href="{{ route('projects.show', $project) }}" target="_blank" class="text-xs font-semibold text-text-muted hover:text-primary" title="View on site">↗</a>
                                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" x-data @submit.prevent="if(confirm('Delete this project?')) $el.submit()">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-500 hover:text-red-700">Delete</button>
                                </form>
                            @else
                                <span class="badge-danger">Deleted</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center py-10 text-text-muted text-sm">No projects found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-slate-100">{{ $projects->links() }}</div>
</div>
</x-layouts.admin>
