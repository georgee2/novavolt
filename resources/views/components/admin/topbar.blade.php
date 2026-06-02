<header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
    {{-- Mobile sidebar toggle --}}
    <button
        @click="sidebarOpen = !sidebarOpen"
        class="lg:hidden p-2 rounded-lg text-slate-500 hover:text-primary hover:bg-primary/5 transition-colors"
        aria-label="Open sidebar"
    >
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>

    {{-- Page breadcrumb / title --}}
    <div class="flex items-center gap-2 text-sm text-text-muted">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-primary transition-colors">Dashboard</a>
        @hasSection('breadcrumb')
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            @yield('breadcrumb')
        @endif
    </div>

    {{-- Right side --}}
    <div class="flex items-center gap-3">
        {{-- New messages badge --}}
        @php $newMessages = \App\Models\ContactMessage::where('status','new')->count(); @endphp
        @if($newMessages > 0)
            <a
                href="{{ route('admin.messages.index') }}"
                class="relative p-2 rounded-lg text-slate-500 hover:text-primary hover:bg-primary/5 transition-colors"
                id="topbar-messages"
                aria-label="{{ $newMessages }} new messages"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-secondary text-primary text-[10px] font-bold flex items-center justify-center">{{ $newMessages }}</span>
            </a>
        @endif

        {{-- View site --}}
        <a
            href="{{ route('home') }}"
            target="_blank"
            rel="noopener noreferrer"
            class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-text-muted hover:text-primary transition-colors px-3 py-1.5 rounded-lg border border-slate-200 hover:border-primary/30"
        >
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            View Site
        </a>
    </div>
</header>
