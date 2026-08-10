@extends('layouts.app')

@section('title', __('site.home.title').' — '.__('site.brand.name'))
@section('meta_description', __('site.home.intro'))

@section('content')
@php
    $heroSlides = collect(trans_setting('hero_slides', []))->filter(fn ($slide) => $slide['is_active'] ?? true)->sortBy('sort_order')->values();
    if ($heroSlides->isEmpty()) {
        $heroSlides = collect([
            ['image' => 'assets/photography/hero-08.jpg', 'title' => [], 'subtitle' => [], 'cta_text' => [], 'cta_url' => '/products', 'focal_x' => 50, 'focal_y' => 50],
            ['image' => 'assets/photography/hero-06.jpg', 'title' => [], 'subtitle' => [], 'cta_text' => [], 'cta_url' => '/products', 'focal_x' => 50, 'focal_y' => 50],
            ['image' => 'assets/photography/hero-10.jpg', 'title' => [], 'subtitle' => [], 'cta_text' => [], 'cta_url' => '/products', 'focal_x' => 50, 'focal_y' => 50],
        ]);
    }
@endphp
<section class="sf-home-hero" x-data="homeCarousel({{ count($heroSlides) }})" @mouseenter="pause" @mouseleave="play" @focusin="pause" @focusout="play" aria-label="{{ __('ui.carousel.label') }}" aria-roledescription="carousel">
    <div class="sf-container sf-home-hero__inner">
        <div class="sf-home-hero__content sf-stack">
            <p class="sf-eyebrow">{{ managed_content('homepage.hero_copy', 'eyebrow', 'SoFood SoGood') }}</p>
            @foreach($heroSlides as $slide)<div class="sf-stack" x-show="active === {{ $loop->index }}" @if(!$loop->first) x-cloak @endif>
                <h1 class="sf-hero__title">{{ resolve_locale($slide['title'] ?? []) ?: managed_content('homepage.hero_copy', 'title', __('site.home.title')) }}</h1>
                <p class="sf-hero__intro">{{ resolve_locale($slide['subtitle'] ?? []) ?: managed_content('homepage.hero_copy', 'intro', __('site.home.intro')) }}</p>
                <div class="sf-cluster"><x-button href="{{ $slide['cta_url'] ?? route('products.index') }}" variant="accent" size="lg">{{ resolve_locale($slide['cta_text'] ?? []) ?: __('site.common.discover').' '.mb_strtolower(__('site.nav.products')) }}</x-button><x-button href="{{ route('about') }}#savoir-faire" variant="outline" size="lg">{{ __('site.nav.craft') }}</x-button></div>
            </div>@endforeach
        </div>
        <div class="sf-home-carousel">
            <div class="sf-home-carousel__viewport" aria-live="off">
                @foreach($heroSlides as $slide)
                    <figure class="sf-home-carousel__slide" x-show="active === {{ $loop->index }}" x-transition.opacity.duration.700ms :aria-hidden="(active !== {{ $loop->index }}).toString()" @if(!$loop->first) x-cloak @endif>
                        <picture>
                            <source media="(max-width: 767px)" srcset="{{ hero_slide_image($slide['image'] ?? null, 768) }}">
                            <img src="{{ hero_slide_image($slide['image'] ?? null, 1800) }}" alt="{{ __('ui.carousel.slides.'.($loop->index % 3)) }}" width="1800" height="1013" style="object-position: {{ $slide['focal_x'] ?? 50 }}% {{ $slide['focal_y'] ?? 50 }}%" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                        </picture>
                    </figure>
                @endforeach
            </div>
            <div class="sf-home-carousel__controls">
                <button class="sf-iconbtn sf-iconbtn--sm sf-iconbtn--bordered sf-iconbtn--round" type="button" @click="previous" aria-label="{{ __('ui.carousel.previous') }}"><i data-lucide="chevron-left" class="sf-icon-directional"></i></button>
                <div class="sf-home-carousel__dots">
                    @foreach($heroSlides as $slide)
                        <button class="sf-home-carousel__dot" type="button" @click="goTo({{ $loop->index }})" :aria-current="active === {{ $loop->index }} ? 'true' : 'false'" aria-label="{{ __('ui.carousel.go_to', ['number' => $loop->iteration]) }}"></button>
                    @endforeach
                </div>
                <span class="sf-visually-hidden" aria-live="polite" x-text="statusText('{{ __('ui.carousel.status', ['current' => '__CURRENT__', 'total' => count($heroSlides)]) }}')"></span>
                <button class="sf-iconbtn sf-iconbtn--sm sf-iconbtn--bordered sf-iconbtn--round" type="button" @click="next" aria-label="{{ __('ui.carousel.next') }}"><i data-lucide="chevron-right" class="sf-icon-directional"></i></button>
            </div>
        </div>
    </div>
</section>

@if(managed_section_visible('homepage.about'))<section class="sf-section sf-section--md"><div class="sf-container sf-split sf-home-about">
    <div class="sf-editorial-media"><img src="{{ optimized_photo('hero-09.jpg', 1200) }}" alt="Pommes de cajou sur l’arbre" loading="lazy" width="1200" height="900"></div>
    <div class="sf-stack sf-stack--lg">
        <x-section-heading :eyebrow="managed_content('homepage.about', 'eyebrow', __('fidelity.home.about_eyebrow'))" :title="managed_content('homepage.about', 'title', __('fidelity.home.about_title'))" :intro="managed_content('homepage.about', 'intro', __('fidelity.home.about_intro'))" swoosh />
        <div class="sf-feature-grid">@foreach([['sparkles',0],['leaf',1],['heart-handshake',2],['award',3]] as [$icon,$index])<article class="sf-card sf-card--soft"><div class="sf-card__body"><div class="sf-feature-card__icon"><i data-lucide="{{ $icon }}"></i></div><h3 class="sf-card__title">{{ __('fidelity.home.benefits')[$index] }}</h3></div></article>@endforeach</div>
        <span><x-button href="{{ route('about') }}" variant="outline" icon="{{ app()->getLocale() === 'ar' ? 'arrow-left' : 'arrow-right' }}">{{ __('site.common.learn_more') }}</x-button></span>
    </div>
</div></section>@endif

@if($products->isNotEmpty() && managed_section_visible('homepage.products'))
<section class="sf-section sf-section--soft"><div class="sf-container sf-stack sf-stack--lg">
    <x-section-heading :eyebrow="managed_content('homepage.products', 'eyebrow', __('fidelity.home.products_eyebrow'))" :title="managed_content('homepage.products', 'title', __('fidelity.home.products_title'))" :intro="managed_content('homepage.products', 'intro', __('fidelity.home.products_intro'))" swoosh />
    <div class="sf-grid sf-home-products-grid">@foreach($products as $product)<x-product-card :product="$product" />@endforeach</div>
    <div class="sf-cluster sf-cluster--center"><x-button href="{{ route('products.index') }}" variant="outline">{{ __('site.common.view_all') }} {{ mb_strtolower(__('site.nav.products')) }}</x-button></div>
</div></section>
@endif

@if($processSteps->isNotEmpty() && managed_section_visible('homepage.production'))
<section class="sf-section"><div class="sf-container sf-stack sf-stack--lg">
    <x-section-heading :eyebrow="managed_content('homepage.production', 'eyebrow', __('fidelity.home.production_eyebrow'))" :title="managed_content('homepage.production', 'title', __('fidelity.home.production_title'))" :intro="managed_content('homepage.production', 'intro', __('fidelity.home.production_intro'))" swoosh />
    <div class="sf-grid sf-grid--4 sf-process-grid">@foreach($processSteps as $step)<article class="sf-card sf-card--soft sf-process-card"><div class="sf-card__body"><span class="sf-process-card__step">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3 class="sf-card__title">{{ $step->title }}</h3><p class="sf-card__text">{{ $step->description }}</p></div></article>@endforeach</div>
</div></section>
@endif

@if(managed_section_visible('homepage.partners'))<x-partner-signature :partners="$partners" :eyebrow="managed_content('homepage.partners', 'eyebrow', __('fidelity.partner_signature.eyebrow'))" :title="managed_content('homepage.partners', 'title', __('fidelity.partner_signature.title'))" :intro="managed_content('homepage.partners', 'intro', __('fidelity.partner_signature.intro'))" />@endif

@if($posts->isNotEmpty() && managed_section_visible('homepage.news'))
<section class="sf-section sf-section--md"><div class="sf-container sf-stack sf-stack--lg">
    <div class="sf-cluster sf-cluster--between sf-align-end"><x-section-heading :eyebrow="managed_content('homepage.news', 'eyebrow', __('fidelity.home.news_eyebrow'))" :title="managed_content('homepage.news', 'title', __('fidelity.home.news_title'))" /><x-button href="{{ route('blog.index') }}" variant="link">{{ __('site.common.view_all') }}</x-button></div>
    <div class="sf-grid sf-grid--3">@foreach($posts as $post)<x-article-card :post="$post" />@endforeach</div>
</div></section>
@endif

@if(managed_section_visible('homepage.cta'))<section class="sf-section sf-section--sm"><div class="sf-container"><div class="sf-contact-cta">
    <img src="{{ optimized_photo('hero-02.jpg', 1200) }}" alt="" loading="lazy"><span class="sf-scrim-photo"></span>
    <div class="sf-contact-cta__content"><x-section-heading :eyebrow="managed_content('homepage.cta', 'eyebrow', __('fidelity.home.cta_eyebrow'))" :title="managed_content('homepage.cta', 'title', __('fidelity.home.cta_title'))" :intro="managed_content('homepage.cta', 'text', __('fidelity.home.cta_text'))" inverse center /><div class="sf-cluster sf-cluster--center"><x-button href="{{ route('partners.become-distributor') }}" variant="accent" size="lg">{{ __('site.common.become_distributor') }}</x-button><x-button href="https://wa.me/{{ preg_replace('/\D+/', '', setting('contact_whatsapp', '+235 66 29 32 20')) }}" variant="whatsapp" size="lg" external>{{ __('site.common.whatsapp') }}</x-button></div></div>
</div></div></section>@endif

<section class="sf-section sf-section--sm sf-section--tail"><div class="sf-container"><x-newsletter :description="__('fidelity.newsletter.description')" /></div></section>
@endsection
