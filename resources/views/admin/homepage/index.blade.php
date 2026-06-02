<x-layouts.admin>
@section('title', 'Homepage Sections')
@section('breadcrumb', 'Homepage Content')

<div class="max-w-5xl">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-xl font-bold text-primary">Homepage Content</h1>
        <a href="{{ route('home') }}" target="_blank" class="btn-ghost btn-sm text-xs">View on site ↗</a>
    </div>

    <form action="{{ route('admin.homepage.update') }}" method="POST" class="space-y-6">
        @csrf @method('PUT')

        @foreach($sections as $section)
            <div class="card overflow-hidden" x-data="{ expanded: {{ $loop->first ? 'true' : 'false' }} }">
                <button type="button" @click="expanded = !expanded" class="w-full px-6 py-4 flex items-center justify-between bg-slate-50 hover:bg-slate-100 transition-colors border-b border-slate-100">
                    <div class="flex items-center gap-4">
                        <svg class="w-5 h-5 text-text-muted transition-transform" :class="expanded ? 'rotate-90' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        <h2 class="text-base font-bold text-primary">{{ $section->section_name }}</h2>
                        @if($section->is_active)
                            <span class="badge-success">Active</span>
                        @else
                            <span class="badge-muted">Hidden</span>
                        @endif
                    </div>
                </button>
                
                <div x-show="expanded" x-collapse class="p-6 space-y-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                        <input type="checkbox" id="active_{{ $section->section_key }}" name="sections[{{ $section->section_key }}][is_active]" value="1" {{ $section->is_active ? 'checked' : '' }} class="w-4 h-4 accent-secondary rounded">
                        <label for="active_{{ $section->section_key }}" class="text-sm font-semibold text-text cursor-pointer">Show this section on the homepage</label>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="form-label">Title / Headline</label>
                            <input type="text" name="sections[{{ $section->section_key }}][title]" value="{{ $section->title }}" class="form-control">
                        </div>
                        
                        <div class="md:col-span-2">
                            <label class="form-label">Subtitle</label>
                            <input type="text" name="sections[{{ $section->section_key }}][subtitle]" value="{{ $section->subtitle }}" class="form-control">
                        </div>
                        
                        @if($section->section_key === 'hero' || $section->section_key === 'cta')
                            <div class="md:col-span-2 border border-slate-200 rounded-lg p-4 bg-slate-50">
                                <h4 class="text-xs font-bold text-primary uppercase tracking-wider mb-4">Button Configuration (JSON meta)</h4>
                                <textarea name="sections[{{ $section->section_key }}][meta]" rows="4" class="form-control font-mono text-xs">{{ json_encode($section->meta, JSON_PRETTY_PRINT) }}</textarea>
                                <p class="text-[10px] text-text-muted mt-2">Edit raw JSON config for buttons and links.</p>
                            </div>
                        @endif
                        
                        <div class="hidden">
                            <input type="number" name="sections[{{ $section->section_key }}][sort_order]" value="{{ $section->sort_order }}">
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="sticky bottom-6 mt-8 flex items-center justify-end">
            <button type="submit" class="btn-primary shadow-card hover:shadow-card-hover">Save All Changes</button>
        </div>
    </form>
</div>
</x-layouts.admin>
