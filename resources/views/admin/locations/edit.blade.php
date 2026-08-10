@extends('admin.layouts.app')
@section('title', 'Contact & Location')
@section('page-title', 'Contact & Location')
@section('page-header')
<div><p class="text-xs font-semibold uppercase tracking-[.18em] text-green-700">Website</p><h1 class="mt-1 text-2xl font-bold text-gray-950">Contact & Location</h1><p class="mt-1 text-sm text-gray-500">Set the map once coordinates are verified. Approximate status remains visibly labelled on the public site.</p></div>
@endsection
@section('content')
<form method="POST" action="{{ route('admin.location.update') }}" class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_minmax(360px,.8fr)]" data-warn-unsaved x-data="{ lat: {{ (float) $location->latitude }}, lng: {{ (float) $location->longitude }}, zoom: {{ $location->zoom }} }">
    @csrf @method('PUT')
    <div class="space-y-6">
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-gray-950">Location identity</h2>
            <div class="mt-5 space-y-5">
                @foreach(config('control-room.locales') as $locale => $label)
                    <div class="grid gap-4 md:grid-cols-2" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
                        <label class="block"><span class="text-sm font-semibold text-gray-700">Name · {{ strtoupper($locale) }}</span><input name="name[{{ $locale }}]" value="{{ old("name.{$locale}", $location->getTranslation('name', $locale, false)) }}" class="mt-1 w-full rounded-xl border-gray-300 {{ $locale === 'ar' ? 'text-right' : '' }}"></label>
                        <label class="block"><span class="text-sm font-semibold text-gray-700">Address · {{ strtoupper($locale) }}</span><input name="address[{{ $locale }}]" value="{{ old("address.{$locale}", $location->getTranslation('address', $locale, false)) }}" class="mt-1 w-full rounded-xl border-gray-300 {{ $locale === 'ar' ? 'text-right' : '' }}"></label>
                    </div>
                @endforeach
            </div>
        </section>
        <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-gray-950">Coordinates</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-3">
                <label><span class="text-sm font-semibold text-gray-700">Latitude</span><input name="latitude" x-model.number="lat" type="number" step="0.0000001" min="-90" max="90" class="mt-1 w-full rounded-xl border-gray-300"></label>
                <label><span class="text-sm font-semibold text-gray-700">Longitude</span><input name="longitude" x-model.number="lng" type="number" step="0.0000001" min="-180" max="180" class="mt-1 w-full rounded-xl border-gray-300"></label>
                <label><span class="text-sm font-semibold text-gray-700">Zoom</span><input name="zoom" x-model.number="zoom" type="number" min="3" max="19" class="mt-1 w-full rounded-xl border-gray-300"></label>
            </div>
            <div class="mt-5 flex flex-wrap gap-5">
                <label class="inline-flex items-center gap-2 text-sm font-semibold"><input type="checkbox" name="is_active" value="1" @checked($location->is_active) class="rounded text-green-700"> Display map</label>
                <label class="inline-flex items-center gap-2 text-sm font-semibold"><input type="checkbox" name="is_exact" value="1" @checked($location->is_exact) class="rounded text-green-700"> Coordinates are exact and verified</label>
            </div>
        </section>
    </div>
    <aside class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <iframe title="Map preview" class="h-80 w-full border-0" :src="`https://www.openstreetmap.org/export/embed.html?bbox=${lng-0.04}%2C${lat-0.04}%2C${lng+0.04}%2C${lat+0.04}&layer=mapnik&marker=${lat}%2C${lng}`"></iframe>
            <div class="border-t border-gray-200 p-4"><p class="font-semibold text-gray-900">Live OpenStreetMap preview</p><p class="mt-1 text-xs text-gray-500">The public map uses this same source.</p></div>
        </div>
        <button class="w-full rounded-xl bg-green-700 px-5 py-3 font-bold text-white hover:bg-green-800">Save location</button>
    </aside>
</form>
@endsection
