<x-layouts.admin>
@section('title', 'Edit Certification')
@section('breadcrumb')
    <a href="{{ route('admin.certifications.index') }}" class="hover:text-primary">Certifications</a>
    <svg class="w-4 h-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    Edit
@endsection

<div class="max-w-3xl">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-xl font-bold text-primary">Edit Certification</h1>
    </div>

    <form action="{{ route('admin.certifications.update', $certification) }}" method="POST" enctype="multipart/form-data" class="card p-6 space-y-6">
        @csrf @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label for="name" class="form-label">Certification Name <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $certification->name) }}" required class="form-control">
                @error('name') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="issuer" class="form-label">Issuing Organization</label>
                <input type="text" id="issuer" name="issuer" value="{{ old('issuer', $certification->issuer) }}" class="form-control">
            </div>

            <div>
                <label for="issue_date" class="form-label">Issue Date</label>
                <input type="date" id="issue_date" name="issue_date" value="{{ old('issue_date', $certification->issue_date?->format('Y-m-d')) }}" class="form-control">
            </div>

            <div>
                <label for="expiry_date" class="form-label">Expiry Date</label>
                <input type="date" id="expiry_date" name="expiry_date" value="{{ old('expiry_date', $certification->expiry_date?->format('Y-m-d')) }}" class="form-control">
            </div>

            <div class="md:col-span-2 pt-4 border-t border-slate-100 mt-2">
                @if($certification->getFirstMediaUrl('certificate'))
                    <div class="mb-4 p-3 bg-slate-50 border border-slate-200 rounded-lg flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span class="text-sm font-semibold text-text">Current File Uploaded</span>
                        </div>
                        <a href="{{ $certification->getFirstMediaUrl('certificate') }}" target="_blank" class="btn-sm btn-outline">View File</a>
                    </div>
                @endif
                
                <label for="certificate" class="form-label">Replace Certificate File / Image</label>
                <input type="file" id="certificate" name="certificate" accept=".pdf,image/*" class="form-control p-1.5 text-sm">
                <p class="text-xs text-text-muted mt-1">PDF, JPG, PNG, or WebP. Max 10MB.</p>
                @error('certificate') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="pt-4 flex items-center gap-4">
            <button type="submit" class="btn-primary">Save Changes</button>
            <a href="{{ route('admin.certifications.index') }}" class="btn-ghost">Back</a>
        </div>
    </form>
</div>
</x-layouts.admin>
