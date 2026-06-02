<x-layouts.admin>
@section('title', 'SEO Settings')
@section('breadcrumb', 'SEO Settings')

<div class="max-w-5xl">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-xl font-bold text-primary">SEO Settings</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8" x-data="{ activeTab: 'home' }">
        
        {{-- Sidebar Tabs --}}
        <div class="lg:col-span-1">
            <nav class="space-y-1">
                @foreach($seoSettings as $page => $seo)
                    <button
                        type="button"
                        @click="activeTab = '{{ $page }}'"
                        :class="activeTab === '{{ $page }}' ? 'bg-primary text-white' : 'text-text-muted hover:bg-slate-100 hover:text-text'"
                        class="w-full text-left px-4 py-2.5 rounded-lg font-semibold text-sm transition-colors capitalize flex items-center justify-between group"
                    >
                        {{ $page }} Page
                        <svg class="w-4 h-4 opacity-0 group-hover:opacity-100 transition-opacity" :class="activeTab === '{{ $page }}' ? 'opacity-100 text-white/50' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                @endforeach
            </nav>
        </div>

        {{-- Content Panels --}}
        <div class="lg:col-span-3">
            @foreach($seoSettings as $page => $seo)
                <div x-show="activeTab === '{{ $page }}'" style="display: none;" class="card p-6">
                    <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-primary capitalize">{{ $page }} Page SEO</h2>
                    </div>

                    <form action="{{ route('admin.seo.update', $page) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf @method('PUT')
                        
                        <div>
                            <label class="form-label">Meta Title</label>
                            <input type="text" name="meta_title" value="{{ old('meta_title', $seo->meta_title) }}" class="form-control" maxlength="60">
                            <p class="text-[10px] text-text-muted mt-1 text-right">Max 60 characters</p>
                        </div>
                        
                        <div>
                            <label class="form-label">Meta Description</label>
                            <textarea name="meta_description" rows="3" class="form-control" maxlength="160">{{ old('meta_description', $seo->meta_description) }}</textarea>
                            <p class="text-[10px] text-text-muted mt-1 text-right">Max 160 characters</p>
                        </div>
                        
                        <div>
                            <label class="form-label">Keywords</label>
                            <input type="text" name="keywords" value="{{ old('keywords', $seo->keywords) }}" class="form-control" placeholder="electrical, engineering, power solutions (comma separated)">
                        </div>

                        <div>
                            <label class="form-label">OG Image (Social Share)</label>
                            @if($seo->og_image)
                                <div class="mb-3">
                                    <img src="{{ $seo->og_image }}" class="h-24 w-auto object-cover rounded-lg border border-slate-200" alt="">
                                </div>
                            @endif
                            <input type="file" name="og_image" accept="image/*" class="form-control p-1.5 text-sm">
                            <p class="text-[10px] text-text-muted mt-1">Recommended: 1200x630px JPG/PNG.</p>
                        </div>

                        <div class="pt-4 flex justify-end">
                            <button type="submit" class="btn-primary">Save SEO Settings</button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
</x-layouts.admin>
