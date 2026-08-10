@extends('layouts.app')
@section('title', ($page?->title ?: __('site.about.title')).' — '.__('site.brand.name'))
@section('meta_description', $page?->meta_description ?: __('site.about.intro'))

@section('content')
<section class="sf-photo-hero sf-on-inverse"><picture class="sf-photo-hero__media"><img src="{{ optimized_photo('settings-08.jpg', 1800) }}" alt="" width="1800" height="1000" fetchpriority="high"></picture><div class="sf-photo-hero__scrim"></div><div class="sf-container sf-photo-hero__content"><x-section-heading :eyebrow="__('site.about.eyebrow')" :title="$page?->title ?: __('site.about.title')" :intro="$page?->meta_description ?: __('site.about.intro')" as="h1" inverse /></div></section>

<nav class="sf-anchor-nav" aria-label="{{ __('site.nav.about') }}" x-data="{ active: location.hash.replace('#', '') || 'qui-sommes-nous' }"><div class="sf-anchor-nav__inner"><a class="sf-anchor-nav__link" href="#qui-sommes-nous" @click="active='qui-sommes-nous'" :aria-current="active==='qui-sommes-nous' ? 'true' : null">{{ __('site.nav.who') }}</a><a class="sf-anchor-nav__link" href="#savoir-faire" @click="active='savoir-faire'" :aria-current="active==='savoir-faire' ? 'true' : null">{{ __('site.nav.craft') }}</a><a class="sf-anchor-nav__link" href="#processus" @click="active='processus'" :aria-current="active==='processus' ? 'true' : null">{{ __('site.nav.process') }}</a><a class="sf-anchor-nav__link" href="#qualite" @click="active='qualite'" :aria-current="active==='qualite' ? 'true' : null">{{ __('site.nav.quality') }}</a></div></nav>

<section id="qui-sommes-nous" class="sf-section sf-section--md sf-about-block"><div class="sf-container">
    <div class="sf-split"><div class="sf-stack"><x-section-heading :eyebrow="__('site.about.who_eyebrow')" :title="__('site.about.who_title')" swoosh /><p class="sf-lead-copy">{{ __('fidelity.about.who_text') }}</p><p class="sf-copy">{{ __('site.brand.tagline') }} {{ __('site.brand.description') }}</p><div class="sf-cluster"><x-button href="{{ route('products.index') }}" icon="{{ app()->getLocale()==='ar'?'arrow-left':'arrow-right' }}">{{ __('site.nav.products') }}</x-button><x-button href="{{ route('export.index') }}" variant="outline">{{ __('site.nav.export') }}</x-button></div></div><div class="sf-editorial-media"><img src="{{ optimized_photo('hero-06.jpg', 1200) }}" alt="" loading="lazy" width="1200" height="900"></div></div>
    <div class="sf-grid sf-about-stats">@foreach($stats as $index => $value)<article class="sf-card sf-stat-card"><span class="sf-stat__value">{{ $value }}</span><span class="sf-stat__label">{{ __('fidelity.about.stats')[$index] }}</span></article>@endforeach</div>
</div></section>

@if(managed_section_visible('about.history'))<section class="sf-section sf-section--md sf-section--soft"><div class="sf-container"><div class="sf-history">
    <div class="sf-history__heading"><x-section-heading :eyebrow="managed_content('about.history', 'eyebrow', __('fidelity.about.history_eyebrow'))" :title="managed_content('about.history', 'heading', __('fidelity.about.history'))" :intro="managed_content('about.history', 'intro', __('fidelity.about.history_intro'))" swoosh /></div>
    <div class="sf-history__layout">
        @php($historyBlock = content_block('about.history'))
        <figure class="sf-history__media"><img src="{{ data_get($historyBlock?->media, 'image') ? media_url(data_get($historyBlock->media, 'image')) : optimized_photo('atelier-tri-1800.jpg', 1200) }}" alt="{{ __('fidelity.about.history_image_alt') }}" loading="lazy" width="1200" height="800"><figcaption><i data-lucide="map-pin"></i>{{ managed_content('about.history', 'caption', __('fidelity.about.history_location')) }}</figcaption></figure>
        <div class="sf-history__story sf-stack">
            <h3>{{ managed_content('about.history', 'title', __('fidelity.about.history_title')) }}</h3>
            @php($historyContent = $history ? resolve_locale($history->content['text'] ?? $history->content['content'] ?? null) : null)
            @if($historyContent)
                <div class="sf-richtext">{!! safe_rich_text($historyContent) !!}</div>
            @else
                @foreach(__('fidelity.about.history_paragraphs') as $index => $paragraph)
                    <p>{{ managed_content('about.history', 'paragraph_'.($index + 1), $paragraph) }}</p>
                @endforeach
            @endif
        </div>
    </div>
    <div class="sf-history__chapters">@foreach([['leaf', 0], ['cog', 1], ['trending-up', 2]] as [$icon, $index])<article class="sf-history-chapter"><span class="sf-history-chapter__icon"><i data-lucide="{{ $icon }}"></i></span><span><small>0{{ $loop->iteration }}</small><h3>{{ managed_content('about.history', 'pillar_'.($index + 1).'_title', __('fidelity.about.history_chapters')[$index][0]) }}</h3><p>{{ managed_content('about.history', 'pillar_'.($index + 1).'_text', __('fidelity.about.history_chapters')[$index][1]) }}</p></span></article>@endforeach</div>
</div></div></section>@endif

@if(managed_section_visible('about.craft'))<section id="savoir-faire" class="sf-section sf-section--md sf-about-block"><div class="sf-container sf-split"><div class="sf-editorial-media sf-editorial-media--regular"><img src="{{ optimized_photo('hero-12.jpg', 1200) }}" alt="" loading="lazy" width="1200" height="900"></div><div class="sf-stack sf-stack--lg"><x-section-heading :eyebrow="__('site.about.craft_eyebrow')" :title="__('site.about.craft_title')" :intro="managed_content('about.craft', 'text', __('fidelity.about.craft_text'))" /><blockquote class="sf-quote"><p class="sf-quote__text">{{ managed_content('about.craft', 'quote', __('fidelity.about.quote')) }}</p><footer class="sf-quote__author"><b>SoFood Tchad</b></footer></blockquote></div></div></section>@endif

@if($processSteps->isNotEmpty())<section id="processus" class="sf-section sf-section--md sf-section--soft sf-about-block"><div class="sf-container sf-stack sf-stack--lg"><x-section-heading :eyebrow="__('site.about.process_eyebrow')" :title="__('fidelity.about.process_title')" /><x-process-timeline :steps="$processSteps" orientation="horizontal" /></div></section>@endif

<section id="qualite" class="sf-section sf-section--md sf-about-block"><div class="sf-container sf-quality-section"><x-section-heading :eyebrow="__('site.about.quality_eyebrow')" :title="managed_content('about.quality', 'title', __('fidelity.about.quality_title'))" /><div class="sf-accordion">@foreach(__('fidelity.about.faq') as [$question,$answer])<div class="sf-accordion__item" x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }" :data-open="open.toString()"><button class="sf-accordion__trigger" type="button" @click="open=!open" :aria-expanded="open.toString()"><span>{{ $question }}</span><i class="sf-accordion__icon" data-lucide="chevron-down"></i></button><div class="sf-accordion__panel" x-show="open"><div class="sf-accordion__panel-inner">{{ $answer }}</div></div></div>@endforeach</div></div></section>

<section class="sf-section sf-section--sm sf-section--tail"><div class="sf-container"><div class="sf-inline-cta sf-on-inverse"><div class="sf-stack sf-stack--sm"><p class="sf-eyebrow sf-eyebrow--inverse">{{ __('site.about.eyebrow') }}</p><h2>{{ __('site.about.cta_title') }}</h2><p>{{ managed_content('about.cta', 'text', __('fidelity.about.cta_text')) }}</p></div><div class="sf-cluster"><x-button href="{{ route('products.index') }}" variant="accent" size="lg">{{ __('site.nav.products') }}</x-button><x-button href="{{ route('contact.index') }}" variant="inverse" size="lg">{{ __('site.common.contact_us') }}</x-button></div></div></div></section>
@endsection
