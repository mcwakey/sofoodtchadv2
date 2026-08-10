<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePartnerRequest;
use App\Http\Requests\Admin\UpdatePartnerRequest;
use App\Models\Partner;
use Illuminate\Http\Request;
use App\Services\MediaUploadService;

class PartnerController extends Controller
{
    public function index(Request $request)
    {
        $query = Partner::ordered();

        if ($request->filled('type')) {
            $query->ofType($request->type);
        }

        $partners = $query->get();

        return view('admin.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(StorePartnerRequest $request, MediaUploadService $uploads)
    {
        $validated = $request->validated();

        // Handle logo upload
        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $uploads->store($request->file('logo'), 'partner-logos')->path;
        }

        if ($validated['status'] === 'published') {
            abort_unless($request->user()->hasPermission('content.publish'), 403);
        }

        $partner = Partner::create([
            'logo' => $logoPath,
            'website' => $validated['website'] ?? null,
            'type' => $validated['type'],
            'sort_order' => $validated['sort_order'] ?? Partner::max('sort_order') + 1,
            'is_featured' => $validated['is_featured'] ?? false,
            'is_active' => $validated['is_active'] ?? true,
            'status' => $validated['status'],
            'logo_source_note' => $validated['logo_source_note'] ?? null,
        ]);

        // Set translations
        foreach (['fr', 'en', 'ar'] as $locale) {
            if (!empty($validated['name'][$locale])) {
                $partner->setTranslation('name', $locale, $validated['name'][$locale]);
            }
            if (!empty($validated['description'][$locale])) {
                $partner->setTranslation('description', $locale, $validated['description'][$locale]);
            }
        }
        $partner->save();

        return redirect()->route('admin.partners.index')
            ->with('success', 'Partner created successfully.');
    }

    public function edit(Partner $partner)
    {
        return view('admin.partners.edit', compact('partner'));
    }

    public function update(UpdatePartnerRequest $request, Partner $partner, MediaUploadService $uploads)
    {
        $validated = $request->validated();

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $partner->logo = $uploads->store($request->file('logo'), 'partner-logos')->path;
        }

        if ($validated['status'] === 'published') {
            abort_unless($request->user()->hasPermission('content.publish'), 403);
        }

        $partner->update([
            'website' => $validated['website'] ?? null,
            'type' => $validated['type'],
            'sort_order' => $validated['sort_order'] ?? $partner->sort_order,
            'is_featured' => $validated['is_featured'] ?? false,
            'is_active' => $validated['is_active'] ?? true,
            'status' => $validated['status'],
            'logo_source_note' => $validated['logo_source_note'] ?? null,
        ]);

        // Set translations
        foreach (['fr', 'en', 'ar'] as $locale) {
            $partner->setTranslation('name', $locale, $validated['name'][$locale] ?? null);
            $partner->setTranslation('description', $locale, $validated['description'][$locale] ?? null);
        }
        $partner->save();

        return redirect()->route('admin.partners.index')
            ->with('success', 'Partner updated successfully.');
    }

    public function destroy(Partner $partner)
    {
        $partner->delete();

        return redirect()->route('admin.partners.index')
            ->with('success', 'Partner deleted successfully.');
    }
}
