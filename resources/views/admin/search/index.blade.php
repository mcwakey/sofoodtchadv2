@extends('admin.layouts.app')
@section('title','Search')
@section('page-header')<div><p class="text-xs font-bold uppercase tracking-[.18em] text-green-700">Control Room</p><h1 class="mt-1 text-2xl font-bold">Search</h1></div>@endsection
@section('content')
<form class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm"><label class="block text-sm font-bold text-gray-700">Find products, articles, partners or enquiries</label><div class="mt-2 flex gap-2"><input name="q" value="{{ $term }}" autofocus minlength="2" class="min-w-0 flex-1 rounded-xl border-gray-300" placeholder="Type at least two characters"><button class="rounded-xl bg-green-700 px-5 font-bold text-white">Search</button></div></form>
<div class="mt-6 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"><div class="divide-y divide-gray-100">@forelse($results as $result)<a href="{{ $result['url'] }}" class="flex items-center justify-between gap-4 px-5 py-4 hover:bg-gray-50"><div><span class="text-xs font-bold uppercase tracking-wider text-green-700">{{ $result['type'] }}</span><p class="mt-1 font-semibold text-gray-900">{{ $result['title'] }}</p></div><span>→</span></a>@empty<div class="p-10 text-center text-sm text-gray-500">{{ $term ? 'No matching content.' : 'Enter a search term.' }}</div>@endforelse</div></div>
@endsection
