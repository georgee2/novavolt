<x-layouts.admin>
@section('title', 'Users')
@section('breadcrumb', 'Users')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-bold text-primary">User Management</h1>
    <a href="{{ route('admin.users.create') }}" class="btn-primary btn-sm">+ New User</a>
</div>

<div class="card overflow-hidden">
    <table class="data-table">
        <thead>
            <tr>
                <th>User</th>
                <th>Email</th>
                <th>Role</th>
                <th class="hidden sm:table-cell">Created</th>
                <th class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center shrink-0">
                                <span class="text-xs font-bold text-primary">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </div>
                            <span class="font-semibold text-sm text-text">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="text-sm text-text-muted">{{ $user->email }}</td>
                    <td>
                        @php
                            $role = $user->getRoleNames()->first() ?? 'None';
                            $badge = $role === 'super-admin' ? 'badge-danger' : ($role === 'admin' ? 'badge-primary' : 'badge-secondary');
                        @endphp
                        <span class="{{ $badge }}">{{ Str::title(str_replace('-', ' ', $role)) }}</span>
                    </td>
                    <td class="hidden sm:table-cell text-xs text-text-muted">{{ $user->created_at->format('M j, Y') }}</td>
                    <td class="text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="text-xs font-semibold text-primary hover:text-primary-light">Edit</a>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" x-data @submit.prevent="if(confirm('Delete this user?')) $el.submit()">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-500 hover:text-red-700">Delete</button>
                                </form>
                            @else
                                <span class="text-xs text-text-muted italic px-2">You</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-slate-100">{{ $users->links() }}</div>
</div>
</x-layouts.admin>
