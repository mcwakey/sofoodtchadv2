<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;
use App\Services\MediaUploadService;

class HeroController extends Controller
{
    /**
     * Display the hero slides management page.
     */
    public function index()
    {
        $heroSetting = $this->bootstrap();
        $slides = [];

        if ($heroSetting && $heroSetting->value) {
            $slides = json_decode($heroSetting->value, true) ?? [];
        }

        return view('admin.hero.index', compact('slides'));
    }

    /**
     * Update hero slides.
     */
    public function update(Request $request, MediaUploadService $uploads)
    {
        $request->validate([
            'slides' => 'required|array|min:1|max:8',
            'slides.*.title_fr' => 'required|string|max:90',
            'slides.*.title_en' => 'nullable|string|max:90',
            'slides.*.title_ar' => 'nullable|string|max:90',
            'slides.*.subtitle_fr' => 'nullable|string|max:240',
            'slides.*.subtitle_en' => 'nullable|string|max:240',
            'slides.*.subtitle_ar' => 'nullable|string|max:240',
            'slides.*.cta_text_fr' => 'nullable|string|max:32',
            'slides.*.cta_text_en' => 'nullable|string|max:32',
            'slides.*.cta_text_ar' => 'nullable|string|max:32',
            'slides.*.cta_url' => ['nullable', 'string', 'max:2048', 'regex:/^(?:\/[A-Za-z0-9_\-\/?=&.%#]*|https:\/\/[^\s]+)$/'],
            'slides.*.focal_x' => 'nullable|numeric|min:0|max:100',
            'slides.*.focal_y' => 'nullable|numeric|min:0|max:100',
            'slide_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192',
        ]);
        $slides = [];
        $slideData = $request->input('slides', []);
        $slideImages = $request->file('slide_images', []);

        foreach ($slideData as $index => $slide) {
            // Handle image upload
            $imagePath = $slide['image'] ?? '';

            if (isset($slideImages[$index]) && $slideImages[$index]) {
                $imagePath = $uploads->store($slideImages[$index], 'hero')->path;
            }

            $slides[] = [
                'title' => [
                    'fr' => $slide['title_fr'] ?? '',
                    'en' => $slide['title_en'] ?? '',
                    'ar' => $slide['title_ar'] ?? '',
                ],
                'subtitle' => [
                    'fr' => $slide['subtitle_fr'] ?? '',
                    'en' => $slide['subtitle_en'] ?? '',
                    'ar' => $slide['subtitle_ar'] ?? '',
                ],
                'image' => $imagePath,
                'cta_text' => [
                    'fr' => $slide['cta_text_fr'] ?? '',
                    'en' => $slide['cta_text_en'] ?? '',
                    'ar' => $slide['cta_text_ar'] ?? '',
                ],
                'cta_url' => $slide['cta_url'] ?? '',
                'is_active' => isset($slide['is_active']) && $slide['is_active'] === '1',
                'focal_x' => (float) ($slide['focal_x'] ?? 50),
                'focal_y' => (float) ($slide['focal_y'] ?? 50),
                'sort_order' => $index,
            ];
        }

        // Update or create the setting
        Setting::updateOrCreate(
            ['key' => 'hero_slides'],
            [
                'value' => json_encode($slides),
                'type' => 'json',
                'group' => 'homepage',
                'label' => 'Hero Slides',
                'description' => 'Homepage hero slider slides',
            ]
        );

        Setting::clearCache();

        return redirect()
            ->route('admin.hero.index')
            ->with('success', 'Hero slides updated successfully.');
    }

    /**
     * Delete a specific slide.
     */
    public function deleteSlide(Request $request)
    {
        $index = $request->input('index');
        $heroSetting = Setting::where('key', 'hero_slides')->first();

        if (!$heroSetting) {
            return response()->json(['success' => false], 404);
        }

        $slides = json_decode($heroSetting->value, true) ?? [];

        if (isset($slides[$index])) {
            array_splice($slides, $index, 1);

            $heroSetting->value = json_encode($slides);
            $heroSetting->save();
            Setting::clearCache();

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }

    private function bootstrap(): Setting
    {
        $setting = Setting::where('key', 'hero_slides')->first();
        if ($setting) {
            return $setting;
        }

        $slides = [];
        foreach (['hero-08.jpg', 'hero-06.jpg', 'hero-10.jpg'] as $index => $image) {
            $slides[] = [
                'title' => collect(['fr', 'en', 'ar'])->mapWithKeys(fn ($locale) => [$locale => Lang::get('site.home.title', [], $locale)])->all(),
                'subtitle' => collect(['fr', 'en', 'ar'])->mapWithKeys(fn ($locale) => [$locale => Lang::get('site.home.intro', [], $locale)])->all(),
                'image' => '/assets/photography/'.$image,
                'cta_text' => collect(['fr', 'en', 'ar'])->mapWithKeys(fn ($locale) => [$locale => Lang::get('site.common.discover', [], $locale).' '.mb_strtolower(Lang::get('site.nav.products', [], $locale))])->all(),
                'cta_url' => '/products',
                'is_active' => true,
                'focal_x' => 50,
                'focal_y' => 50,
                'sort_order' => $index,
            ];
        }

        return Setting::create([
            'key' => 'hero_slides',
            'value' => json_encode($slides, JSON_UNESCAPED_UNICODE),
            'type' => 'json',
            'group' => 'homepage',
            'label' => 'Hero Slides',
            'description' => 'Approved bright, overlay-free homepage slideshow.',
        ]);
    }
}
