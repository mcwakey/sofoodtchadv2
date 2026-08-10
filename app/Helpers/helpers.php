<?php

use App\Models\Setting;
use App\Models\ContentBlock;
use App\Services\VersionService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerInterface;

if (! function_exists('app_version')) {
    /**
     * Get the application version information.
     *
     * @param  string|null  $key  Key to retrieve: 'version', 'tag', 'branch', 'is_stable', 'formatted', or null for full array
     */
    function app_version(?string $key = null): mixed
    {
        $service = app(VersionService::class);

        if ($key === 'formatted') {
            return $service->getFormattedVersion();
        }

        if ($key === null) {
            return $service->getVersionInfo();
        }

        $info = $service->getVersionInfo();

        return $info[$key] ?? null;
    }
}

if (! function_exists('media_url')) {
    function media_url(?string $path, ?string $fallback = null): ?string
    {
        $path = $path ?: $fallback;
        if (! $path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', 'data:'])) {
            return $path;
        }

        $path = ltrim($path, '/');
        if (Str::startsWith($path, ['storage/', 'assets/', 'build/'])) {
            return asset($path);
        }

        return asset('storage/'.$path);
    }
}

if (! function_exists('optimized_photo')) {
    function optimized_photo(string $filename, int $width = 1200): string
    {
        $stem = pathinfo($filename, PATHINFO_FILENAME);
        $candidate = "assets/photography/optimized/{$stem}-{$width}.webp";

        return file_exists(public_path($candidate))
            ? asset($candidate)
            : asset('assets/photography/'.$filename);
    }
}

if (! function_exists('hero_slide_image')) {
    function hero_slide_image(?string $path, int $width = 1800): ?string
    {
        if (! $path) {
            return null;
        }
        if (Str::startsWith(ltrim($path, '/'), 'assets/photography/')) {
            return optimized_photo(basename($path), $width);
        }
        return media_url($path);
    }
}

if (! function_exists('localized_url')) {
    function localized_url(string $locale, bool $absolute = true): string
    {
        $query = request()->query();
        $query['lang'] = $locale;
        $path = '/'.ltrim(request()->path(), '/');
        $localizedPath = ($path === '/' ? '/' : $path).'?'.http_build_query($query);

        if (! $absolute) {
            return $localizedPath;
        }

        $base = rtrim(config('app.canonical_url', config('app.url')), '/');

        return $base.($path === '/' ? '' : $path).'?'.http_build_query($query);
    }
}

if (! function_exists('canonical_url')) {
    function canonical_url(): string
    {
        $base = rtrim(config('app.canonical_url', config('app.url')), '/');
        $path = request()->path() === '/' ? '' : '/'.ltrim(request()->path(), '/');
        $locale = app()->getLocale();

        return $base.$path.($locale === config('app.locale', 'fr') ? '' : '?lang='.$locale);
    }
}

if (! function_exists('clean_public_title')) {
    function clean_public_title(?string $title): string
    {
        return trim((string) preg_replace('/[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}]/u', '', (string) $title));
    }
}

if (! function_exists('safe_rich_text')) {
    function safe_rich_text(?string $content): string
    {
        if (! $content) {
            return '';
        }

        $html = $content === strip_tags($content)
            ? Str::markdown($content, ['html_input' => 'strip', 'allow_unsafe_links' => false])
            : $content;

        return app(HtmlSanitizerInterface::class)->sanitize($html);
    }
}

if (! function_exists('form_started_token')) {
    function form_started_token(): string
    {
        return Crypt::encryptString((string) now()->timestamp);
    }
}

if (! function_exists('organization_schema')) {
    function organization_schema(): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'SoFood Tchad',
            'url' => rtrim(config('app.canonical_url'), '/'),
            'logo' => rtrim(config('app.canonical_url'), '/').'/assets/brand/sofood-logo.png',
            'email' => setting('contact_email', 'contact@sofoodtchad.td'),
            'telephone' => setting('contact_phone', '+235 66 29 32 20'),
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => "N'Djamena", 'addressCountry' => 'TD'],
        ]);
    }
}

if (! function_exists('setting')) {
    /**
     * Get or set a setting value.
     */
    function setting(string|array|null $key = null, mixed $default = null): mixed
    {
        // Return all settings as array
        if (is_null($key)) {
            return Setting::allAsArray();
        }

        // Set multiple settings
        if (is_array($key)) {
            foreach ($key as $k => $v) {
                Setting::set($k, $v);
            }

            return true;
        }

        // Get a single setting
        return Setting::get($key, $default);
    }
}

if (! function_exists('content_block')) {
    function content_block(string $key): ?ContentBlock
    {
        if (config('control-room.preview')) {
            return ContentBlock::where('key', $key)->first();
        }

        return Cache::remember('content-block:'.$key, now()->addMinutes(30), fn () => ContentBlock::published()->where('key', $key)->first());
    }
}

if (! function_exists('managed_content')) {
    function managed_content(string $key, string $field, mixed $fallback = null): mixed
    {
        return content_block($key)?->value($field, $fallback) ?? $fallback;
    }
}

if (! function_exists('managed_section_visible')) {
    function managed_section_visible(string $key): bool
    {
        $block = content_block($key);
        return $block ? $block->is_visible : true;
    }
}

if (! function_exists('settings')) {
    /**
     * Alias for setting() helper.
     */
    function settings(string|array|null $key = null, mixed $default = null): mixed
    {
        return setting($key, $default);
    }
}

if (! function_exists('trans_setting')) {
    /**
     * Get a translatable setting value for the current locale.
     * If the value is an array with locale keys (fr, en, ar), it resolves to the current locale.
     * If the value is a JSON string with locale keys, it decodes and resolves it.
     * Otherwise, it returns the value as-is.
     *
     * @param  string  $key  The setting key
     * @param  mixed  $default  Default value if setting doesn't exist
     */
    function trans_setting(string $key, mixed $default = null): mixed
    {
        $value = setting($key, $default);

        // If value is a JSON string, try to decode it
        if (is_string($value) && ! empty($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $value = $decoded;
            }
        }

        return resolve_locale($value);
    }
}

if (! function_exists('resolve_locale')) {
    /**
     * Resolve a locale-specific value from a translatable array or return the value as-is.
     * Supports arrays with locale keys (fr, en, ar) and returns the current locale's value.
     * Also handles JSON strings containing translatable data.
     *
     * @param  mixed  $value  The value to resolve
     */
    function resolve_locale(mixed $value): mixed
    {
        // If value is a JSON string, try to decode it first
        if (is_string($value) && ! empty($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $value = $decoded;
            }
        }

        if (! is_array($value)) {
            return $value;
        }

        $locale = app()->getLocale();
        $fallbackLocale = config('app.fallback_locale', 'fr');

        // Check if it's a translatable array (has locale keys)
        $localeKeys = ['fr', 'en', 'ar'];
        $hasLocaleKeys = ! empty(array_intersect(array_keys($value), $localeKeys));

        if ($hasLocaleKeys) {
            // Return current locale, fallback locale, or first available
            return $value[$locale] ?? $value[$fallbackLocale] ?? reset($value);
        }

        // It's a regular array (like features list), try to resolve each item
        return array_map(function ($item) {
            return resolve_locale($item);
        }, $value);
    }
}
