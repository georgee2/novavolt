<x-layouts.public>

<section class="bg-primary py-20 relative overflow-hidden">
    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b from-secondary to-transparent"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 mb-4"><div class="w-8 h-px bg-secondary"></div><span class="text-secondary text-xs font-bold uppercase tracking-widest">Accreditations</span></div>
        <h1 class="text-4xl lg:text-5xl font-extrabold text-white">Certifications</h1>
        <p class="text-white/70 mt-3 max-w-xl">Our industry certifications and accreditations demonstrating commitment to quality and safety.</p>
    </div>
</section>

<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($certifications->isEmpty())
            <p class="text-text-muted text-center py-12">No certifications listed at this time.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($certifications as $cert)
                    <div class="card p-6 flex flex-col animate-on-scroll">
                        <div class="w-12 h-12 rounded-xl bg-secondary/15 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                        </div>
                        <h2 class="font-bold text-primary mb-1">{{ $cert->name }}</h2>
                        @if($cert->issuer) <p class="text-xs text-text-muted mb-3">{{ $cert->issuer }}</p> @endif
                        <div class="flex items-center gap-3 text-xs text-text-muted mt-auto pt-3 border-t border-slate-100">
                            @if($cert->issue_date)
                                <span>Issued: {{ $cert->issue_date->format('M Y') }}</span>
                            @endif
                            @if($cert->expiry_date)
                                <span class="{{ $cert->isExpired() ? 'text-red-500' : 'text-emerald-600' }}">
                                    {{ $cert->isExpired() ? 'Expired' : 'Valid until ' . $cert->expiry_date->format('M Y') }}
                                </span>
                            @endif
                        </div>
                        @if($cert->getFirstMediaUrl('certificate'))
                            <a href="{{ $cert->getFirstMediaUrl('certificate') }}" target="_blank" rel="noopener noreferrer" class="btn-outline btn-sm mt-4 text-center">
                                View Certificate
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

</x-layouts.public>
