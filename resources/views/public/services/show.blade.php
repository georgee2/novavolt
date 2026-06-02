<x-layouts.public>

<section class="bg-primary py-20 relative overflow-hidden">
    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b from-secondary to-transparent"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1.5 text-secondary text-sm font-semibold hover:text-white transition-colors mb-6">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            All Services
        </a>
        <h1 class="text-4xl lg:text-5xl font-extrabold text-white">{{ $service->title }}</h1>
        @if($service->short_description)
            <p class="text-white/70 mt-3 max-w-xl">{{ $service->short_description }}</p>
        @endif
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($service->full_description)
            <div class="prose prose-lg max-w-none text-text-muted leading-relaxed">
                {!! nl2br(e($service->full_description)) !!}
            </div>
        @endif

        <div class="mt-12 border-t border-slate-100 pt-10 flex flex-wrap gap-4">
            <a href="{{ route('contact.index') }}" class="btn-primary">Enquire About This Service</a>
            <a href="{{ route('services.index') }}" class="btn-outline">All Services</a>
        </div>
    </div>
</section>

</x-layouts.public>
