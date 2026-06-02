<x-layouts.admin>
@section('title', 'New User')
@section('breadcrumb')
    <a href="{{ route('admin.users.index') }}" class="hover:text-primary">Users</a>
    <svg class="w-4 h-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    New
@endsection

<div class="max-w-2xl">
    <h1 class="text-xl font-bold text-primary mb-8">New User</h1>

    <form action="{{ route('admin.users.store') }}" method="POST" class="card p-6 space-y-6">
        @csrf
        
        <div>
            <label class="form-label">Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" required class="form-control">
            @error('name') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label">Email Address <span class="text-red-500">*</span></label>
            <input type="email" name="email" value="{{ old('email') }}" required class="form-control">
            @error('email') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="form-label">Role <span class="text-red-500">*</span></label>
            <select name="role" required class="form-control">
                <option value="">Select Role</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}" {{ old('role') === $role->name ? 'selected' : '' }}>
                        {{ Str::title(str_replace('-', ' ', $role->name)) }}
                    </option>
                @endforeach
            </select>
            @error('role') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div class="pt-4 border-t border-slate-100">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="form-label">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" required class="form-control" autocomplete="new-password">
                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Confirm Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password_confirmation" required class="form-control" autocomplete="new-password">
                </div>
            </div>
        </div>

        <div class="pt-4 flex items-center gap-4">
            <button type="submit" class="btn-primary">Create User</button>
            <a href="{{ route('admin.users.index') }}" class="btn-ghost">Cancel</a>
        </div>
    </form>
</div>
</x-layouts.admin>
