{{-- Shared form fields for create & edit --}}

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    {{-- Main column --}}
    <div class="lg:col-span-2 space-y-6">

        <div>
            <label for="title" class="form-label">Title <span class="text-red-500">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $project?->title) }}" required class="form-control @error('title') border-red-400 @enderror">
            @error('title') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="slug" class="form-label">Slug <span class="text-xs text-text-muted font-normal">(auto-generated if left blank)</span></label>
            <input type="text" id="slug" name="slug" value="{{ old('slug', $project?->slug) }}" class="form-control @error('slug') border-red-400 @enderror" placeholder="e.g. solar-plant-riyadh">
            @error('slug') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description" class="form-label">Project Description</label>
            <textarea id="description" name="description" rows="5" class="form-control">{{ old('description', $project?->description) }}</textarea>
        </div>

        <div>
            <label for="challenge" class="form-label">Challenge</label>
            <textarea id="challenge" name="challenge" rows="4" class="form-control">{{ old('challenge', $project?->challenge) }}</textarea>
        </div>

        <div>
            <label for="solution" class="form-label">Our Solution</label>
            <textarea id="solution" name="solution" rows="4" class="form-control">{{ old('solution', $project?->solution) }}</textarea>
        </div>

        <div>
            <label for="results" class="form-label">Results</label>
            <textarea id="results" name="results" rows="4" class="form-control">{{ old('results', $project?->results) }}</textarea>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-6">

        {{-- Status & Featured --}}
        <div class="card p-5 space-y-4">
            <h3 class="text-sm font-bold text-primary">Publication</h3>
            <div>
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-control">
                    @foreach(['ongoing' => 'Ongoing', 'active' => 'Active', 'completed' => 'Completed'] as $val => $label)
                        <option value="{{ $val }}" {{ old('status', $project?->status ?? 'ongoing') === $val ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-3">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $project?->is_featured) ? 'checked' : '' }} class="w-4 h-4 accent-secondary rounded">
                <label for="is_featured" class="text-sm font-semibold text-text cursor-pointer">Feature on Homepage</label>
            </div>
        </div>

        {{-- Project Meta --}}
        <div class="card p-5 space-y-4">
            <h3 class="text-sm font-bold text-primary">Project Details</h3>
            <div>
                <label for="category_id" class="form-label">Category</label>
                <select id="category_id" name="category_id" class="form-control">
                    <option value="">— None —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $project?->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="client" class="form-label">Client</label>
                <input type="text" id="client" name="client" value="{{ old('client', $project?->client) }}" class="form-control">
            </div>
            <div>
                <label for="location" class="form-label">Location</label>
                <input type="text" id="location" name="location" value="{{ old('location', $project?->location) }}" class="form-control">
            </div>
            <div>
                <label for="completion_date" class="form-label">Completion Date</label>
                <input type="date" id="completion_date" name="completion_date" value="{{ old('completion_date', $project?->completion_date?->format('Y-m-d')) }}" class="form-control">
            </div>
        </div>

        {{-- Technical --}}
        <div class="card p-5 space-y-4">
            <h3 class="text-sm font-bold text-primary">Technical Info</h3>
            <div>
                <label for="voltage_level" class="form-label">Voltage Level</label>
                <input type="text" id="voltage_level" name="voltage_level" value="{{ old('voltage_level', $project?->voltage_level) }}" class="form-control" placeholder="e.g. 132kV">
            </div>
            <div>
                <label for="power_capacity" class="form-label">Power Capacity</label>
                <input type="text" id="power_capacity" name="power_capacity" value="{{ old('power_capacity', $project?->power_capacity) }}" class="form-control" placeholder="e.g. 50 MVA">
            </div>
            <div>
                <label for="project_duration" class="form-label">Duration</label>
                <input type="text" id="project_duration" name="project_duration" value="{{ old('project_duration', $project?->project_duration) }}" class="form-control" placeholder="e.g. 18 months">
            </div>
        </div>

        {{-- Featured Image --}}
        <div class="card p-5 space-y-3">
            <h3 class="text-sm font-bold text-primary">Featured Image</h3>
            @if($project && $project->getFirstMediaUrl('featured_image'))
                <img src="{{ $project->getFirstMediaUrl('featured_image') }}" class="w-full h-32 object-cover rounded-lg mb-2" alt="">
            @endif
            <input type="file" id="featured_image" name="featured_image" accept="image/*" class="text-sm text-text-muted w-full">
            <p class="text-xs text-text-muted">Max 10MB. JPG, PNG, WebP.</p>
        </div>
    </div>
</div>
