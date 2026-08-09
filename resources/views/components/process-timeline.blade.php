@props(['steps'])
<div class="sf-timeline">
    @foreach($steps as $step)
        <div class="sf-timeline__step">
            <div class="sf-timeline__rail"><span class="sf-timeline__dot"><i data-lucide="{{ in_array($step->icon, ['leaf','cog','shield-check','truck','package']) ? $step->icon : 'check' }}"></i></span>@unless($loop->last)<span class="sf-timeline__line"></span>@endunless</div>
            <div class="sf-timeline__content"><h3 class="sf-timeline__title">{{ $step->title }}</h3><p class="sf-timeline__text">{{ $step->description }}</p></div>
        </div>
    @endforeach
</div>
