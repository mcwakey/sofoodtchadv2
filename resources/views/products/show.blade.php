@extends('layouts.app')
@section('title', clean_public_title($product->meta_title ?: $product->name).' — '.__('site.brand.name'))
@section('meta_description', $product->meta_description ?: ($product->short_description ?: Str::limit(strip_tags($product->description), 155)))
@section('og_image', $product->og_image ? media_url($product->og_image) : ($product->image_url ?: asset('assets/photography/hero-08.jpg')))

@section('content')
@php
    $gallery = $product->images->pluck('image_path')->map(fn($path) => media_url($path))->filter()->values();
    $defaultSize = $product->sizes->first()?->name;
    $family = $product->type === 'grilled' ? 'roasted' : ($product->type === 'roasted' ? 'toasted' : 'natural');
@endphp
<section class="sf-section sf-section--sm"><div class="sf-container">
    <nav class="sf-breadcrumb" aria-label="{{ __('site.nav.products') }}"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><a href="{{ route('products.index') }}">{{ __('site.nav.products') }}</a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page">{{ clean_public_title($product->name) }}</span></nav>
    <div class="sf-split sf-product-detail" x-data="{ active: @js($gallery->first() ?: $product->image_url), size: @js($defaultSize), tab: 'description' }">
        <div class="sf-gallery sf-product-gallery">
            @if($gallery->isNotEmpty())<div class="sf-gallery__main"><img :src="active" alt="{{ clean_public_title($product->name) }}" width="760" height="760"></div>@if($gallery->count() > 1)<div class="sf-gallery__thumbs">@foreach($gallery as $image)<button class="sf-gallery__thumb" type="button" @click="active = @js($image)" :aria-pressed="(active === @js($image)).toString()"><img src="{{ $image }}" alt="" width="96" height="96"></button>@endforeach</div>@endif @else<div class="sf-gallery__main sf-card__empty-media"><i data-lucide="package"></i></div>@endif
        </div>
        <div class="sf-product-detail__summary">
            <span class="sf-badge sf-badge--{{ $family }} sf-badge--lg">{{ $product->type_label }}</span>
            <h1>{{ clean_public_title($product->name) }}</h1>
            @if($product->short_description)<p class="sf-product-detail__lead">{{ $product->short_description }}</p>@endif
            <div class="sf-product-attributes"><span class="sf-attr"><i data-lucide="leaf"></i>{{ __('fidelity.products.attributes')[0] }}</span><span class="sf-attr"><i data-lucide="map-pin"></i>{{ __('fidelity.products.attributes')[1] }}</span><span class="sf-attr"><i data-lucide="package"></i>{{ __('fidelity.products.attributes')[2] ? str_replace(':count', $product->sizes->count(), __('fidelity.products.attributes')[2]) : '' }}</span></div>
            @if($product->price)<p class="sf-product-detail__price">{{ number_format((float) $product->price, 0, ',', ' ') }} <small>FCFA · <span x-text="size"></span></small></p>@endif
            @if($product->sizes->isNotEmpty())<div class="sf-stack sf-stack--sm"><strong>{{ __('fidelity.products.format') }}</strong><div class="sf-sizes">@foreach($product->sizes as $size)<button class="sf-size" type="button" @click="size = @js($size->name)" :aria-pressed="(size === @js($size->name)).toString()">{{ $size->name }}</button>@endforeach</div></div>@endif
            <div class="sf-cluster">@php($wa = setting('contact_whatsapp', '+235 66 29 32 20'))<x-button href="https://wa.me/{{ preg_replace('/\D+/', '', $wa) }}?text={{ urlencode(__('site.products.inquiry', ['product' => clean_public_title($product->name)])) }}" variant="whatsapp" size="lg" external icon-start="message-circle">{{ __('fidelity.products.inquire') }}</x-button><x-button href="{{ route('contact.index') }}" variant="outline" size="lg">{{ __('fidelity.products.quote') }}</x-button></div>
            <div class="sf-quality-note"><i class="sf-quality-note__icon" data-lucide="shield-check"></i><span><strong class="sf-quality-note__title">{{ __('fidelity.products.quality') }}</strong><span class="sf-quality-note__text">{{ __('fidelity.products.quality_note') }}</span></span></div>
        </div>
        <div class="sf-product-tabs sf-product-tabs--wide">
            <div class="sf-tabs" role="tablist"><button class="sf-tab" type="button" role="tab" @click="tab='description'" :aria-selected="(tab==='description').toString()">{{ __('site.products.description') }}</button><button class="sf-tab" type="button" role="tab" @click="tab='technical'" :aria-selected="(tab==='technical').toString()">{{ __('fidelity.products.technical') }}</button></div>
            <div class="sf-product-tab-panel" x-show="tab==='description'">@if($product->description)<div class="sf-richtext">{!! safe_rich_text($product->description) !!}</div>@endif</div>
            <div class="sf-product-tab-panel" x-show="tab==='technical'" x-cloak><table class="sf-spec"><tbody>@if($product->sku)<tr><th>{{ __('site.products.sku') }}</th><td>{{ $product->sku }}</td></tr>@endif<tr><th>{{ __('fidelity.products.cooking') }}</th><td>{{ $product->type_label }}</td></tr><tr><th>{{ __('site.products.sizes') }}</th><td>{{ $product->sizes->pluck('name')->join(' · ') }}</td></tr><tr><th>{{ __('fidelity.products.origin') }}</th><td>{{ __('fidelity.products.origin_value') }}</td></tr><tr><th>{{ __('fidelity.products.storage') }}</th><td>{{ __('fidelity.products.storage_value') }}</td></tr></tbody></table></div>
        </div>
    </div>
</div></section>
@if($relatedProducts->isNotEmpty())<section class="sf-section sf-section--md sf-section--soft"><div class="sf-container sf-stack sf-stack--lg"><x-section-heading :eyebrow="__('site.products.related')" :title="__('fidelity.products.related_title')" /><div class="sf-grid sf-grid--2">@foreach($relatedProducts->take(2) as $related)<x-product-card :product="$related" variant="compact" />@endforeach</div></div></section>@endif
@endsection
