@props(['partners', 'eyebrow' => null, 'title' => null, 'intro' => null])
@if($partners->isNotEmpty())
<section class="sf-partner-signature sf-on-inverse" style="--sf-ps-img-sm:url('{{ optimized_photo('atelier-tri-700.jpg', 768) }}');--sf-ps-img-md:url('{{ optimized_photo('atelier-tri-1100.jpg', 1200) }}');--sf-ps-img-lg:url('{{ optimized_photo('atelier-tri-1800.jpg', 1800) }}');--sf-ps-focus:68% 46%" aria-label="{{ $title ?? __('site.partners.directory') }}">
    <span class="sf-visually-hidden">{{ __('fidelity.partner_signature.image_alt') }}</span>
    <div class="sf-partner-signature__inner">
        <header class="sf-partner-signature__head">
            <p class="sf-eyebrow sf-eyebrow--gold">{{ $eyebrow ?? __('fidelity.partner_signature.eyebrow') }}</p>
            <h2 class="sf-partner-signature__title">{{ $title ?? __('fidelity.partner_signature.title') }}</h2>
            @if($intro)<p class="sf-partner-signature__intro">{{ $intro }}</p>@endif
        </header>
        <div class="sf-partner-signature__strip">
            @foreach($partners as $partner)
                <a class="sf-partner-sig-item" href="{{ route('partners.index') }}">
                    <span class="sf-partner-sig-item__index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <strong class="sf-partner-sig-item__name">{{ $partner->name }}</strong>
                    <span class="sf-partner-sig-item__role">{{ __("ui.partner_types.{$partner->type}") }}</span>
                    <span class="sf-partner-sig-item__rule" aria-hidden="true"></span>
                </a>
            @endforeach
        </div>
        <div class="sf-partner-signature__cta"><a class="sf-partner-signature__link" href="{{ route('partners.index') }}">{{ __('fidelity.partner_signature.cta') }} <i data-lucide="{{ app()->getLocale() === 'ar' ? 'arrow-left' : 'arrow-right' }}" class="sf-icon-directional"></i></a></div>
    </div>
</section>
@endif
