<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $this->authorize('view services');
        $services = Service::withTrashed()->orderBy('display_order')->paginate(20);
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        $this->authorize('create services');
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create services');
        $data = $this->validateService($request);
        $service = Service::create($data);

        if ($request->hasFile('icon_image')) {
            $service->addMediaFromRequest('icon_image')->toMediaCollection('icon_image');
        }

        activity()->causedBy(auth()->user())->performedOn($service)->log('created');
        return redirect()->route('admin.services.edit', $service)->with('success', 'Service created.');
    }

    public function edit(Service $service)
    {
        $this->authorize('edit services');
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $this->authorize('edit services');
        $data = $this->validateService($request, $service);
        $service->update($data);

        if ($request->hasFile('icon_image')) {
            $service->clearMediaCollection('icon_image');
            $service->addMediaFromRequest('icon_image')->toMediaCollection('icon_image');
        }

        activity()->causedBy(auth()->user())->performedOn($service)->log('updated');
        return redirect()->route('admin.services.edit', $service)->with('success', 'Service updated.');
    }

    public function destroy(Service $service)
    {
        $this->authorize('delete services');
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Service deleted.');
    }

    public function reorder(Request $request)
    {
        $this->authorize('edit services');
        $request->validate(['order' => 'required|array', 'order.*' => 'integer']);
        foreach ($request->order as $position => $id) {
            Service::where('id', $id)->update(['display_order' => $position + 1]);
        }
        return response()->json(['success' => true]);
    }

    private function validateService(Request $request, ?Service $service = null): array
    {
        return $request->validate([
            'title'             => 'required|string|max:200',
            'slug'              => 'nullable|string|max:200|unique:services,slug' . ($service ? ",{$service->id}" : ''),
            'icon'              => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:500',
            'full_description'  => 'nullable|string',
            'display_order'     => 'nullable|integer|min:0',
            'is_active'         => 'boolean',
            'icon_image'        => 'nullable|image|max:2048',
        ]);
    }
}
