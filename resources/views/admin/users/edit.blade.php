<x-layouts.admin>
@section('title', 'Edit User')
@section('breadcrumb')
    <a href="{{ route('admin.users.index') }}" class="hover:text-primary">Users</a>
    <svg class="w-4 h-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    Edit
@endsection

<div class="max-w-2xl">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-xl font-bold text-primary">Edit User</h1>
    </div>

    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="card p-6 space-y-6">
        @csrf @method('PUT')
        
        <div>
            <label class="form-label">Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="form-control">
            @error('name') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label">Email Address <span class="text-red-500">*</span></label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="form-control">
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label">Role <span class="text-red-500">*</span></label>
            <select name="role" required class="form-control" {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ old('role', $user->getRoleNames()->first()) === $role->name ? 'selected' : '' }}>
                        {{ Str::title(str_replace('-', ' ', $role->name)) }}
                    </option>
                @endforeach
            </select>
            @if($user->id === auth()->id())
                <input type="hidden" name="role" value="{{ $user->getRoleNames()->first() }}">
                <p class="text-xs text-amber-600 mt-1">You cannot change your own role.</p>
            @endif
            @error('role') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="pt-4 border-t border-slate-100">
            <h3 class="text-sm font-bold text-primary mb-4">Change Password</h3>
            <p class="text-xs text-text-muted mb-4">Leave blank if you don't want to change the password.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control" autocomplete="new-password">
                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password">
                </div>
            </div>
        </div>

        <div class="pt-4 flex items-center gap-4 border-t border-slate-100">
            <button type="submit" class="btn-primary">Save Changes</button>
            <a href="{{ route('admin.users.index') }}" class="btn-ghost">Back</a>
        </div>
    </form>
</div>
</x-layouts.admin>
