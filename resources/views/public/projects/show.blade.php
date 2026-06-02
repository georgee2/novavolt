<x-layouts.public>

{{-- Hero image --}}
<section class="relative bg-primary overflow-hidden" aria-labelledby="project-heading">
    @if($featuredImage)
        <img src="{{ $featuredImage }}" alt="{{ $project->title }}" class="absolute inset-0 w-full h-full object-cover opacity-20">
    @endif
    <div class="hero-overlay absolute inset-0"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1.5 text-secondary text-sm font-semibold hover:text-white transition-colors mb-6">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            All Projects
        </a>
        <div class="flex flex-wrap gap-2 mb-4">
            @if($project->category) <span class="badge-secondary">{{ $project->category->name }}</span> @endif
            @php $statusMap = ['completed'=>'badge-success','ongoing'=>'badge-warning','active'=>'badge-primary']; @endphp
            <span class="{{ $statusMap[$project->status] ?? 'badge-muted' }}">{{ ucfirst($project->status) }}</span>
        </div>
        <h1 id="project-heading" class="text-4xl lg:text-5xl font-extrabold text-white">{{ $project->title }}</h1>
        <dl class="mt-4 flex flex-wrap gap-6 text-sm text-white/70">
            @if($project->client) <div><dt class="text-white/40 text-xs uppercase tracking-wider">Client</dt><dd class="font-semibold text-white">{{ $project->client }}</dd></div> @endif
            @if($project->location) <div><dt class="text-white/40 text-xs uppercase tracking-wider">Location</dt><dd class="font-semibold text-white">{{ $project->location }}</dd></div> @endif
            @if($project->completion_date) <div><dt class="text-white/40 text-xs uppercase tracking-wider">Completed</dt><dd class="font-semibold text-white">{{ $project->completion_date->format('M Y') }}</dd></div> @endif
        </dl>
    </div>
</section>

<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            {{-- Main content --}}
            <div class="lg:col-span-2 space-y-10">
                @if($project->description)
                    <div>
                        <h2 class="text-xl font-bold text-primary mb-3">Project Overview</h2>
                        <div class="prose text-text-muted leading-relaxed">{!! nl2br(e($project->description)) !!}</div>
                    </div>
                @endif
                @if($project->challenge)
                    <div>
                        <h2 class="text-xl font-bold text-primary mb-3">Challenge</h2>
                        <div class="prose text-text-muted leading-relaxed">{!! nl2br(e($project->challenge)) !!}</div>
                    </div>
                @endif
                @if($project->solution)
                    <div>
                        <h2 class="text-xl font-bold text-primary mb-3">Our Solution</h2>
                        <div class="prose text-text-muted leading-relaxed">{!! nl2br(e($project->solution)) !!}</div>
                    </div>
                @endif
                @if($project->results)
                    <div>
                        <h2 class="text-xl font-bold text-primary mb-3">Results</h2>
                        <div class="prose text-text-muted leading-relaxed">{!! nl2br(e($project->results)) !!}</div>
                    </div>
                @endif

                {{-- Gallery --}}
                @php $gallery = $project->getMedia('gallery'); @endphp
                @if($gallery->isNotEmpty())
                    <div>
                        <h2 class="text-xl font-bold text-primary mb-4">Project Gallery</h2>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3" x-data="{ lightbox: null }">
                            @foreach($gallery as $i => $media)
                                <button
                                    @click="lightbox = {{ $i }}"
                                    class="aspect-square rounded-lg overflow-hidden group bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                    aria-label="View gallery image {{ $i + 1 }}"
                                >
                                    <img
                                        src="{{ $media->getUrl() }}"
                                        alt="{{ $media->custom_properties['alt'] ?? $project->title . ' gallery image' }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                        loading="lazy"
                                    >
                                </button>
                            @endforeach

                            {{-- Lightbox --}}
                            <div
                                x-show="lightbox !== null"
                                x-transition
                                class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4"
                                @keydown.escape.window="lightbox = null"
                                @click.self="lightbox = null"
                            >
                                @foreach($gallery as $i => $media)
                                    <div x-show="lightbox === {{ $i }}" class="relative max-w-5xl w-full">
                                        <img src="{{ $media->getUrl('large') }}" alt="{{ $project->title }}" class="rounded-lg max-h-[80vh] mx-auto object-contain">
                                        <button @click="lightbox = {{ $i > 0 ? $i - 1 : $gallery->count() - 1 }}" class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-12 text-white hover:text-secondary p-2">
                                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                        </button>
                                        <button @click="lightbox = {{ $i < $gallery->count() - 1 ? $i + 1 : 0 }}" class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-12 text-white hover:text-secondary p-2">
                                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                        </button>
                                    </div>
                                @endforeach
                                <button @click="lightbox = null" class="absolute top-4 right-4 text-white hover:text-secondary">
                                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Sidebar: technical info --}}
            <aside>
                <div class="card p-6 sticky top-24">
                    <h3 class="text-sm font-bold text-primary uppercase tracking-wider mb-4 pb-3 border-b border-slate-100">Project Details</h3>
                    <dl class="space-y-3 text-sm">
                        @if($project->voltage_level)
                            <div><dt class="text-xs text-text-muted font-semibold uppercase tracking-wider mb-0.5">Voltage Level</dt><dd class="font-semibold text-text">{{ $project->voltage_level }}</dd></div>
                        @endif
                        @if($project->power_capacity)
                            <div><dt class="text-xs text-text-muted font-semibold uppercase tracking-wider mb-0.5">Power Capacity</dt><dd class="font-semibold text-text">{{ $project->power_capacity }}</dd></div>
                        @endif
                        @if($project->project_duration)
                            <div><dt class="text-xs text-text-muted font-semibold uppercase tracking-wider mb-0.5">Duration</dt><dd class="font-semibold text-text">{{ $project->project_duration }}</dd></div>
                        @endif
                        @if($project->client)
                            <div><dt class="text-xs text-text-muted font-semibold uppercase tracking-wider mb-0.5">Client</dt><dd class="font-semibold text-text">{{ $project->client }}</dd></div>
                        @endif
                        @if($project->location)
                            <div><dt class="text-xs text-text-muted font-semibold uppercase tracking-wider mb-0.5">Location</dt><dd class="font-semibold text-text">{{ $project->location }}</dd></div>
                        @endif
                    </dl>
                    <div class="mt-6 pt-4 border-t border-slate-100">
                        <a href="{{ route('contact.index') }}" class="btn-primary w-full">
                            Enquire About This Project
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

</x-layouts.public>
