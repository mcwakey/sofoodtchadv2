@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-header')
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"><div><p class="text-xs font-bold uppercase tracking-[.18em] text-green-700">SoFood Control Room</p><h1 class="mt-1 text-2xl font-bold text-gray-950">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ $user->name }}</h1><p class="mt-1 text-sm text-gray-500">Website status, publishing and enquiries in one place.</p></div><a href="{{ route('home') }}" target="_blank" class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-bold text-gray-700 hover:border-green-700 hover:text-green-700">View public website ↗</a></div>
@endsection
@section('content')
<div class="space-y-8">
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach([
            ['Website', app()->environment('production') ? 'Production' : ucfirst(app()->environment()), app()->environment('production') ? 'bg-green-50 text-green-800' : 'bg-amber-50 text-amber-800'],
            ['Latest content', $latestContentAt ? \Carbon\Carbon::parse($latestContentAt)->diffForHumans() : 'No content yet', 'bg-blue-50 text-blue-800'],
            ['Languages', 'FR · EN · AR / RTL', 'bg-violet-50 text-violet-800'],
            ['Sitemap', 'Live and dynamic', 'bg-emerald-50 text-emerald-800'],
        ] as [$label,$value,$tone])
            <article class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm"><p class="text-xs font-bold uppercase tracking-wider text-gray-400">{{ $label }}</p><p class="mt-3 inline-flex rounded-lg px-3 py-2 text-sm font-bold {{ $tone }}">{{ $value }}</p></article>
        @endforeach
    </section>

    <section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between"><div><h2 class="text-lg font-bold text-gray-950">Quick actions</h2><p class="text-sm text-gray-500">Go straight to the content you want to change.</p></div></div>
        <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['Edit homepage','admin.website.edit',['page'=>'homepage'],'homepage.manage'], ['Add product','admin.products.create',[],'products.manage'], ['Add article','admin.posts.create',[],'articles.manage'], ['Edit partners','admin.partners.index',[],'partners.manage'],
                ['Update contact','admin.settings.index',['group'=>'contact'],'settings.manage'], ['Update location','admin.location.edit',[],'settings.manage'], ['Review enquiries','admin.messages.index',[],'enquiries.manage'], ['Translation status','admin.translations.index',[],'translations.manage'],
            ] as [$label,$route,$parameters,$permission])
                @if($user->hasPermission($permission) && Route::has($route))<a href="{{ route($route, $parameters) }}" class="rounded-xl border border-gray-200 px-4 py-3 text-sm font-bold text-gray-700 hover:border-green-600 hover:bg-green-50 hover:text-green-800">{{ $label }} <span class="float-right">→</span></a>@endif
            @endforeach
        </div>
    </section>

    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([
            ['Published products',$stats['products_published'],'admin.products.index','products.manage'], ['Draft products',$stats['products_draft'],'admin.products.index','products.manage'],
            ['Published articles',$stats['articles_published'],'admin.posts.index','articles.manage'], ['Draft articles',$stats['articles_draft'],'admin.posts.index','articles.manage'],
            ['Active partners',$stats['partners_active'],'admin.partners.index','partners.manage'], ['New contacts',$stats['contact_new'],'admin.messages.index','enquiries.manage'],
            ['New B2B enquiries',$stats['distributor_new'],'admin.distributor-requests.index','enquiries.manage'], ['Pending translations','See report','admin.translations.index','translations.manage'],
        ] as [$label,$value,$route,$permission])
            @if($user->hasPermission($permission))<a href="{{ route($route) }}" class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-green-500"><p class="text-sm text-gray-500">{{ $label }}</p><p class="mt-2 text-3xl font-bold text-gray-950">{{ $value }}</p></a>@endif
        @endforeach
    </section>

    <section class="grid gap-6 xl:grid-cols-2">
        @if($user->hasPermission('activity.view'))<div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"><div class="border-b border-gray-200 px-5 py-4"><h2 class="font-bold text-gray-950">Recent activity</h2></div><div class="divide-y divide-gray-100">@forelse($recentActivity as $activity)<div class="px-5 py-4"><div class="flex items-start justify-between gap-4"><div><p class="text-sm font-semibold text-gray-800">{{ $activity->description }}</p><p class="mt-1 text-xs text-gray-500">{{ $activity->actor?->name ?? 'System' }} · {{ $activity->created_at->diffForHumans() }}</p></div><span class="rounded-full bg-gray-100 px-2 py-1 text-[11px] font-bold uppercase text-gray-500">{{ $activity->action }}</span></div></div>@empty<div class="p-8 text-center text-sm text-gray-500">Activity will appear as editors make changes.</div>@endforelse</div></div>@endif
        @if($user->hasPermission('enquiries.manage'))<div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm"><div class="flex items-center justify-between border-b border-gray-200 px-5 py-4"><h2 class="font-bold text-gray-950">Recent enquiries</h2><a href="{{ route('admin.messages.index') }}" class="text-sm font-bold text-green-700">Open inbox</a></div><div class="divide-y divide-gray-100">@forelse($recentEnquiries as $message)<a href="{{ route('admin.messages.show',$message) }}" class="block px-5 py-4 hover:bg-gray-50"><div class="flex justify-between gap-4"><div><p class="text-sm font-semibold text-gray-900">{{ $message->name }}</p><p class="mt-1 line-clamp-1 text-xs text-gray-500">{{ $message->subject }} — {{ $message->message }}</p></div><time class="shrink-0 text-xs text-gray-400">{{ $message->created_at->diffForHumans() }}</time></div></a>@empty<div class="p-8 text-center text-sm text-gray-500">No enquiries yet.</div>@endforelse</div></div>@endif
    </section>
</div>
@endsection
