@extends('admin.layouts.app')

@section('title', 'Enquiry from '.$message->name)
@section('page-title', 'Contact enquiry')

@section('content')
<div class="mb-5"><a href="{{ route('admin.messages.index') }}" class="text-sm font-semibold text-green-800">← Back to enquiries</a></div>
<div class="grid gap-6 lg:grid-cols-[minmax(0,2fr)_minmax(280px,1fr)]">
    <article class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-gray-100 pb-5">
            <div><h2 class="text-xl font-bold text-gray-900">{{ $message->subject ?: 'General enquiry' }}</h2><p class="mt-1 text-sm text-gray-500">{{ $message->created_at->format('d M Y, H:i') }} · {{ strtoupper($message->locale ?: '—') }}</p></div>
            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold uppercase text-green-800">{{ str_replace('_', ' ', $message->status) }}</span>
        </div>
        <dl class="mt-5 grid gap-4 text-sm sm:grid-cols-2">
            <div><dt class="text-gray-500">Sender</dt><dd class="font-semibold text-gray-900">{{ $message->name }}</dd></div>
            <div><dt class="text-gray-500">Email</dt><dd><a class="font-semibold text-green-800" href="mailto:{{ $message->email }}">{{ $message->email }}</a></dd></div>
            <div><dt class="text-gray-500">Phone</dt><dd>{{ $message->phone ?: '—' }}</dd></div>
            <div><dt class="text-gray-500">Organization</dt><dd>{{ $message->company_name ?: '—' }}</dd></div>
        </dl>
        <div class="mt-6 rounded-lg bg-stone-50 p-5 whitespace-pre-wrap leading-7 text-gray-800">{{ $message->message }}</div>
        <details class="mt-5 text-xs text-gray-500"><summary class="cursor-pointer font-semibold">Security metadata</summary><div class="mt-2 break-all">IP: {{ $message->ip_address ?: '—' }}<br>User agent: {{ $message->user_agent ?: '—' }}</div></details>
    </article>
    <aside class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-gray-900">Workflow</h2>
        <form action="{{ route('admin.messages.update', $message) }}" method="POST" class="mt-5 space-y-4">
            @csrf @method('PUT')
            <div><label for="status" class="mb-1 block text-sm font-medium">Status</label><select id="status" name="status" class="block w-full rounded-lg border-gray-300">@foreach(['new' => 'New', 'read' => 'Read', 'in_progress' => 'In progress', 'resolved' => 'Resolved', 'archived' => 'Archived'] as $value => $label)<option value="{{ $value }}" {{ old('status', $message->status) === $value ? 'selected' : '' }}>{{ $label }}</option>@endforeach</select></div>
            <div><label for="assigned_to" class="mb-1 block text-sm font-medium">Assign to</label><select id="assigned_to" name="assigned_to" class="block w-full rounded-lg border-gray-300"><option value="">Unassigned</option>@foreach($users as $user)<option value="{{ $user->id }}" {{ (string) old('assigned_to', $message->assigned_to) === (string) $user->id ? 'selected' : '' }}>{{ $user->name }}</option>@endforeach</select></div>
            <div><label for="internal_note" class="mb-1 block text-sm font-medium">Internal note</label><textarea id="internal_note" name="internal_note" rows="7" class="block w-full rounded-lg border-gray-300" placeholder="Only Control Room users can see this note.">{{ old('internal_note', $message->internal_note) }}</textarea></div>
            <button class="w-full rounded-lg bg-green-800 px-4 py-2.5 text-sm font-semibold text-white">Save workflow</button>
        </form>
    </aside>
</div>
@endsection
