@php
    $companyName = \App\Models\Setting::get('company_name', 'NovaVolt');
    $nav = [
        ['label' => 'Dashboard',     'route' => 'admin.dashboard',          'icon' => 'home',          'permission' => null],
        ['label' => 'Projects',      'route' => 'admin.projects.index',     'icon' => 'briefcase',     'permission' => 'view projects'],
        ['label' => 'Categories',    'route' => 'admin.categories.index',   'icon' => 'tag',           'permission' => 'view categories'],
        ['label' => 'Services',      'route' => 'admin.services.index',     'icon' => 'lightning',     'permission' => 'view services'],
        ['label' => 'Certifications','route' => 'admin.certifications.index','icon' => 'badge',        'permission' => 'view certifications'],
        ['label' => 'Messages',      'route' => 'admin.messages.index',     'icon' => 'mail',          'permission' => 'view messages'],
        ['label' => 'Media',         'route' => 'admin.media.index',        'icon' => 'photo',         'permission' => 'view media'],
        ['label' => 'Homepage',      'route' => 'admin.homepage.index',     'icon' => 'layout',        'permission' => 'view homepage'],
        ['label' => 'SEO',           'route' => 'admin.seo.index',          'icon' => 'search',        'permission' => 'view seo'],
        ['label' => 'Settings',      'route' => 'admin.settings.index',     'icon' => 'cog',           'permission' => 'view settings'],
        ['label' => 'Users',         'route' => 'admin.users.index',        'icon' => 'users',         'permission' => 'view users'],
        ['label' => 'Activity Log',  'route' => 'admin.activity.index',     'icon' => 'clock',         'permission' => 'view activity logs'],
    ];
@endphp

{{-- Desktop sidebar --}}
<aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 bg-primary z-30">
    {{-- Logo --}}
    <div class="flex items-center gap-2.5 px-6 py-5 border-b border-white/10">
        <div class="w-7 h-7 bg-secondary rounded flex items-center justify-center">
            <svg class="w-4 h-4 text-primary" fill="currentColor" viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
        </div>
        <div>
            <span class="text-sm font-extrabold text-white tracking-tight">{{ $companyName }}</span>
            <p class="text-[10px] text-white/40 font-medium uppercase tracking-wider">Admin Panel</p>
        </div>
    </div>

    {{-- Nav items --}}
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5" aria-label="Admin navigation">
        @foreach($nav as $item)
            @if(!$item['permission'] || auth()->user()->can($item['permission']))
                @php
                    $isActive = request()->routeIs(rtrim($item['route'], '.index') . '*');
                    $newMessages = $item['route'] === 'admin.messages.index'
                        ? \App\Models\ContactMessage::where('status','new')->count()
                        : 0;
                @endphp
                <a
                    href="{{ route($item['route']) }}"
                    id="sidebar-{{ Str::slug($item['label']) }}"
                    class="nav-item {{ $isActive ? 'active' : '' }} group"
                >
                    @include('components.admin.icon', ['name' => $item['icon']])
                    <span class="flex-1">{{ $item['label'] }}</span>
                    @if($newMessages > 0)
                        <span class="ml-auto inline-flex items-center justify-center w-5 h-5 rounded-full bg-secondary text-primary text-[10px] font-bold">{{ $newMessages }}</span>
                    @endif
                </a>
            @endif
        @endforeach
    </nav>

    {{-- User info --}}
    <div class="border-t border-white/10 p-4">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-full bg-secondary/20 flex items-center justify-center text-secondary font-bold text-sm">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                <p class="text-[10px] text-white/50 truncate">{{ auth()->user()->getRoleNames()->first() }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-white/40 hover:text-white transition-colors p-1" title="Logout">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- Mobile sidebar --}}
<aside
    class="fixed inset-y-0 left-0 z-30 w-64 bg-primary transform lg:hidden"
    x-show="sidebarOpen"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
>
    <div class="flex items-center justify-between px-6 py-5 border-b border-white/10">
        <span class="text-sm font-extrabold text-white">{{ $companyName }}</span>
        <button @click="sidebarOpen = false" class="text-white/60 hover:text-white">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-0.5">
        @foreach($nav as $item)
            @if(!$item['permission'] || auth()->user()->can($item['permission']))
                <a href="{{ route($item['route']) }}" class="nav-item {{ request()->routeIs(rtrim($item['route'], '.index') . '*') ? 'active' : '' }}">
                    @include('components.admin.icon', ['name' => $item['icon']])
                    {{ $item['label'] }}
                </a>
            @endif
        @endforeach
    </nav>
</aside>

{{-- Spacer for fixed desktop sidebar --}}
<div class="hidden lg:block lg:w-64 lg:shrink-0"></div>
