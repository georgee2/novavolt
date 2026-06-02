<x-layouts.admin>
@section('title', 'View Message')
@section('breadcrumb')
    <a href="{{ route('admin.messages.index') }}" class="hover:text-primary">Messages</a>
    <svg class="w-4 h-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    View Message
@endsection

<div class="max-w-4xl">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-xl font-bold text-primary">Message Details</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.messages.index') }}" class="btn-ghost btn-sm">Back</a>
            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" x-data @submit.prevent="if(confirm('Delete this message?')) $el.submit()">
                @csrf @method('DELETE')
                <button type="submit" class="btn-outline btn-sm text-red-600 border-red-200 hover:bg-red-50 hover:text-red-700 hover:border-red-300">Delete</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="card p-6">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                    <div>
                        <h2 class="font-bold text-primary text-lg">{{ $message->name }}</h2>
                        <a href="mailto:{{ $message->email }}" class="text-sm text-secondary hover:underline font-semibold">{{ $message->email }}</a>
                    </div>
                    <span class="text-xs text-text-muted">{{ $message->created_at->format('M j, Y \a\t g:i A') }}</span>
                </div>
                
                <div class="prose max-w-none text-text-muted text-sm whitespace-pre-wrap">{{ $message->message }}</div>
            </div>
            
            <div class="card p-6">
                <h3 class="text-sm font-bold text-primary mb-4">Update Status</h3>
                <form action="{{ route('admin.messages.update-status', $message) }}" method="POST" class="flex gap-3 items-end">
                    @csrf @method('PATCH')
                    <div class="flex-1">
                        <select name="status" class="form-control">
                            @foreach(['new' => 'New', 'contacted' => 'Contacted', 'closed' => 'Closed'] as $val => $label)
                                <option value="{{ $val }}" {{ $message->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-primary">Update</button>
                </form>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-5 space-y-4">
                <h3 class="text-sm font-bold text-primary">Sender Details</h3>
                
                <div>
                    <p class="text-xs text-text-muted font-bold uppercase tracking-wider mb-1">Company</p>
                    <p class="text-sm font-semibold text-text">{{ $message->company ?? '—' }}</p>
                </div>
                
                <div>
                    <p class="text-xs text-text-muted font-bold uppercase tracking-wider mb-1">Phone</p>
                    @if($message->phone)
                        <a href="tel:{{ $message->phone }}" class="text-sm font-semibold text-secondary hover:underline">{{ $message->phone }}</a>
                    @else
                        <p class="text-sm text-text-muted">—</p>
                    @endif
                </div>
                
                <div>
                    <p class="text-xs text-text-muted font-bold uppercase tracking-wider mb-1">Service Requested</p>
                    <p class="text-sm font-semibold text-text">{{ $message->service ?? '—' }}</p>
                </div>

                <div>
                    <p class="text-xs text-text-muted font-bold uppercase tracking-wider mb-1">IP Address</p>
                    <p class="text-sm text-text-muted">{{ $message->ip_address ?? '—' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
</x-layouts.admin>
