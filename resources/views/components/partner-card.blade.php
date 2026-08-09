@props(['partner'])
@php
    $words = preg_split('/\s+/u', trim($partner->name));
    $initials = collect($words)->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->join('');
@endphp
<article class="sf-card sf-partner-card sf-partner-card--lg {{ $partner->logo_url ? '' : 'sf-partner-card--text' }} {{ $partner->website ? 'sf-card--interactive' : '' }}">
    @if($partner->logo_url)
        @if($partner->website)<a class="sf-partner-card__logo-link" href="{{ $partner->website }}" target="_blank" rel="noopener" aria-label="{{ $partner->name }}"><img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" loading="lazy"></a>@else<img src="{{ $partner->logo_url }}" alt="{{ $partner->name }}" loading="lazy">@endif
    @else
        <span class="sf-partner-card__initial" aria-hidden="true">{{ $initials }}</span>
        <span class="sf-partner-card__copy">
            <strong class="sf-partner-card__name">@if($partner->website)<a href="{{ $partner->website }}" target="_blank" rel="noopener">{{ $partner->name }}</a>@else{{ $partner->name }}@endif</strong>
            <span class="sf-partner-card__role">{{ __("ui.partner_types.{$partner->type}") }}</span>
            @if($partner->description)<span class="sf-partner-card__desc">{{ $partner->description }}</span>@endif
        </span>
    @endif
</article>
