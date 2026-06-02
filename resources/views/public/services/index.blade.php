<x-layouts.public>

<section class="bg-primary py-20 relative overflow-hidden">
    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b from-secondary to-transparent"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 mb-4"><div class="w-8 h-px bg-secondary"></div><span class="text-secondary text-xs font-bold uppercase tracking-widest">What We Do</span></div>
        <h1 class="text-4xl lg:text-5xl font-extrabold text-white">Our Services</h1>
        <p class="text-white/70 mt-3 max-w-xl">Comprehensive electrical engineering solutions tailored to your needs.</p>
    </div>
</section>

<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($services->isEmpty())
            <p class="text-text-muted text-center py-12">No services available at this time.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($services as $service)
                    <a href="{{ route('services.show', $service) }}" class="card p-6 group animate-on-scroll">
                        <div class="w-12 h-12 rounded-xl bg-primary/8 flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-white transition-all duration-200">
                            <svg class="w-6 h-6 text-primary group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <h2 class="text-lg font-bold text-primary mb-2 group-hover:text-primary-light transition-colors">{{ $service->title }}</h2>
                        @if($service->short_description)
                            <p class="text-sm text-text-muted leading-relaxed">{{ $service->short_description }}</p>
                        @endif
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-secondary mt-4">
                            Learn more <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

</x-layouts.public>
