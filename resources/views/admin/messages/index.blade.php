<x-layouts.admin>
@section('title', 'Messages')
@section('breadcrumb', 'Messages')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-bold text-primary">Contact Messages</h1>
    @if(request('status') !== 'new')
        <a href="{{ route('admin.messages.index', ['status' => 'new']) }}" class="btn-sm btn-outline">New Only</a>
    @endif
</div>

<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, email, company…" class="form-control py-2 flex-1 min-w-48 text-sm">
    <select name="status" class="form-control py-2 w-36 text-sm">
        <option value="">All Status</option>
        @foreach(['new','contacted','closed'] as $s)
            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn-primary btn-sm">Filter</button>
    @if(request()->hasAny(['search','status']))
        <a href="{{ route('admin.messages.index') }}" class="btn-ghost btn-sm">Clear</a>
    @endif
</form>

<div class="card overflow-hidden">
    <table class="data-table">
        <thead>
            <tr>
                <th>From</th>
                <th class="hidden md:table-cell">Service</th>
                <th class="hidden sm:table-cell">Status</th>
                <th class="hidden lg:table-cell">Received</th>
                <th class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($messages as $msg)
                <tr class="{{ is_null($msg->read_at) ? 'bg-amber-50/40' : '' }}">
                    <td>
                        <div class="flex items-center gap-2">
                            @if(is_null($msg->read_at))
                                <span class="w-2 h-2 rounded-full bg-secondary shrink-0" title="Unread"></span>
                            @else
                                <span class="w-2 h-2 shrink-0"></span>
                            @endif
                            <div>
                                <p class="font-semibold text-sm text-text">{{ $msg->name }}</p>
                                <p class="text-xs text-text-muted">{{ $msg->email }}</p>
                                @if($msg->company) <p class="text-xs text-text-muted">{{ $msg->company }}</p> @endif
                            </div>
                        </div>
                    </td>
                    <td class="hidden md:table-cell text-xs text-text-muted">{{ $msg->service ?? '—' }}</td>
                    <td class="hidden sm:table-cell">
                        @php $sc = ['new'=>'badge-warning','contacted'=>'badge-primary','closed'=>'badge-muted']; @endphp
                        <span class="{{ $sc[$msg->status] ?? 'badge-muted' }}">{{ ucfirst($msg->status) }}</span>
                    </td>
                    <td class="hidden lg:table-cell text-xs text-text-muted">{{ $msg->created_at->diffForHumans() }}</td>
                    <td class="text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.messages.show', $msg) }}" class="text-xs font-semibold text-primary hover:text-primary-light">View</a>
                            <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" x-data @submit.prevent="if(confirm('Delete this message?')) $el.submit()">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-500 hover:text-red-700">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center py-10 text-text-muted text-sm">No messages found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-slate-100">{{ $messages->links() }}</div>
</div>
</x-layouts.admin>
