@extends('layouts.app')
@section('title', clean_public_title($page->title).' — '.__('site.brand.name'))
@section('meta_description', $page->meta_description ?: __('site.brand.description'))

@section('content')
<header class="sf-section sf-section--sm sf-section--soft"><div class="sf-container sf-contact-intro">
    <nav class="sf-breadcrumb" aria-label="{{ clean_public_title($page->title) }}"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page">{{ clean_public_title($page->title) }}</span></nav>
    <x-section-heading :title="clean_public_title($page->title)" :intro="$page->meta_description" as="h1" swoosh />
</div></header>
@foreach($page->sections as $section)
    @php
        $content = $section->content ?? [];
        $title = resolve_locale($content['title'] ?? null);
        $text = resolve_locale($content['text'] ?? $content['content'] ?? null);
        $image = media_url($content['image'] ?? null);
    @endphp
    @if($section->section_type === 'cta')
        <section class="sf-forest-cta"><div class="sf-container sf-forest-cta__inner"><div><h2 class="sf-forest-cta__title">{{ $title }}</h2></div><div class="sf-forest-cta__actions">@if($text)<p>{{ $text }}</p>@endif @if($content['button_url'] ?? null)<x-button href="{{ $content['button_url'] }}" variant="accent">{{ resolve_locale($content['button_text'] ?? __('site.common.learn_more')) }}</x-button>@endif</div></div></section>
    @else
        <section class="sf-section {{ $loop->even ? 'sf-section--soft' : '' }}"><div class="sf-container {{ $image ? 'sf-split' : 'sf-container--prose' }}">@if($image && $loop->even)<div class="sf-editorial-media"><img src="{{ $image }}" alt="" loading="lazy"></div>@endif<div class="sf-stack">@if($title)<h2>{{ $title }}</h2>@endif @if($text)<div class="sf-richtext">{!! safe_rich_text($text) !!}</div>@endif</div>@if($image && $loop->odd)<div class="sf-editorial-media"><img src="{{ $image }}" alt="" loading="lazy"></div>@endif</div></section>
    @endif
@endforeach
@endsection
