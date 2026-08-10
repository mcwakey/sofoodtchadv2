<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    private array $definitions = [
        'seo_title_template' => ['Title template', 'SoFood Tchad — {title}', 'text'],
        'seo_default_description' => ['Default description', '', 'textarea'],
        'seo_social_image' => ['Default social image', '', 'text'],
        'analytics_enabled' => ['Analytics enabled', '0', 'boolean'],
        'analytics_measurement_id' => ['Analytics measurement ID', '', 'text'],
    ];

    public function edit()
    {
        foreach ($this->definitions as $key => [$label, $value, $type]) {
            Setting::firstOrCreate(['key' => $key], compact('value', 'type') + ['group' => 'seo', 'label' => $label]);
        }
        return view('admin.seo.edit', ['settings' => Setting::whereIn('key', array_keys($this->definitions))->get()->keyBy('key')]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'seo_title_template' => 'required|string|max:120',
            'seo_default_description' => 'nullable|string|max:320',
            'seo_social_image' => 'nullable|string|max:2048',
            'analytics_measurement_id' => ['nullable', 'string', 'max:40', 'regex:/^(?:G-[A-Z0-9]+)?$/'],
        ]);
        $validated['analytics_enabled'] = $request->boolean('analytics_enabled') ? '1' : '0';
        foreach ($validated as $key => $value) {
            Setting::where('key', $key)->firstOrFail()->update(['value' => $value]);
        }
        Setting::clearCache();
        return back()->with('success', 'SEO defaults updated.');
    }
}
