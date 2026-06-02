<x-layouts.admin>
@section('title', 'New Certification')
@section('breadcrumb')
    <a href="{{ route('admin.certifications.index') }}" class="hover:text-primary">Certifications</a>
    <svg class="w-4 h-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    New
@endsection

<div class="max-w-3xl">
    <h1 class="text-xl font-bold text-primary mb-8">New Certification</h1>

    <form action="{{ route('admin.certifications.store') }}" method="POST" enctype="multipart/form-data" class="card p-6 space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label for="name" class="form-label">Certification Name <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required class="form-control">
                @error('name') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="issuer" class="form-label">Issuing Organization</label>
                <input type="text" id="issuer" name="issuer" value="{{ old('issuer') }}" class="form-control">
            </div>

            <div>
                <label for="issue_date" class="form-label">Issue Date</label>
                <input type="date" id="issue_date" name="issue_date" value="{{ old('issue_date') }}" class="form-control">
            </div>

            <div>
                <label for="expiry_date" class="form-label">Expiry Date</label>
                <input type="date" id="expiry_date" name="expiry_date" value="{{ old('expiry_date') }}" class="form-control">
            </div>

            <div class="md:col-span-2 pt-2 border-t border-slate-100 mt-2">
                <label for="certificate" class="form-label">Certificate File / Image</label>
                <input type="file" id="certificate" name="certificate" accept=".pdf,image/*" class="form-control p-1.5 text-sm">
                <p class="text-xs text-text-muted mt-1">PDF, JPG, PNG, or WebP. Max 10MB.</p>
                @error('certificate') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="pt-4 flex items-center gap-4">
            <button type="submit" class="btn-primary">Add Certification</button>
            <a href="{{ route('admin.certifications.index') }}" class="btn-ghost">Cancel</a>
        </div>
    </form>
</div>
</x-layouts.admin>
