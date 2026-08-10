@extends('admin.layouts.app')
@section('title', 'Translate '.$title)
@section('page-title', 'Translations')
@section('page-header')<div><a href="{{ route('admin.translations.index') }}" class="text-sm font-semibold text-green-800">← Translation overview</a><h1 class="mt-2 text-2xl font-bold text-gray-900">{{ $title }}</h1><p class="mt-1 text-sm text-gray-500">Translation-only editing. Publication status and design settings remain unchanged.</p></div>@endsection
@section('content')
<form method="POST" action="{{ route('admin.translations.update', [$type, $record->id]) }}" x-data="{ locale: 'fr' }" class="space-y-5">@csrf @method('PUT')
    <div class="sticky top-16 z-20 flex items-center justify-between gap-4 rounded-xl border border-gray-200 bg-white p-3 shadow-sm"><div class="flex gap-2">@foreach(config('control-room.locales') as $locale => $label)<button type="button" @click="locale='{{ $locale }}'" :class="locale==='{{ $locale }}' ? 'bg-green-800 text-white' : 'bg-stone-100 text-gray-700'" class="rounded-lg px-4 py-2 text-sm font-bold">{{ strtoupper($locale) }} · {{ $label }}</button>@endforeach</div><button class="rounded-lg bg-green-800 px-5 py-2.5 text-sm font-bold text-white">Save translations</button></div>
    @foreach(config('control-room.locales') as $locale => $label)
        <section x-show="locale==='{{ $locale }}'" {{ $locale === 'ar' ? 'dir=rtl' : 'dir=ltr' }} class="space-y-4 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="font-bold text-gray-900">{{ $label }}</h2>
            @foreach($fields as $field)
                @php
                    $value = $record instanceof \App\Models\ContentBlock ? data_get($record->content, "{$field}.{$locale}") : $record->getTranslation($field, $locale, false);
                    $long = in_array($field, ['description','short_description','content','excerpt','meta_description','og_description'], true);
                @endphp
                <label class="block"><span class="mb-1 block text-sm font-semibold">{{ str($field)->headline() }}</span>@if($long)<textarea name="translations[{{ $field }}][{{ $locale }}]" rows="{{ $field === 'content' ? 12 : 4 }}" class="block w-full rounded-lg border-gray-300 {{ $locale === 'ar' ? 'text-right' : '' }}" style="font-family:{{ $locale === 'ar' ? "'Noto Sans Arabic', sans-serif" : 'inherit' }}">{{ old("translations.{$field}.{$locale}", $value) }}</textarea>@else<input name="translations[{{ $field }}][{{ $locale }}]" value="{{ old("translations.{$field}.{$locale}", $value) }}" class="block w-full rounded-lg border-gray-300 {{ $locale === 'ar' ? 'text-right' : '' }}">@endif</label>
            @endforeach
        </section>
    @endforeach
</form>
@endsection
