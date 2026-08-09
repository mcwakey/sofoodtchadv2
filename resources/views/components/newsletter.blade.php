@props(['title' => null, 'description' => null])
<section class="sf-newsletter">
    <h2 class="sf-newsletter__title">{{ $title ?? __('fidelity.newsletter.title') }}</h2>
    @if($description)<p class="sf-newsletter__text">{{ $description }}</p>@endif
    <form class="sf-newsletter__form" action="{{ route('contact.index') }}" method="get">
        @if(app()->getLocale() !== 'fr')<input type="hidden" name="lang" value="{{ app()->getLocale() }}">@endif
        <input class="sf-input" type="email" name="email" aria-label="{{ __('site.contact.email') }}" placeholder="{{ __('fidelity.newsletter.placeholder') }}" required>
        <button class="sf-btn sf-btn--primary sf-btn--md" type="submit">{{ __('fidelity.newsletter.cta') }}</button>
    </form>
</section>
