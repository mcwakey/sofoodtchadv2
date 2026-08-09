@extends('layouts.app')
@section('title', __('site.distributor.title').' — '.__('site.brand.name'))
@section('meta_description', __('site.distributor.intro'))

@section('content')
<section class="sf-section sf-section--sm sf-section--soft"><div class="sf-container sf-contact-intro"><nav class="sf-breadcrumb" aria-label="{{ __('site.distributor.title') }}"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><a href="{{ route('partners.index') }}">{{ __('site.nav.partners') }}</a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page">{{ __('site.distributor.title') }}</span></nav><x-section-heading :eyebrow="__('site.distributor.eyebrow')" :title="__('site.distributor.title')" :intro="__('site.distributor.intro')" as="h1" swoosh /></div></section>
<section class="sf-section"><div class="sf-container sf-contact-layout">
    <div class="sf-form-surface sf-stack sf-stack--lg">
        @if($errors->any())<div class="sf-alert sf-alert--error sf-form-errors" role="alert"><i data-lucide="circle-alert" class="sf-alert__icon"></i><div class="sf-alert__body"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>@endif
        <form method="post" action="{{ route('partners.distributor-request') }}" class="sf-form-grid" x-data="submissionForm" @submit="submit">
            @csrf<input type="hidden" name="form_started_at" value="{{ form_started_token() }}"><div class="sf-honeypot" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
            @foreach([['company_name','company','organization'],['contact_name','contact','name'],['email','email','email'],['phone','phone','tel'],['city','city','address-level2'],['country','country','country-name']] as [$name,$label,$autocomplete])
                <label class="sf-field"><span class="sf-field__label">{{ __('site.distributor.'.$label) }} <span class="sf-field__required">*</span></span><input class="sf-input" name="{{ $name }}" type="{{ $name==='email'?'email':($name==='phone'?'tel':'text') }}" value="{{ old($name) }}" required maxlength="190" autocomplete="{{ $autocomplete }}"></label>
            @endforeach
            <label class="sf-field sf-field--wide"><span class="sf-field__label">{{ __('site.distributor.message') }} <span class="sf-field__required">*</span></span><textarea class="sf-textarea" name="message" rows="8" minlength="10" maxlength="3000" required>{{ old('message') }}</textarea></label>
            <div class="sf-field--wide"><button class="sf-btn sf-btn--primary sf-btn--lg" type="submit" :class="{'sf-btn--loading': submitting}" :disabled="submitting"><span x-show="submitting" class="sf-submit-spinner"></span><span x-text="submitting ? @js(__('site.contact.sending')) : @js(__('site.distributor.send'))"></span></button></div>
        </form>
    </div>
    <aside class="sf-stack"><div class="sf-editorial-media"><img src="{{ optimized_photo('hero-12.jpg', 768) }}" alt="Produits SoFood Tchad" loading="lazy"></div><x-section-heading :title="__('site.partners.why')" :intro="__('site.partners.why_text')" /><a class="sf-btn sf-btn--link" href="{{ route('partners.index') }}"><i data-lucide="{{ app()->getLocale()==='ar'?'arrow-right':'arrow-left' }}"></i>{{ __('site.common.back') }}</a></aside>
</div></section>
@endsection
