<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('view media');

        $query = Media::latest();

        if ($request->filled('search')) {
            $query->where('file_name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('type')) {
            $query->where('mime_type', 'like', $request->type . '/%');
        }

        $media = $query->paginate(24)->withQueryString();

        return view('admin.media.index', compact('media'));
    }

    public function store(Request $request)
    {
        $this->authorize('upload media');
        $request->validate(['files.*' => 'required|file|max:20480']);

        // Media is uploaded via individual model collections.
        // This endpoint is for standalone media management.
        return response()->json(['message' => 'Use model-specific upload endpoints.'], 422);
    }

    public function destroy(Media $media)
    {
        $this->authorize('delete media');
        $media->delete();
        return back()->with('success', 'Media deleted.');
    }
}
