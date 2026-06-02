<x-layouts.admin>
@section('title', 'Dashboard')

{{-- Page header --}}
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-primary">Dashboard</h1>
        <p class="text-sm text-text-muted mt-0.5">Welcome back, {{ auth()->user()->name }}</p>
    </div>
    <p class="text-xs text-text-muted hidden sm:block">{{ now()->format('l, F j, Y') }}</p>
</div>

{{-- KPI Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php
        $kpis = [
            ['label' => 'Total Projects',      'value' => $stats['projects'],       'icon' => 'briefcase', 'color' => 'bg-blue-50 text-blue-600',    'route' => 'admin.projects.index'],
            ['label' => 'Total Services',      'value' => $stats['services'],       'icon' => 'lightning', 'color' => 'bg-amber-50 text-amber-600',  'route' => 'admin.services.index'],
            ['label' => 'Total Certifications','value' => $stats['certifications'], 'icon' => 'badge',     'color' => 'bg-emerald-50 text-emerald-600','route' => 'admin.certifications.index'],
            ['label' => 'New Messages',        'value' => $stats['new_messages'],   'icon' => 'mail',      'color' => 'bg-rose-50 text-rose-600',    'route' => 'admin.messages.index'],
        ];
    @endphp

    @foreach($kpis as $kpi)
        <a href="{{ route($kpi['route']) }}" class="card card-body flex items-center gap-4 hover:shadow-card-hover transition-shadow" id="kpi-{{ Str::slug($kpi['label']) }}">
            <div class="w-11 h-11 rounded-xl {{ $kpi['color'] }} flex items-center justify-center shrink-0">
                @include('components.admin.icon', ['name' => $kpi['icon']])
            </div>
            <div>
                <p class="text-2xl font-extrabold text-primary tabular-nums">{{ number_format($kpi['value']) }}</p>
                <p class="text-xs font-semibold text-text-muted">{{ $kpi['label'] }}</p>
            </div>
        </a>
    @endforeach
</div>

{{-- Content grid --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Recent Activity --}}
    <div class="lg:col-span-2 card">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-primary">Recent Activity</h2>
            <a href="{{ route('admin.activity.index') }}" class="text-xs text-secondary hover:underline font-semibold">View all</a>
        </div>
        <div class="divide-y divide-slate-50">
            @forelse($recentActivity as $activity)
                <div class="px-6 py-3 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-full bg-primary/8 flex items-center justify-center shrink-0 mt-0.5">
                        <span class="text-[10px] font-bold text-primary">{{ strtoupper(substr($activity->causer?->name ?? 'S', 0, 1)) }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs text-text">
                            <span class="font-semibold">{{ $activity->causer?->name ?? 'System' }}</span>
                            {{ $activity->description }}
                            @if($activity->subject_type)
                                <span class="text-text-muted"> on {{ class_basename($activity->subject_type) }}</span>
                            @endif
                        </p>
                        <p class="text-[10px] text-text-muted mt-0.5">{{ $activity->created_at->diffForHumans() }}</p>
                    </div>
                    @php
                        $badgeMap = ['created' => 'badge-success', 'updated' => 'badge-warning', 'deleted' => 'badge-danger'];
                        $badgeClass = $badgeMap[$activity->description] ?? 'badge-muted';
                    @endphp
                    <span class="{{ $badgeClass }}">{{ ucfirst($activity->description) }}</span>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-xs text-text-muted">No activity yet.</div>
            @endforelse
        </div>
    </div>

    {{-- Recent Messages --}}
    <div class="card">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-primary">New Messages</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-xs text-secondary hover:underline font-semibold">View all</a>
        </div>
        <div class="divide-y divide-slate-50">
            @forelse($recentMessages as $message)
                <a href="{{ route('admin.messages.show', $message) }}" class="block px-6 py-3 hover:bg-slate-50 transition-colors">
                    <div class="flex items-center justify-between gap-2 mb-0.5">
                        <p class="text-xs font-semibold text-text truncate">{{ $message->name }}</p>
                        <span class="badge-secondary shrink-0">New</span>
                    </div>
                    @if($message->company)
                        <p class="text-[10px] text-text-muted">{{ $message->company }}</p>
                    @endif
                    <p class="text-[10px] text-text-muted mt-1">{{ $message->created_at->diffForHumans() }}</p>
                </a>
            @empty
                <div class="px-6 py-8 text-center text-xs text-text-muted">No new messages.</div>
            @endforelse
        </div>

        {{-- Quick links --}}
        <div class="px-6 py-4 border-t border-slate-100">
            <h3 class="text-xs font-bold text-text-muted uppercase tracking-wider mb-3">Quick Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('admin.projects.create') }}" class="flex items-center gap-2 text-xs font-semibold text-primary hover:text-primary-light transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Project
                </a>
                <a href="{{ route('admin.services.create') }}" class="flex items-center gap-2 text-xs font-semibold text-primary hover:text-primary-light transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Service
                </a>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-2 text-xs font-semibold text-primary hover:text-primary-light transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Settings
                </a>
            </div>
        </div>
    </div>

</div>
</x-layouts.admin>
