<x-layouts.public>

{{-- ─── HERO ────────────────────────────────────────────────────────────── --}}
@php $hero = $sections->get('hero'); @endphp
<section class="relative min-h-[600px] lg:min-h-[700px] flex items-center overflow-hidden bg-primary" aria-labelledby="hero-heading">
    {{-- Background pattern --}}
    <div class="absolute inset-0 opacity-5">
        <svg class="w-full h-full" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid slice">
            <defs>
                <pattern id="grid" x="0" y="0" width="10" height="10" patternUnits="userSpaceOnUse">
                    <path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#grid)"/>
        </svg>
    </div>

    {{-- Accent bar --}}
    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b from-secondary via-accent to-transparent"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="max-w-3xl">
            {{-- Label --}}
            <div class="flex items-center gap-2 mb-6">
                <div class="w-8 h-px bg-secondary"></div>
                <span class="text-secondary text-xs font-bold uppercase tracking-[0.2em]">Engineering Power Solutions</span>
            </div>

            {{-- Headline --}}
            <h1 id="hero-heading" class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight mb-6 text-balance">
                @if($hero)
                    {!! nl2br(e($hero->title)) !!}
                @else
                    Engineering Power Solutions
                @endif
            </h1>

            {{-- Supporting text --}}
            @if($hero?->subtitle)
                <p class="text-lg sm:text-xl text-white/75 leading-relaxed mb-10 max-w-xl">{{ $hero->subtitle }}</p>
            @endif

            {{-- CTAs --}}
            <div class="flex flex-wrap gap-4">
                @php
                    $ctaPrimary = $hero?->meta['cta_primary_label'] ?? 'View Our Projects';
                    $ctaPrimaryUrl = $hero?->meta['cta_primary_url'] ?? route('projects.index');
                    $ctaSecondary = $hero?->meta['cta_secondary_label'] ?? 'Get in Touch';
                    $ctaSecondaryUrl = $hero?->meta['cta_secondary_url'] ?? route('contact.index');
                @endphp
                <a href="{{ $ctaPrimaryUrl }}" id="hero-cta-primary" class="btn-secondary btn-lg">
                    {{ $ctaPrimary }}
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="{{ $ctaSecondaryUrl }}" id="hero-cta-secondary" class="btn-outline-white btn-lg">{{ $ctaSecondary }}</a>
            </div>
        </div>
    </div>

    {{-- Diagonal cut --}}
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 60" fill="none" preserveAspectRatio="none" class="w-full h-12 text-white fill-current">
            <path d="M0 60L1440 0V60H0Z"/>
        </svg>
    </div>
</section>

{{-- ─── SERVICES OVERVIEW ───────────────────────────────────────────────── --}}
@if($services->isNotEmpty())
<section class="py-20 lg:py-28 bg-white" aria-labelledby="services-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14 animate-on-scroll">
            <span class="section-label"><span class="w-8 h-px bg-secondary inline-block"></span> Our Expertise</span>
            <h2 id="services-heading" class="section-title mx-auto">What We Do</h2>
            <p class="section-subtitle mx-auto text-center">Comprehensive electrical engineering services delivered with precision, safety, and reliability.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $service)
                <a href="{{ route('services.show', $service) }}" class="card p-6 group animate-on-scroll" style="animation-delay: {{ $loop->index * 80 }}ms">
                    <div class="w-12 h-12 rounded-xl bg-primary/8 flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-white transition-all duration-200">
                        <svg class="w-6 h-6 text-primary group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-primary mb-2 group-hover:text-primary-light transition-colors">{{ $service->title }}</h3>
                    @if($service->short_description)
                        <p class="text-sm text-text-muted leading-relaxed line-clamp-3">{{ $service->short_description }}</p>
                    @endif
                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-secondary mt-4">
                        Learn more
                        <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </span>
                </a>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('services.index') }}" class="btn-outline">View All Services</a>
        </div>
    </div>
</section>
@endif

{{-- ─── FEATURED PROJECTS ───────────────────────────────────────────────── --}}
@if($featured->isNotEmpty())
<section class="py-20 lg:py-28 bg-surface-muted" aria-labelledby="projects-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-14 animate-on-scroll">
            <div>
                <span class="section-label"><span class="w-8 h-px bg-secondary inline-block"></span> Portfolio</span>
                <h2 id="projects-heading" class="section-title mb-0">Featured Projects</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="btn-outline shrink-0">View All Projects</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featured as $project)
                <a href="{{ route('projects.show', $project) }}" class="group relative rounded-xl overflow-hidden bg-slate-200 aspect-[4/3] block animate-on-scroll shadow-card hover:shadow-card-hover transition-shadow">
                    @if($project->getFirstMediaUrl('featured_image', 'medium'))
                        <img
                            src="{{ $project->getFirstMediaUrl('featured_image', 'medium') }}"
                            alt="{{ $project->title }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            loading="lazy"
                        >
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-primary to-primary-light flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/20" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                    @endif
                    <div class="project-card-overlay"></div>
                    <div class="absolute inset-x-0 bottom-0 p-5 translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                        @if($project->category)
                            <span class="badge-secondary mb-2">{{ $project->category->name }}</span>
                        @endif
                        <h3 class="text-white font-bold text-lg leading-tight">{{ $project->title }}</h3>
                        @if($project->client)
                            <p class="text-white/70 text-xs mt-1">{{ $project->client }}</p>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ─── STATS ───────────────────────────────────────────────────────────── --}}
@if(isset($sections['stats']) && $sections['stats']->meta)
@php $stats = $sections['stats']->meta['stats'] ?? []; @endphp
@if(count($stats))
<section class="bg-primary py-16 lg:py-20" aria-label="Company statistics">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 divide-x divide-white/10">
            @foreach($stats as $stat)
                <div class="stat-card animate-on-scroll">
                    <p class="stat-value">{{ $stat['value'] }}</p>
                    <p class="stat-label">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endif

{{-- ─── CERTIFICATIONS PREVIEW ──────────────────────────────────────────── --}}
@if($certifications->isNotEmpty())
<section class="py-20 lg:py-28 bg-white" aria-labelledby="certs-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14 animate-on-scroll">
            <span class="section-label"><span class="w-8 h-px bg-secondary inline-block"></span> Accreditations</span>
            <h2 id="certs-heading" class="section-title mx-auto">Certified & Trusted</h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($certifications as $cert)
                <div class="card card-body text-center animate-on-scroll p-4">
                    <div class="w-10 h-10 rounded-full bg-secondary/15 mx-auto flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                    </div>
                    <p class="text-xs font-bold text-primary leading-tight">{{ $cert->name }}</p>
                    @if($cert->issuer)
                        <p class="text-[10px] text-text-muted mt-1">{{ $cert->issuer }}</p>
                    @endif
                </div>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('certifications.index') }}" class="btn-outline">View All Certifications</a>
        </div>
    </div>
</section>
@endif

{{-- ─── CTA SECTION ─────────────────────────────────────────────────────── --}}
@php $cta = $sections->get('cta'); @endphp
<section class="py-20 lg:py-28 bg-primary" aria-label="Call to action">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4">{{ $cta?->title ?? 'Ready to Power Your Next Project?' }}</h2>
        <p class="text-white/70 text-lg mb-10">{{ $cta?->subtitle ?? 'Talk to our engineering team today.' }}</p>
        <a href="{{ $cta?->meta['cta_url'] ?? route('contact.index') }}" id="cta-contact" class="btn-secondary btn-lg">
            {{ $cta?->meta['cta_label'] ?? 'Contact Us' }}
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>
</section>

</x-layouts.public>
