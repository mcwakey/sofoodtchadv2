@extends('admin.layouts.app')

@section('title', $schema['label'])
@section('page-title', $schema['label'])

@section('page-header')
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <p class="text-xs font-semibold uppercase tracking-[.18em] text-green-700">Website</p>
        <h1 class="mt-1 text-2xl font-bold text-gray-950">{{ $schema['label'] }}</h1>
        <p class="mt-1 text-sm text-gray-500">Structured content in the same order as the public page. Presentation remains locked by the Design System.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        @foreach(config('control-room.locales') as $locale => $label)
            <a href="{{ route('admin.website.preview', ['page' => $page, 'lang' => $locale]) }}" target="_blank" class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:border-green-600 hover:text-green-700">Preview {{ strtoupper($locale) }}</a>
        @endforeach
    </div>
</div>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.website.update', $page) }}" enctype="multipart/form-data" class="space-y-6" data-warn-unsaved>
    @csrf @method('PUT')
    @foreach($schema['sections'] as $sectionKey => $section)
        @php($block = $blocks->get($sectionKey))
        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm" x-data="{ locale: 'fr' }">
            <header class="flex flex-col gap-4 border-b border-gray-200 bg-gray-50 px-5 py-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="font-semibold text-gray-950">{{ $section['label'] }}</h2>
                    <p class="text-xs text-gray-500">{{ $page }}.{{ $sectionKey }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700"><input type="hidden" name="visible[{{ $sectionKey }}]" value="0"><input type="checkbox" name="visible[{{ $sectionKey }}]" value="1" @checked(old("visible.{$sectionKey}", $block->is_visible)) class="rounded border-gray-300 text-green-700 focus:ring-green-600"> Visible</label>
                    <select name="status[{{ $sectionKey }}]" class="rounded-lg border-gray-300 text-sm focus:border-green-600 focus:ring-green-600">
                        <option value="draft" @selected(old("status.{$sectionKey}", $block->status) === 'draft')>Draft</option>
                        @if(auth()->user()->hasPermission('content.publish'))<option value="published" @selected(old("status.{$sectionKey}", $block->status) === 'published')>Published</option>@endif
                    </select>
                    <div class="inline-flex rounded-lg bg-white p-1 ring-1 ring-gray-200">
                        @foreach(config('control-room.locales') as $locale => $label)
                            <button type="button" @click="locale='{{ $locale }}'" :class="locale==='{{ $locale }}' ? 'bg-green-700 text-white' : 'text-gray-600'" class="rounded-md px-3 py-1.5 text-xs font-bold">{{ strtoupper($locale) }}</button>
                        @endforeach
                    </div>
                </div>
            </header>
            <div class="space-y-5 p-5">
                @if(!empty($section['image']))
                    <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-4">
                        <label class="block text-sm font-semibold text-gray-900">Supporting image</label>
                        @if(data_get($block->media, 'image'))<img src="{{ media_url(data_get($block->media, 'image')) }}" alt="" class="mt-3 h-36 w-56 rounded-lg object-cover">@endif
                        <input type="file" name="images[{{ $sectionKey }}]" accept="image/jpeg,image/png,image/webp" class="mt-3 block w-full text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-green-50 file:px-4 file:py-2 file:font-semibold file:text-green-700">
                    </div>
                @endif
                @foreach(config('control-room.locales') as $locale => $localeLabel)
                    <div x-show="locale==='{{ $locale }}'" @if($locale !== 'fr') x-cloak @endif dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}" class="grid gap-5 md:grid-cols-2">
                        @foreach($section['fields'] as $fieldKey => $field)
                            <label class="block {{ $field['type'] === 'textarea' ? 'md:col-span-2' : '' }}">
                                <span class="mb-1.5 flex items-center justify-between text-sm font-semibold text-gray-800"><span>{{ $field['label'] }}</span><span class="text-xs font-normal text-gray-400">{{ strtoupper($locale) }} · max {{ $field['max'] ?? 2000 }}</span></span>
                                @if($field['type'] === 'textarea')
                                    <textarea name="content[{{ $sectionKey }}][{{ $fieldKey }}][{{ $locale }}]" rows="4" maxlength="{{ $field['max'] ?? 2000 }}" class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-green-600 focus:ring-green-600 {{ $locale === 'ar' ? 'font-arabic text-right' : '' }}">{{ old("content.{$sectionKey}.{$fieldKey}.{$locale}", data_get($block->content, "{$fieldKey}.{$locale}")) }}</textarea>
                                @else
                                    <input name="content[{{ $sectionKey }}][{{ $fieldKey }}][{{ $locale }}]" value="{{ old("content.{$sectionKey}.{$fieldKey}.{$locale}", data_get($block->content, "{$fieldKey}.{$locale}")) }}" maxlength="{{ $field['max'] ?? 255 }}" class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-green-600 focus:ring-green-600 {{ $locale === 'ar' ? 'font-arabic text-right' : '' }}">
                                @endif
                            </label>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach

    <div class="sticky bottom-4 z-20 flex items-center justify-between rounded-2xl border border-gray-200 bg-white/95 px-5 py-4 shadow-xl backdrop-blur">
        <p class="text-sm text-gray-500">Changes are revisioned and become public only when published.</p>
        <button class="rounded-xl bg-green-700 px-6 py-3 text-sm font-bold text-white hover:bg-green-800">Save page content</button>
    </div>
</form>
@endsection
