@props(['product', 'variant' => 'default'])
@php
    $family = $product->type === 'grilled' ? 'roasted' : ($product->type === 'roasted' ? 'toasted' : 'natural');
    $accent = "var(--sf-product-{$family})";
@endphp
<article class="sf-card sf-card--interactive sf-product-card sf-product-card--{{ $variant }} {{ $variant === 'compact' ? 'sf-card--horizontal' : '' }}">
    <span class="sf-card__rule" style="background: {{ $accent }}" aria-hidden="true"></span>
    <a class="sf-product-link" href="{{ route('products.show', $product->slug) }}">
        <div class="sf-card__media sf-product-card__media">
            @if($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ clean_public_title($product->name) }}" loading="lazy" width="640" height="520">
            @else
                <span class="sf-card__empty-media"><i data-lucide="package"></i></span>
            @endif
        </div>
        <div class="sf-card__body">
            <span class="sf-badge sf-badge--{{ $family }}">{{ $product->type_label }}</span>
            <h3 class="sf-card__title">{{ clean_public_title($product->name) }}</h3>
            @if($product->short_description && $variant !== 'compact')<p class="sf-card__text">{{ $product->short_description }}</p>@endif
            <div class="sf-product-card__meta">
                @if($product->price)<strong class="sf-product-card__price">{{ number_format((float) $product->price, 0, ',', ' ') }} <small>FCFA</small></strong>@endif
                @if($product->relationLoaded('sizes') && $product->sizes->isNotEmpty() && $variant !== 'compact')<span class="sf-card__text sf-product-card__formats">{{ $product->sizes->pluck('name')->join(' · ') }}</span>@endif
            </div>
        </div>
    </a>
</article>
