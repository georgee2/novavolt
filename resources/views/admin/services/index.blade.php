<x-layouts.admin>
@section('title', 'Services')
@section('breadcrumb', 'Services')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-bold text-primary">Services</h1>
    <a href="{{ route('admin.services.create') }}" class="btn-primary btn-sm">+ New Service</a>
</div>

<div class="card overflow-hidden">
    <table class="data-table">
        <thead>
            <tr>
                <th>Service</th>
                <th class="hidden sm:table-cell">Description</th>
                <th>Status</th>
                <th class="hidden lg:table-cell">Order</th>
                <th class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody x-data x-sortable="order" data-url="{{ route('admin.services.reorder') }}">
            @forelse($services as $service)
                <tr data-id="{{ $service->id }}" class="{{ $service->trashed() ? 'opacity-50' : '' }}">
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="cursor-move text-slate-300 hover:text-slate-500 handle hidden lg:block">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/></svg>
                            </div>
                            @if($service->getFirstMediaUrl('icon_image'))
                                <img src="{{ $service->getFirstMediaUrl('icon_image') }}" class="w-10 h-10 rounded-lg object-cover shrink-0 bg-primary/5" alt="">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-primary/8 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5 text-primary/50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                            @endif
                            <p class="font-semibold text-sm text-text">{{ $service->title }}</p>
                        </div>
                    </td>
                    <td class="hidden sm:table-cell text-xs text-text-muted">
                        {{ Str::limit($service->short_description, 50) }}
                    </td>
                    <td>
                        @if($service->is_active)
                            <span class="badge-success">Active</span>
                        @else
                            <span class="badge-muted">Draft</span>
                        @endif
                    </td>
                    <td class="hidden lg:table-cell text-text-muted text-xs tabular-nums">{{ $service->display_order }}</td>
                    <td class="text-right">
                        <div class="flex items-center justify-end gap-2">
                            @if(!$service->trashed())
                                <a href="{{ route('admin.services.edit', $service) }}" class="text-xs font-semibold text-primary hover:text-primary-light">Edit</a>
                                <a href="{{ route('services.show', $service) }}" target="_blank" class="text-xs font-semibold text-text-muted hover:text-primary">↗</a>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" x-data @submit.prevent="if(confirm('Delete this service?')) $el.submit()">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-500 hover:text-red-700">Delete</button>
                                </form>
                            @else
                                <span class="badge-danger">Deleted</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-8 text-text-muted text-sm">No services found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-slate-100">{{ $services->links() }}</div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.directive('sortable', (el, { expression }, { evaluate }) => {
            if(!el.dataset.url) return;
            new Sortable(el, {
                handle: '.handle',
                animation: 150,
                onEnd: function (evt) {
                    let order = [];
                    el.querySelectorAll('tr[data-id]').forEach(tr => order.push(tr.dataset.id));
                    fetch(el.dataset.url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ order: order })
                    });
                }
            });
        });
    });
</script>
@endpush
</x-layouts.admin>
