@props(['steps', 'orientation' => 'vertical'])
<div class="sf-timeline {{ $orientation === 'horizontal' ? 'sf-timeline--horizontal' : '' }}" @if($orientation === 'horizontal') style="--sf-timeline-columns: {{ max(1, $steps->count()) }}" @endif>
    @foreach($steps as $step)
        <div class="sf-timeline__step">
            <div class="sf-timeline__rail"><span class="sf-timeline__dot"><i data-lucide="{{ in_array($step->icon, ['leaf','cog','shield-check','truck','package']) ? $step->icon : 'check' }}"></i></span>@unless($loop->last)<span class="sf-timeline__line"></span>@endunless</div>
            <div class="sf-timeline__content"><span class="sf-timeline__number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3 class="sf-timeline__title">{{ $step->title }}</h3><p class="sf-timeline__text">{{ $step->description }}</p></div>
        </div>
    @endforeach
</div>
