@extends('layouts.app')
@section('title', __('site.products.title').' — '.__('site.brand.name'))
@section('meta_description', __('site.products.intro'))

@section('content')
<section class="sf-section sf-section--sm sf-section--soft"><div class="sf-container sf-stack">
    <nav class="sf-breadcrumb" aria-label="{{ __('site.nav.products') }}"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page">{{ __('site.nav.products') }}</span></nav>
    <x-section-heading :eyebrow="__('fidelity.products.catalogue')" :title="__('fidelity.products.title')" :intro="__('fidelity.products.intro')" as="h1" swoosh />
</div></section>
<section class="sf-section sf-section--md"><div class="sf-container sf-stack sf-stack--lg">
    <form class="sf-catalogue-filters" action="{{ route('products.index') }}" method="get">
        @if(app()->getLocale() !== 'fr')<input type="hidden" name="lang" value="{{ app()->getLocale() }}">@endif
        <label class="sf-field sf-catalogue-search"><span class="sf-visually-hidden">{{ __('site.common.search') }}</span><span class="sf-inputgroup"><i class="sf-inputgroup__icon" data-lucide="search"></i><input class="sf-input" name="q" type="search" value="{{ request('q') }}" placeholder="{{ __('fidelity.products.search') }}">@if(request()->filled('q'))<a class="sf-iconbtn sf-iconbtn--sm sf-inputgroup__clear" href="{{ route('products.index', array_filter(['type'=>request('type')])) }}" aria-label="{{ __('site.common.clear') }}"><i data-lucide="x"></i></a>@endif</span></label>
        @if($categories->count() > 1)<label class="sf-field sf-catalogue-select"><span class="sf-visually-hidden">{{ __('site.products.category') }}</span><select class="sf-select" name="category" onchange="this.form.requestSubmit()"><option value="">{{ __('site.products.all_categories') }}</option>@foreach($categories as $item)<option value="{{ $item->slug }}" @selected(request('category', $category->slug ?? '') === $item->slug)>{{ $item->name }}</option>@endforeach</select></label>@endif
        <label class="sf-field sf-catalogue-select"><span class="sf-visually-hidden">{{ __('site.products.type') }}</span><select class="sf-select" name="type" onchange="this.form.requestSubmit()"><option value="">{{ __('fidelity.products.all_types') }}</option>@foreach(array_keys($types) as $type)<option value="{{ $type }}" @selected(request('type') === $type)>{{ __('site.products.'.$type) }}</option>@endforeach</select></label>
        <p class="sf-filterbar__count">{{ trans_choice('ui.product_count', $products->total(), ['count' => $products->total()]) }}</p>
    </form>
    <div class="sf-grid sf-grid--3">@forelse($products as $product)<x-product-card :product="$product" />@empty<div class="sf-empty"><div class="sf-empty__icon"><i data-lucide="package-search"></i></div><h2 class="sf-empty__title">{{ __('site.products.none') }}</h2>@if(request()->hasAny(['q','category','type']))<a class="sf-btn sf-btn--outline sf-btn--md" href="{{ route('products.index') }}">{{ __('site.common.clear') }}</a>@endif</div>@endforelse</div>
    @if($products->hasPages())<div class="sf-pagination-wrap">{{ $products->withQueryString()->links() }}</div>@endif
</div></section>
@endsection
