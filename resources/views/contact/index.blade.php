@extends('layouts.app')
@section('title', __('site.contact.title').' — '.__('site.brand.name'))
@section('meta_description', __('site.contact.intro'))

@section('content')
<section class="sf-section sf-section--md"><div class="sf-container sf-contact-intro"><nav class="sf-breadcrumb" aria-label="{{ __('site.nav.contact') }}"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page">{{ __('site.nav.contact') }}</span></nav><x-section-heading :eyebrow="__('site.contact.eyebrow')" :title="__('fidelity.contact.title')" :intro="__('site.contact.intro')" as="h1" swoosh /></div></section>

<section class="sf-section sf-section--sm"><div class="sf-container sf-contact-layout">
    <div class="sf-form-surface"><div class="sf-stack sf-stack--lg"><div class="sf-stack sf-stack--sm"><h2>{{ __('site.contact.form_title') }}</h2><p class="sf-copy">{{ __('fidelity.contact.form_intro') }}</p></div>
        @if($errors->any())<div class="sf-alert sf-alert--error sf-form-errors" role="alert"><i data-lucide="circle-alert" class="sf-alert__icon"></i><div class="sf-alert__body"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>@endif
        <form method="post" action="{{ route('contact.submit') }}" class="sf-form-grid" x-data="submissionForm" @submit="submit">
            @csrf<input type="hidden" name="form_started_at" value="{{ form_started_token() }}"><div class="sf-honeypot" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
            <label class="sf-field"><span class="sf-field__label">{{ __('site.contact.name') }} <span class="sf-field__required">*</span></span><input class="sf-input" name="name" value="{{ old('name') }}" placeholder="{{ __('fidelity.contact.name_placeholder') }}" required maxlength="120" autocomplete="name"></label>
            <label class="sf-field"><span class="sf-field__label">{{ __('site.contact.email') }} <span class="sf-field__required">*</span></span><input class="sf-input" name="email" type="email" dir="ltr" value="{{ old('email', request('email')) }}" placeholder="vous@entreprise.td" required maxlength="190" autocomplete="email" inputmode="email"></label>
            <label class="sf-field"><span class="sf-field__label">{{ __('site.contact.phone') }}</span><span class="sf-phone"><select class="sf-select sf-phone__code" aria-label="Indicatif pays"><option>TD +235</option></select><input class="sf-input" name="phone" type="tel" dir="ltr" value="{{ old('phone') }}" placeholder="66 00 00 00" maxlength="40" autocomplete="tel" inputmode="tel"></span></label>
            <label class="sf-field"><span class="sf-field__label">{{ __('fidelity.contact.company') }}</span><input class="sf-input" name="company_name" value="{{ old('company_name') }}" placeholder="{{ __('fidelity.contact.company_placeholder') }}" maxlength="190" autocomplete="organization"></label>
            <label class="sf-field sf-field--wide"><span class="sf-field__label">{{ __('site.contact.subject') }} <span class="sf-field__required">*</span></span><select class="sf-select" name="subject" required><option value="">{{ __('fidelity.contact.subject_placeholder') }}</option>@foreach(__('site.contact.subjects') as $value => $label)<option value="{{ $label }}" @selected(old('subject')===$label)>{{ $label }}</option>@endforeach</select></label>
            <label class="sf-field sf-field--wide"><span class="sf-field__label">{{ __('site.contact.message') }} <span class="sf-field__required">*</span></span><textarea class="sf-textarea" name="message" rows="7" placeholder="{{ __('fidelity.contact.message_placeholder') }}" minlength="10" maxlength="5000" required>{{ old('message') }}</textarea></label>
            <label class="sf-choice sf-choice--checkbox sf-field--wide"><input type="checkbox" name="privacy_consent" value="1" required @checked(old('privacy_consent'))><span class="sf-choice__box" aria-hidden="true"></span><span class="sf-choice__label">{{ __('fidelity.contact.privacy') }} <a href="{{ route('legal.privacy') }}">{{ __('fidelity.contact.privacy_link') }}</a></span></label>
            <div class="sf-field--wide"><button class="sf-btn sf-btn--primary sf-btn--lg" type="submit" :class="{'sf-btn--loading': submitting}" :disabled="submitting"><span x-show="submitting" class="sf-submit-spinner"></span><span x-text="submitting ? @js(__('site.contact.sending')) : @js(__('site.contact.send'))"></span></button></div>
        </form>
    </div></div>
    @php
        $phone = setting('contact_phone', '+235 66 29 32 20');
        $email = setting('contact_email', 'contact@sofoodtchad.td');
        $whatsapp = setting('contact_whatsapp', '+235 66 29 32 20');
        $displayAddress = $location?->address ?: setting('contact_address', __('site.contact.address'));
    @endphp
    <aside class="sf-contact-aside"><p class="sf-eyebrow">{{ __('site.contact.info') }}</p>
        <div class="sf-contact-methods"><div class="sf-contact-method"><span class="sf-contact-method__icon"><i data-lucide="map-pin"></i></span><span class="sf-contact-method__copy"><span class="sf-contact-method__label">{{ __('ui.address') }}</span><strong class="sf-contact-method__value">{{ $displayAddress }}</strong></span></div><hr class="sf-divider"><a class="sf-contact-method" href="tel:{{ preg_replace('/\s+/', '', $phone) }}"><span class="sf-contact-method__icon"><i data-lucide="phone"></i></span><span class="sf-contact-method__copy"><span class="sf-contact-method__label">{{ __('site.contact.phone') }}</span><strong class="sf-contact-method__value" dir="ltr">{{ $phone }}</strong></span></a><hr class="sf-divider"><a class="sf-contact-method" href="mailto:{{ $email }}"><span class="sf-contact-method__icon"><i data-lucide="mail"></i></span><span class="sf-contact-method__copy"><span class="sf-contact-method__label">{{ __('site.contact.email') }}</span><strong class="sf-contact-method__value" dir="ltr">{{ $email }}</strong></span></a><hr class="sf-divider"><a class="sf-contact-method" href="https://wa.me/{{ preg_replace('/\D+/', '', $whatsapp) }}" target="_blank" rel="noopener"><span class="sf-contact-method__icon"><i data-lucide="message-circle"></i></span><span class="sf-contact-method__copy"><span class="sf-contact-method__label">WhatsApp</span><strong class="sf-contact-method__value">{{ __('fidelity.contact.whatsapp') }}</strong></span></a></div>
        @if($location)
            @php
                $lat = (float) $location->latitude; $lng = (float) $location->longitude; $delta = 0.04;
                $bbox = implode('%2C', [$lng - $delta, $lat - $delta, $lng + $delta, $lat + $delta]);
                $marker = $location->is_exact ? '&marker='.$lat.'%2C'.$lng : '';
                $mapTitle = $location->is_exact ? $location->name : __('fidelity.contact.map_title');
                $mapText = $location->is_exact ? $location->address : __('fidelity.contact.map_text');
            @endphp
            <div class="sf-contact-map">
                <iframe class="sf-contact-map__frame" src="https://www.openstreetmap.org/export/embed.html?bbox={{ $bbox }}&amp;layer=mapnik{!! $marker !!}" title="{{ $mapTitle }}" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                <div class="sf-contact-map__caption"><span class="sf-contact-map__pin"><i data-lucide="map-pin"></i></span><span><strong>{{ $mapTitle }}</strong><small>{{ $mapText }}</small></span><a href="https://www.openstreetmap.org/#map={{ $location->zoom }}/{{ $lat }}/{{ $lng }}" target="_blank" rel="noopener">{{ __('fidelity.contact.map_link') }} <i data-lucide="external-link"></i></a></div>
            </div>
        @endif
    </aside>
</div></section>

<section class="sf-section sf-section--sm sf-section--tail"><div class="sf-container"><div class="sf-photo-cta"><img class="sf-photo-cta__media" src="{{ optimized_photo('hero-06.jpg', 1200) }}" alt="" loading="lazy"><div class="sf-photo-cta__scrim"></div><div class="sf-photo-cta__content"><div class="sf-stack sf-stack--sm"><p class="sf-eyebrow sf-eyebrow--inverse">{{ __('site.nav.partners') }}</p><h2>{{ __('fidelity.contact.partner_title') }}</h2><p>{{ __('fidelity.contact.partner_text') }}</p></div><x-button href="{{ route('partners.become-distributor') }}" variant="accent" size="lg">{{ __('site.common.become_distributor') }}</x-button></div></div></div></section>
@endsection
