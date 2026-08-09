@props(['eyebrow' => null, 'title', 'intro' => null, 'center' => false, 'inverse' => false, 'as' => 'h2', 'swoosh' => false])
<div {{ $attributes->class(['sf-section-heading', 'sf-section-heading--center' => $center, 'sf-section-heading--inverse' => $inverse]) }}>
    @if($eyebrow)<p class="sf-eyebrow {{ $inverse ? 'sf-eyebrow--inverse' : '' }}">{{ $eyebrow }}</p>@endif
    @if($as === 'h1')<h1 class="sf-section-heading__title">{{ $title }}</h1>@else<h2 class="sf-section-heading__title">{{ $title }}</h2>@endif
    @if($swoosh)<span class="sf-swoosh" aria-hidden="true"></span>@endif
    @if($intro)<p class="sf-section-heading__intro">{{ $intro }}</p>@endif
</div>
