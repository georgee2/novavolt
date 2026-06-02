<x-layouts.public>

<section class="bg-primary py-20 relative overflow-hidden">
    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b from-secondary to-transparent"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 mb-4"><div class="w-8 h-px bg-secondary"></div><span class="text-secondary text-xs font-bold uppercase tracking-widest">Portfolio</span></div>
        <h1 class="text-4xl lg:text-5xl font-extrabold text-white">Our Projects</h1>
        <p class="text-white/70 mt-3 max-w-xl">Browse our portfolio of completed and ongoing electrical engineering projects.</p>
    </div>
</section>

{{-- Filter & Search --}}
<section class="bg-white border-b border-slate-100 sticky top-[72px] z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <form method="GET" action="{{ route('projects.index') }}" class="flex flex-wrap gap-3 items-end" role="search">
            {{-- Search --}}
            <div class="flex-1 min-w-48">
                <label for="search" class="form-label text-xs">Search</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Project, client, location…" class="form-control py-2">
            </div>
            {{-- Category --}}
            <div class="w-44">
                <label for="category" class="form-label text-xs">Category</label>
                <select id="category" name="category" class="form-control py-2">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            {{-- Status --}}
            <div class="w-36">
                <label for="status" class="form-label text-xs">Status</label>
                <select id="status" name="status" class="form-control py-2">
                    <option value="">All</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="ongoing" {{ request('status') === 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                </select>
            </div>
            <button type="submit" class="btn-primary py-2">Filter</button>
            @if(request()->hasAny(['search','category','status']))
                <a href="{{ route('projects.index') }}" class="btn-ghost py-2 text-xs">Clear</a>
            @endif
        </form>
    </div>
</section>

<section class="py-16 lg:py-24 bg-surface-muted">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($projects->isEmpty())
            <div class="text-center py-20">
                <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                <p class="text-text-muted font-semibold">No projects found matching your criteria.</p>
                <a href="{{ route('projects.index') }}" class="btn-primary mt-6">Clear Filters</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($projects as $project)
                    <a href="{{ route('projects.show', $project) }}" class="group relative rounded-xl overflow-hidden bg-slate-200 aspect-[4/3] block shadow-card hover:shadow-card-hover transition-shadow animate-on-scroll">
                        @if($project->getFirstMediaUrl('featured_image', 'medium'))
                            <img src="{{ $project->getFirstMediaUrl('featured_image', 'medium') }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-primary to-primary-light flex items-center justify-center">
                                <svg class="w-14 h-14 text-white/20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                        @endif
                        <div class="project-card-overlay"></div>
                        <div class="absolute inset-x-0 bottom-0 p-5 translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                            @if($project->category)
                                <span class="badge-secondary mb-2">{{ $project->category->name }}</span>
                            @endif
                            <h2 class="text-white font-bold text-base leading-tight">{{ $project->title }}</h2>
                            @if($project->location) <p class="text-white/60 text-xs mt-0.5">{{ $project->location }}</p> @endif
                        </div>
                        @php
                            $statusColors = ['completed' => 'badge-success', 'ongoing' => 'badge-warning', 'active' => 'badge-primary'];
                        @endphp
                        <div class="absolute top-3 right-3">
                            <span class="{{ $statusColors[$project->status] ?? 'badge-muted' }}">{{ ucfirst($project->status) }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="mt-10">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
</section>

</x-layouts.public>
