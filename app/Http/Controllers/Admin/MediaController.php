<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use App\Services\MediaUploadService;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::with('user')->latest();

        if ($request->filled('type')) {
            match ($request->type) {
                'images' => $query->images(),
                'videos' => $query->videos(),
                'documents' => $query->documents(),
                default => null,
            };
        }

        if ($request->filled('collection')) {
            $query->inCollection($request->collection);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('file_name', 'like', "%{$request->search}%")
                    ->orWhere('alt_text', 'like', "%{$request->search}%");
            });
        }

        $media = $query->paginate(24);
        $collections = Media::distinct()->pluck('collection');

        return view('admin.media.index', compact('media', 'collections'));
    }

    public function create()
    {
        return view('admin.media.create');
    }

    public function store(Request $request, MediaUploadService $uploads)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'required|file|max:10240|mimes:jpg,jpeg,png,webp,gif,svg,pdf',
            'collection' => 'nullable|string|max:50',
        ]);

        $collection = $request->input('collection', 'default');
        $uploaded = [];

        foreach ($request->file('files') as $file) {
            $uploaded[] = $uploads->store($file, $collection);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => count($uploaded) . ' file(s) uploaded successfully.',
                'media' => $uploaded,
            ]);
        }

        return redirect()->route('admin.media.index')
            ->with('success', count($uploaded) . ' file(s) uploaded successfully.');
    }

    public function show(Media $media)
    {
        return redirect()->route('admin.media.edit', $media);
    }

    public function edit(Media $media)
    {
        return view('admin.media.edit', compact('media'));
    }

    public function update(Request $request, Media $media)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'collection' => 'nullable|string|max:50',
            'alt_translations' => 'nullable|array',
            'alt_translations.*' => 'nullable|string|max:255',
            'focal_x' => 'nullable|numeric|min:0|max:100',
            'focal_y' => 'nullable|numeric|min:0|max:100',
        ]);

        $media->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Media updated successfully.',
                'media' => $media->fresh(),
            ]);
        }

        return redirect()->route('admin.media.index')
            ->with('success', 'Media updated successfully.');
    }

    public function destroy(Media $media)
    {
        if ($media->isReferenced()) {
            return back()->with('error', 'This media item is still in use and cannot be archived.');
        }
        $media->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Media deleted successfully.',
            ]);
        }

        return redirect()->route('admin.media.index')
            ->with('success', 'Media deleted successfully.');
    }

    public function picker(Request $request)
    {
        $query = Media::images()->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('file_name', 'like', "%{$request->search}%");
            });
        }

        $media = $query->paginate(20);

        return view('admin.media.picker', compact('media'));
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:media,id',
        ]);

        $count = 0;
        foreach ($request->ids as $id) {
            $media = Media::find($id);
            if ($media && ! $media->isReferenced()) {
                $media->delete();
                $count++;
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "{$count} file(s) deleted successfully.",
            ]);
        }

        return back()->with('success', "{$count} file(s) deleted successfully.");
    }

}
