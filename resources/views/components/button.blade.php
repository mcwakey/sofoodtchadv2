@props(['href' => null, 'variant' => 'primary', 'size' => 'md', 'type' => 'button', 'icon' => null, 'iconStart' => null, 'external' => false])
@php($classes = "sf-btn sf-btn--{$variant} sf-btn--{$size}")
@if($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }} @if($external) target="_blank" rel="noopener" @endif>
        @if($iconStart)<i data-lucide="{{ $iconStart }}" class="sf-icon-directional"></i>@endif{{ $slot }}@if($icon)<i data-lucide="{{ $icon }}" class="sf-icon-directional"></i>@endif
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>@if($iconStart)<i data-lucide="{{ $iconStart }}" class="sf-icon-directional"></i>@endif{{ $slot }}@if($icon)<i data-lucide="{{ $icon }}" class="sf-icon-directional"></i>@endif</button>
@endif
