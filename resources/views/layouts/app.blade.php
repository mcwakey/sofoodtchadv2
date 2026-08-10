<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#294E2D">
    <title>@yield('title', __('site.brand.name'))</title>
    <meta name="description" content="@yield('meta_description', setting('seo_default_description', __('site.brand.description')))">
    @if(config('control-room.preview'))<meta name="robots" content="noindex,nofollow">@endif
    <script type="text/javascript">
        (() => {
            try {
                const savedTheme = localStorage.getItem('sf-theme');
                const preferredTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                const theme = savedTheme === 'dark' || savedTheme === 'light' ? savedTheme : preferredTheme;
                document.documentElement.dataset.theme = theme;
                document.documentElement.style.colorScheme = theme;
            } catch (_) {}
        })();
    </script>
    <link rel="canonical" href="@yield('canonical', canonical_url())">
    @foreach(['fr', 'en', 'ar'] as $alternateLocale)
        <link rel="alternate" hreflang="{{ $alternateLocale }}" href="{{ localized_url($alternateLocale) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ localized_url('fr') }}">
    <meta property="og:site_name" content="{{ __('site.brand.name') }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="@yield('canonical', canonical_url())">
    <meta property="og:title" content="@yield('og_title', trim($__env->yieldContent('title', __('site.brand.name'))))">
    <meta property="og:description" content="@yield('og_description', trim($__env->yieldContent('meta_description', setting('seo_default_description', __('site.brand.description')))))">
    <meta property="og:image" content="@yield('og_image', setting('seo_social_image') ?: asset('assets/photography/hero-08.jpg'))">
    <meta property="og:locale" content="{{ app()->getLocale() }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" type="image/png" href="{{ asset('assets/brand/sofood-logo.png') }}">
    @if(setting('analytics_enabled') && setting('analytics_measurement_id'))<meta name="ga-measurement-id" content="{{ setting('analytics_measurement_id') }}">@endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="sf-site">
    <a class="sf-skip-link" href="#main-content">{{ __('site.common.skip') }}</a>
    <x-header />
    <main id="main-content" class="sf-main">
        @if(session('success') || session('warning') || session('error'))
            <div class="sf-status-banner" role="status" aria-live="polite">
                <div class="sf-alert sf-alert--{{ session('success') ? 'success' : (session('warning') ? 'warning' : 'error') }}">
                    <i data-lucide="{{ session('success') ? 'check' : 'circle-alert' }}" class="sf-alert__icon"></i>
                    <div class="sf-alert__body">{{ session('success') ?? session('warning') ?? session('error') }}</div>
                </div>
            </div>
        @endif
        @yield('content')
    </main>
    <x-footer />

    @if(setting('analytics_enabled') && setting('analytics_measurement_id') && !request()->cookie('sf_analytics_consent'))
        <aside class="sf-cookie-consent sf-stack sf-stack--sm" x-data="cookieConsent" aria-label="Cookies">
            <p>{{ __('site.cookie.text') }} <a href="{{ route('legal.privacy') }}">{{ __('site.cookie.learn') }}</a></p>
            <div class="sf-cluster">
                <button class="sf-btn sf-btn--primary sf-btn--sm" type="button" @click="accept">{{ __('site.cookie.accept') }}</button>
                <button class="sf-btn sf-btn--outline sf-btn--sm" type="button" @click="reject">{{ __('site.cookie.reject') }}</button>
            </div>
        </aside>
    @endif

    <script type="application/ld+json">{!! json_encode(organization_schema(), JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('scripts')
</body>
</html>
