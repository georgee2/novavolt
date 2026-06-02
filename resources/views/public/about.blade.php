<x-layouts.public>

{{-- Page header --}}
<section class="bg-primary py-20 relative overflow-hidden" aria-labelledby="about-heading">
    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-gradient-to-b from-secondary to-transparent"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 mb-4">
            <div class="w-8 h-px bg-secondary"></div>
            <span class="text-secondary text-xs font-bold uppercase tracking-widest">Who We Are</span>
        </div>
        <h1 id="about-heading" class="text-4xl lg:text-5xl font-extrabold text-white">About NovaVolt</h1>
        <p class="text-white/70 mt-3 max-w-xl">Trusted engineering expertise delivering power solutions since our founding.</p>
    </div>
</section>

{{-- Company Overview --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="animate-on-scroll">
                <span class="section-label"><span class="w-8 h-px bg-secondary inline-block"></span> Our Story</span>
                <h2 class="section-title">Engineering Excellence, Delivered</h2>
                <p class="text-text-muted leading-relaxed mb-4">NovaVolt is a leading electrical engineering and power solutions company, specialising in the design, installation, and maintenance of electrical infrastructure across industrial, commercial, and utility-scale sectors.</p>
                <p class="text-text-muted leading-relaxed">Our team of certified engineers brings decades of combined experience to every project — from high-voltage substations and power distribution networks to solar energy systems and industrial electrical installations.</p>
                <a href="{{ route('contact.index') }}" class="btn-primary mt-8 inline-flex">Get in Touch</a>
            </div>
            <div class="animate-on-scroll grid grid-cols-2 gap-4">
                <div class="rounded-xl bg-primary p-6 text-white">
                    <div class="w-10 h-10 rounded-lg bg-secondary/20 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-secondary" fill="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="font-bold mb-1">Mission</h3>
                    <p class="text-white/70 text-sm">To deliver reliable, safe, and innovative power solutions that enable our clients to operate with confidence.</p>
                </div>
                <div class="rounded-xl bg-surface-muted border border-slate-200 p-6 mt-6">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <h3 class="font-bold text-primary mb-1">Vision</h3>
                    <p class="text-text-muted text-sm">To be the most trusted electrical engineering partner across the region, known for quality, safety, and innovation.</p>
                </div>
                <div class="rounded-xl bg-secondary/10 border border-secondary/20 p-6 col-span-2">
                    <h3 class="font-bold text-primary mb-3">Core Values</h3>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach(['Safety First', 'Integrity', 'Excellence', 'Innovation', 'Reliability', 'Partnership'] as $value)
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-secondary shrink-0"></span>
                                <span class="text-sm font-semibold text-primary">{{ $value }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Stats --}}
@if($stats && isset($stats->meta['stats']))
<section class="bg-primary py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 divide-x divide-white/10">
            @foreach($stats->meta['stats'] as $stat)
                <div class="stat-card">
                    <p class="stat-value">{{ $stat['value'] }}</p>
                    <p class="stat-label">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

</x-layouts.public>
