@php
    $companyName = \App\Models\Setting::get('company_name', 'NovaVolt');
    $logo = \App\Models\Setting::get('logo');
    $navLinks = [
        ['label' => 'Home',           'route' => 'home'],
        ['label' => 'About',          'route' => 'about'],
        ['label' => 'Services',       'route' => 'services.index'],
        ['label' => 'Projects',       'route' => 'projects.index'],
        ['label' => 'Certifications', 'route' => 'certifications.index'],
        ['label' => 'Contact',        'route' => 'contact.index'],
    ];
@endphp

<header
    class="sticky top-0 z-40 w-full bg-white/95 backdrop-blur-sm border-b border-slate-100 shadow-sm"
    x-data="{ mobileOpen: false, scrolled: false }"
    x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 })"
    :class="{ 'shadow-card': scrolled }"
>
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" aria-label="Main navigation">
        <div class="flex items-center justify-between h-18">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:rounded">
                @if($logo)
                    <img src="{{ asset('storage/' . $logo) }}" alt="{{ $companyName }}" class="h-10 w-auto">
                @else
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 bg-primary rounded flex items-center justify-center">
                            <svg class="w-5 h-5 text-secondary" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-extrabold text-primary tracking-tight">{{ $companyName }}</span>
                    </div>
                @endif
            </a>

            {{-- Desktop nav --}}
            <div class="hidden lg:flex items-center gap-1">
                @foreach($navLinks as $link)
                    <a
                        href="{{ route($link['route']) }}"
                        id="nav-{{ Str::slug($link['label']) }}"
                        class="px-4 py-2 text-sm font-semibold rounded transition-colors duration-150 {{ request()->routeIs(rtrim($link['route'], '.index') . '*') ? 'text-primary bg-primary/8' : 'text-text-muted hover:text-primary hover:bg-primary/5' }}"
                    >{{ $link['label'] }}</a>
                @endforeach
            </div>

            {{-- Desktop CTA --}}
            <div class="hidden lg:flex items-center gap-3">
                @php $phone = \App\Models\Setting::get('phone_primary'); @endphp
                @if($phone)
                    <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}" class="text-sm font-semibold text-text-muted hover:text-primary transition-colors flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ $phone }}
                    </a>
                @endif
                <a href="{{ route('contact.index') }}" id="nav-cta-contact" class="btn-primary btn-sm">Get in Touch</a>
            </div>

            {{-- Mobile menu button --}}
            <button
                @click="mobileOpen = !mobileOpen"
                class="lg:hidden p-2 rounded-lg text-text-muted hover:text-primary hover:bg-primary/5 transition-colors"
                aria-label="Toggle menu"
                :aria-expanded="mobileOpen"
            >
                <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Mobile menu --}}
        <div
            x-show="mobileOpen"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="lg:hidden border-t border-slate-100 py-3"
        >
            @foreach($navLinks as $link)
                <a href="{{ route($link['route']) }}" class="flex px-4 py-2.5 text-sm font-semibold {{ request()->routeIs(rtrim($link['route'], '.index') . '*') ? 'text-primary' : 'text-text-muted' }} hover:text-primary">
                    {{ $link['label'] }}
                </a>
            @endforeach
            <div class="px-4 pt-3 pb-1">
                <a href="{{ route('contact.index') }}" class="btn-primary w-full">Get in Touch</a>
            </div>
        </div>
    </nav>
</header>
