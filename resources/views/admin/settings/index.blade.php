<x-layouts.admin>
@section('title', 'Company Settings')
@section('breadcrumb', 'Settings')

<div class="max-w-5xl">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-xl font-bold text-primary">Company Settings</h1>
    </div>

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8" x-data="{ activeTab: 'general' }">
        @csrf @method('PUT')

        {{-- Tabs --}}
        <div class="border-b border-slate-200">
            <nav class="flex space-x-8" aria-label="Tabs">
                @foreach($settings as $group => $groupSettings)
                    <button
                        type="button"
                        @click="activeTab = '{{ Str::slug($group) }}'"
                        :class="activeTab === '{{ Str::slug($group) }}' ? 'border-primary text-primary' : 'border-transparent text-text-muted hover:text-text hover:border-slate-300'"
                        class="whitespace-nowrap pb-4 px-1 border-b-2 font-semibold text-sm transition-colors capitalize"
                    >
                        {{ $group }}
                    </button>
                @endforeach
            </nav>
        </div>

        {{-- Tab Panels --}}
        <div class="card p-6">
            @foreach($settings as $group => $groupSettings)
                <div x-show="activeTab === '{{ Str::slug($group) }}'" class="space-y-6">
                    <h2 class="text-lg font-bold text-primary mb-6 capitalize">{{ $group }} Settings</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                        @foreach($groupSettings as $setting)
                            <div class="{{ in_array($setting->type, ['textarea', 'image']) ? 'md:col-span-2' : '' }}">
                                <label for="setting_{{ $setting->key }}" class="form-label">{{ $setting->label }}</label>
                                
                                @if($setting->type === 'textarea')
                                    <textarea id="setting_{{ $setting->key }}" name="settings[{{ $setting->key }}]" rows="3" class="form-control">{{ old('settings.'.$setting->key, $setting->value) }}</textarea>
                                
                                @elseif($setting->type === 'image')
                                    @if($setting->value)
                                        <div class="mb-3">
                                            <img src="{{ asset('storage/' . $setting->value) }}" class="h-12 w-auto object-contain bg-slate-50 p-2 rounded border border-slate-100" alt="">
                                        </div>
                                    @endif
                                    <input type="file" id="setting_{{ $setting->key }}" name="{{ $setting->key }}" accept="image/*" class="form-control p-1.5 text-sm">
                                
                                @else
                                    <input type="{{ $setting->type }}" id="setting_{{ $setting->key }}" name="settings[{{ $setting->key }}]" value="{{ old('settings.'.$setting->key, $setting->value) }}" class="form-control">
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="btn-primary">Save All Settings</button>
        </div>
    </form>
</div>
</x-layouts.admin>
