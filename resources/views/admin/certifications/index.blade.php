<x-layouts.admin>
@section('title', 'Certifications')
@section('breadcrumb', 'Certifications')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-bold text-primary">Certifications</h1>
    <a href="{{ route('admin.certifications.create') }}" class="btn-primary btn-sm">+ New Certification</a>
</div>

<div class="card overflow-hidden">
    <table class="data-table">
        <thead>
            <tr>
                <th>Certification Name</th>
                <th class="hidden sm:table-cell">Issuer</th>
                <th class="hidden md:table-cell">Issue Date</th>
                <th>Validity</th>
                <th class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($certifications as $cert)
                <tr class="{{ $cert->trashed() ? 'opacity-50' : '' }}">
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-secondary/10 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                            </div>
                            <div>
                                <p class="font-semibold text-sm text-text">{{ $cert->name }}</p>
                                @if($cert->getFirstMediaUrl('certificate'))
                                    <a href="{{ $cert->getFirstMediaUrl('certificate') }}" target="_blank" class="text-[10px] text-primary hover:underline flex items-center gap-1 mt-0.5"><svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg> Attachment</a>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="hidden sm:table-cell text-xs text-text-muted">{{ $cert->issuer ?? '—' }}</td>
                    <td class="hidden md:table-cell text-xs text-text-muted">{{ $cert->issue_date?->format('M Y') ?? '—' }}</td>
                    <td>
                        @if($cert->expiry_date)
                            @if($cert->isExpired())
                                <span class="badge-danger">Expired</span>
                            @else
                                <span class="badge-success">Valid until {{ $cert->expiry_date->format('M Y') }}</span>
                            @endif
                        @else
                            <span class="badge-muted">No expiry</span>
                        @endif
                    </td>
                    <td class="text-right">
                        <div class="flex items-center justify-end gap-2">
                            @if(!$cert->trashed())
                                <a href="{{ route('admin.certifications.edit', $cert) }}" class="text-xs font-semibold text-primary hover:text-primary-light">Edit</a>
                                <form action="{{ route('admin.certifications.destroy', $cert) }}" method="POST" x-data @submit.prevent="if(confirm('Delete this certification?')) $el.submit()">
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
                <tr><td colspan="5" class="text-center py-8 text-text-muted text-sm">No certifications found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-slate-100">{{ $certifications->links() }}</div>
</div>
</x-layouts.admin>
