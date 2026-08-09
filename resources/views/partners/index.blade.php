@extends('layouts.app')
@section('title', __('site.partners.title').' — '.__('site.brand.name'))
@section('meta_description', __('site.partners.intro'))

@section('content')
<section class="sf-section sf-section--md"><div class="sf-container sf-split">
    <div class="sf-stack sf-stack--lg"><nav class="sf-breadcrumb" aria-label="{{ __('site.nav.partners') }}"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page">{{ __('site.nav.partners') }}</span></nav><x-section-heading :eyebrow="__('site.partners.eyebrow')" :title="__('site.partners.title')" :intro="__('fidelity.partners.hero_intro')" as="h1" /><span><x-button href="{{ route('partners.become-distributor') }}" icon="{{ app()->getLocale()==='ar'?'arrow-left':'arrow-right' }}">{{ __('site.common.become_distributor') }}</x-button></span></div>
    <div class="sf-editorial-media"><img src="{{ optimized_photo('hero-12.jpg', 1200) }}" alt="" width="1200" height="900" fetchpriority="high"></div>
</div></section>

@if($partners->isNotEmpty())<section class="sf-section sf-section--md sf-section--soft"><div class="sf-container sf-eco">
    <div class="sf-eco__intro sf-stack"><x-section-heading :eyebrow="__('fidelity.partners.ecosystem')" :title="__('fidelity.partners.directory')" :intro="__('fidelity.partners.directory_intro')" swoosh /><span class="sf-gold-rule" aria-hidden="true"></span><p class="sf-ecosystem-note">{{ __('fidelity.partners.note') }}</p><span><x-button href="{{ route('partners.become-distributor') }}" variant="outline" icon="{{ app()->getLocale()==='ar'?'arrow-left':'arrow-right' }}">{{ __('site.common.become_distributor') }}</x-button></span></div>
    <div class="sf-eco__grid">@foreach($partners as $partner)<x-partner-card :partner="$partner" />@endforeach</div>
</div></section>@endif

<section class="sf-section sf-section--md"><div class="sf-container sf-stack sf-stack--lg"><x-section-heading :eyebrow="__('fidelity.partners.why')" :title="__('fidelity.partners.cta_title')" :intro="__('fidelity.partners.cta_text')" /><div class="sf-benefits-grid">@foreach(__('fidelity.partners.benefits') as [$icon,$title,$description])<article class="sf-benefit"><div class="sf-feature-card__icon"><i data-lucide="{{ $icon }}"></i></div><span><h3>{{ $title }}</h3><p>{{ $description }}</p></span></article>@endforeach</div></div></section>

<section class="sf-forest-cta sf-on-inverse"><div class="sf-container sf-forest-cta__inner"><div class="sf-stack"><p class="sf-eyebrow sf-eyebrow--inverse">{{ __('site.partners.eyebrow') }}</p><h2 class="sf-forest-cta__title">{{ __('fidelity.partners.together') }}</h2><p class="sf-forest-cta__lead">{{ __('fidelity.partners.together_text') }}</p></div><div class="sf-forest-cta__actions"><div class="sf-forest-cta__rule"></div><div class="sf-cluster"><x-button href="{{ route('partners.become-distributor') }}" variant="accent" size="lg">{{ __('site.common.become_distributor') }}</x-button><x-button href="{{ route('contact.index') }}" variant="inverse" size="lg">{{ __('site.common.contact_us') }}</x-button></div></div></div></section>
@endsection
