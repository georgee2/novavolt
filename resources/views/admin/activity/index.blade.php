<x-layouts.admin>
@section('title', 'Activity Log')
@section('breadcrumb', 'Activity Log')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-bold text-primary">Activity Log</h1>
</div>

<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search action…" class="form-control py-2 flex-1 min-w-48 text-sm">
    <button type="submit" class="btn-primary btn-sm">Filter</button>
    @if(request()->has('search'))
        <a href="{{ route('admin.activity.index') }}" class="btn-ghost btn-sm">Clear</a>
    @endif
</form>

<div class="card overflow-hidden">
    <table class="data-table">
        <thead>
            <tr>
                <th>User</th>
                <th>Action</th>
                <th>Model</th>
                <th class="hidden sm:table-cell">Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($activities as $log)
                <tr>
                    <td>
                        <div class="flex items-center gap-2 text-sm font-semibold text-primary">
                            <div class="w-6 h-6 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <span class="text-[10px]">{{ strtoupper(substr($log->causer?->name ?? 'S', 0, 1)) }}</span>
                            </div>
                            {{ $log->causer?->name ?? 'System' }}
                        </div>
                    </td>
                    <td>
                        @php
                            $badgeMap = ['created' => 'badge-success', 'updated' => 'badge-warning', 'deleted' => 'badge-danger'];
                            $badgeClass = $badgeMap[$log->description] ?? 'badge-muted';
                        @endphp
                        <span class="{{ $badgeClass }}">{{ ucfirst($log->description) }}</span>
                    </td>
                    <td class="text-xs font-mono text-text-muted">
                        {{ $log->subject_type ? class_basename($log->subject_type) . ' #' . $log->subject_id : '—' }}
                    </td>
                    <td class="hidden sm:table-cell text-xs text-text-muted">
                        {{ $log->created_at->format('M j, Y H:i:s') }}
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center py-8 text-text-muted text-sm">No activity recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-slate-100">{{ $activities->links() }}</div>
</div>
</x-layouts.admin>
