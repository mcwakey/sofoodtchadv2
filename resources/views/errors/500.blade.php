@extends('layouts.app')
@section('title', __('site.errors.500_title').' — '.__('site.brand.name'))
@section('content')<section class="sf-error-page"><div class="sf-container sf-stack"><p class="sf-error-code">500</p><h1>{{ __('site.errors.500_title') }}</h1><p>{{ __('site.errors.500_text') }}</p><div><x-button href="{{ route('home') }}" variant="primary">{{ __('site.errors.home') }}</x-button></div></div></section>@endsection
