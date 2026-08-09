@props(['post'])
<article class="sf-card sf-card--interactive">
    <a class="sf-article-link sf-article-link--media" href="{{ route('blog.show', $post->slug) }}">
        <div class="sf-card__media sf-article-card__media">
            @if($post->image_url)<img src="{{ $post->image_url }}" alt="" loading="lazy" width="640" height="420">@else<span class="sf-card__empty-media"><i data-lucide="newspaper"></i></span>@endif
        </div>
    </a>
    <div class="sf-card__body">
        <span class="sf-badge sf-badge--brand">{{ __('site.blog.'.$post->type) }}</span>
        <h3 class="sf-card__title"><a href="{{ route('blog.show', $post->slug) }}">{{ clean_public_title($post->title) }}</a></h3>
        @if($post->excerpt)<p class="sf-card__text">{{ $post->excerpt }}</p>@endif
        <time class="sf-article-card__date" datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->locale(app()->getLocale())->translatedFormat('j F Y') }}</time>
    </div>
</article>
