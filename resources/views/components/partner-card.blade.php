@props(['partner'])
@php
    $words = preg_split('/\s+/u', trim($partner->name));
    $initials = collect($words)->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->join('');
    $lookupName = \Illuminate\Support\Str::of($partner->getTranslation('name', 'fr'))->lower()->ascii()->replaceMatches('/[^a-z0-9]+/', ' ')->trim()->value();
    $verifiedBrands = [
        'star oil tchad' => ['logo' => asset('assets/partners/star-oil.svg'), 'website' => 'https://staroilgroup.com/'],
    ];
    $verifiedBrand = $verifiedBrands[$lookupName] ?? null;
    $logoUrl = $partner->logo_url ?: ($verifiedBrand['logo'] ?? null);
    $website = $partner->website ?: ($verifiedBrand['website'] ?? null);
@endphp
<article class="sf-card sf-partner-card sf-partner-card--lg {{ $logoUrl ? 'sf-partner-card--with-logo' : 'sf-partner-card--text' }} {{ $website ? 'sf-card--interactive' : '' }}">
    @if($logoUrl)
        <span class="sf-partner-card__logo"><img src="{{ $logoUrl }}" alt="" loading="lazy"></span>
    @else
        <span class="sf-partner-card__initial" aria-hidden="true">{{ $initials }}</span>
    @endif
    <span class="sf-partner-card__copy">
        <strong class="sf-partner-card__name">@if($website)<a href="{{ $website }}" target="_blank" rel="noopener">{{ $partner->name }} <i data-lucide="external-link"></i></a>@else{{ $partner->name }}@endif</strong>
        <span class="sf-partner-card__role">{{ __("ui.partner_types.{$partner->type}") }}</span>
        @if($partner->description)<span class="sf-partner-card__desc">{{ $partner->description }}</span>@endif
    </span>
</article>
