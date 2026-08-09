@extends('layouts.app')
@section('title', ($page ? resolve_locale($page->title) : __('site.footer.privacy')).' — '.__('site.brand.name'))
@section('content')
<header class="sf-section sf-section--sm sf-section--soft"><div class="sf-container sf-contact-intro">
    <nav class="sf-breadcrumb" aria-label="{{ __('site.footer.privacy') }}"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page">{{ __('site.footer.privacy') }}</span></nav>
    <x-section-heading :eyebrow="__('fidelity.legal.eyebrow')" :title="$page ? resolve_locale($page->title) : __('site.footer.privacy')" as="h1" swoosh />
</div></header>
<section class="sf-section"><div class="sf-container sf-container--prose sf-richtext">@if($page){!! safe_rich_text(resolve_locale($page->content)) !!}@endif</div></section>
@endsection
