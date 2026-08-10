<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function edit()
    {
        $location = Location::withTrashed()->primary()->first() ?: Location::create([
            'name' => ['fr' => 'Localisation approximative — N’Djamena', 'en' => 'Approximate location — N’Djamena', 'ar' => 'الموقع التقريبي — نجامينا'],
            'address' => ['fr' => 'N’Djamena, Tchad', 'en' => 'N’Djamena, Chad', 'ar' => 'نجامينا، تشاد'],
            'latitude' => 12.1348, 'longitude' => 15.0557, 'zoom' => 13,
            'is_exact' => false, 'is_active' => true, 'is_primary' => true,
        ]);
        return view('admin.locations.edit', compact('location'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|array',
            'name.fr' => 'required|string|max:160',
            'name.en' => 'nullable|string|max:160',
            'name.ar' => 'nullable|string|max:160',
            'address' => 'nullable|array',
            'address.*' => 'nullable|string|max:500',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'zoom' => 'required|integer|between:3,19',
            'is_exact' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        $location = Location::primary()->firstOrFail();
        $location->fill([
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'zoom' => $validated['zoom'],
            'is_exact' => $request->boolean('is_exact'),
            'is_active' => $request->boolean('is_active'),
        ]);
        foreach (array_keys(config('control-room.locales')) as $locale) {
            $location->setTranslation('name', $locale, data_get($validated, "name.{$locale}", ''));
            $location->setTranslation('address', $locale, data_get($validated, "address.{$locale}", ''));
        }
        $location->save();

        return back()->with('success', 'Location updated. The public map now reflects these values.');
    }
}
