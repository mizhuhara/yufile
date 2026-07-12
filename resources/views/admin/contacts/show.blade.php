@extends('admin.layouts.admin')

@section('admin_content')
<div class="flex items-center gap-4 mb-8">
    <a href="{{ route('admin.contacts.index') }}" class="p-2 rounded-xl bg-gray-100 dark:bg-dark-300 text-gray-600 dark:text-gray-300 hover:bg-gray-200 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Detail Pesan</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Diterima {{ $contact->created_at->format('d M Y \p\u\k\u\l H:i') }}</p>
    </div>
</div>

<div class="max-w-2xl space-y-6">
    <div class="bg-white dark:bg-dark-200 rounded-2xl border border-gray-200 dark:border-dark-300 p-6 shadow-sm">
        <dl class="space-y-4">
            <div class="grid grid-cols-4 gap-4">
                <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400">Nama</dt>
                <dd class="col-span-3 text-sm text-gray-900 dark:text-white font-medium">{{ $contact->name }}</dd>
            </div>
            <div class="grid grid-cols-4 gap-4">
                <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400">Email</dt>
                <dd class="col-span-3 text-sm text-blue-600 dark:text-blue-400">
                    <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                </dd>
            </div>
            <div class="grid grid-cols-4 gap-4">
                <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400">Subjek</dt>
                <dd class="col-span-3 text-sm text-gray-900 dark:text-white">{{ $contact->subject }}</dd>
            </div>
            <div class="grid grid-cols-4 gap-4">
                <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400">Status</dt>
                <dd class="col-span-3">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium
                        {{ $contact->status === 'unread' ? 'bg-red-100 text-red-600' : ($contact->status === 'read' ? 'bg-blue-100 text-blue-600' : 'bg-green-100 text-green-600') }}">
                        {{ ucfirst($contact->status) }}
                    </span>
                </dd>
            </div>
            <div class="border-t border-gray-100 dark:border-dark-300 pt-4">
                <dt class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-2">Pesan</dt>
                <dd class="text-sm text-gray-900 dark:text-white leading-relaxed whitespace-pre-wrap">{{ $contact->message }}</dd>
            </div>
        </dl>
    </div>

    <div class="flex items-center gap-3">
        <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white rounded-xl font-semibold text-sm hover:bg-blue-700 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            Balas via Email
        </a>
        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 rounded-xl font-semibold text-sm hover:bg-red-100 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Hapus Pesan
            </button>
        </form>
    </div>
</div>
@endsection
