<x-layouts.admin>
@section('title', 'New Project')
@section('breadcrumb')
    <a href="{{ route('admin.projects.index') }}" class="hover:text-primary">Projects</a>
    <svg class="w-4 h-4 mx-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    New Project
@endsection

<div class="max-w-4xl">
    <h1 class="text-xl font-bold text-primary mb-8">New Project</h1>

    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8" id="project-form">
        @csrf

        @include('admin.projects._form', ['project' => null, 'categories' => $categories])

        <div class="flex items-center gap-4 pt-4 border-t border-slate-100">
            <button type="submit" class="btn-primary">Create Project</button>
            <a href="{{ route('admin.projects.index') }}" class="btn-ghost">Cancel</a>
        </div>
    </form>
</div>
</x-layouts.admin>
