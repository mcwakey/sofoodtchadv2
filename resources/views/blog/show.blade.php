@extends('layouts.app')
@section('title', clean_public_title($post->meta_title ?: $post->title).' — '.__('site.brand.name'))
@section('meta_description', $post->meta_description ?: ($post->excerpt ?: Str::limit(strip_tags($post->content), 155)))
@section('og_type', 'article')
@section('og_title', $post->og_title ?: $post->title)
@section('og_description', $post->og_description ?: ($post->meta_description ?: $post->excerpt))
@section('og_image', $post->og_image ? media_url($post->og_image) : ($post->image_url ?: asset('assets/photography/hero-08.jpg')))

@section('content')
<article>
    <header class="sf-section sf-section--sm"><div class="sf-container"><nav class="sf-breadcrumb" aria-label="{{ __('site.nav.blog') }}"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><a href="{{ route('blog.index') }}">{{ __('site.nav.blog') }}</a><span class="sf-breadcrumb__sep"><i data-lucide="chevron-right" class="sf-icon-directional"></i></span><span aria-current="page">{{ clean_public_title($post->title) }}</span></nav><div class="sf-article-header sf-stack"><div class="sf-article-meta"><span class="sf-badge sf-badge--brand">{{ __('site.blog.'.$post->type) }}</span><time datetime="{{ $post->published_at?->toDateString() }}">{{ __('site.common.published_on', ['date' => $post->published_at?->locale(app()->getLocale())->translatedFormat('j F Y')]) }}</time></div><h1 class="sf-article-title">{{ clean_public_title($post->title) }}</h1>@if($post->excerpt)<p class="sf-article-deck">{{ $post->excerpt }}</p>@endif</div></div></header>
    @if($post->image_url)<div class="sf-container sf-article-cover-wrap"><div class="sf-article-cover"><img src="{{ $post->image_url }}" alt="" width="1400" height="680" fetchpriority="high"></div></div>@endif
    <div class="sf-section sf-section--md"><div class="sf-container sf-container--prose"><div class="sf-richtext">{!! safe_rich_text($post->content) !!}</div><footer class="sf-article-footer"><x-button href="{{ route('blog.index') }}" variant="ghost" icon-start="{{ app()->getLocale()==='ar'?'arrow-right':'arrow-left' }}">{{ __('site.blog.back') }}</x-button><div class="sf-share"><span>{{ __('site.common.share') }}</span><a class="sf-iconbtn sf-iconbtn--md sf-iconbtn--bordered" href="https://wa.me/?text={{ urlencode(canonical_url()) }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i data-lucide="message-circle"></i></a><button class="sf-iconbtn sf-iconbtn--md sf-iconbtn--bordered" data-copy-url="{{ canonical_url() }}" type="button" aria-label="{{ __('site.common.copy_link') }}"><i data-lucide="link"></i></button></div></footer></div></div>
</article>
@if($relatedPosts->isNotEmpty())<section class="sf-section sf-section--md sf-section--soft"><div class="sf-container sf-stack sf-stack--lg"><x-section-heading :eyebrow="__('site.blog.eyebrow')" :title="__('site.blog.related')" /><div class="sf-grid sf-grid--3">@foreach($relatedPosts as $related)<x-article-card :post="$related" />@endforeach</div></div></section>@endif
@endsection

@push('head')<meta property="article:published_time" content="{{ $post->published_at?->toAtomString() }}">@endpush
