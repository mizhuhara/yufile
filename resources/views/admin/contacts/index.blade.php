@extends('admin.layouts.admin')

@section('admin_content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Pesan Masuk</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            @if ($unreadCount > 0)
                <span class="text-red-500 font-semibold">{{ $unreadCount }} belum dibaca</span>
            @else
                Semua pesan sudah dibaca
            @endif
        </p>
    </div>
</div>

<div class="bg-white dark:bg-dark-200 rounded-2xl border border-gray-200 dark:border-dark-300 overflow-hidden shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-dark-300">
            <tr>
                <th class="text-left px-6 py-3 text-gray-500 dark:text-gray-400 font-semibold">Pengirim</th>
                <th class="text-left px-6 py-3 text-gray-500 dark:text-gray-400 font-semibold">Subjek</th>
                <th class="text-left px-6 py-3 text-gray-500 dark:text-gray-400 font-semibold">Status</th>
                <th class="text-left px-6 py-3 text-gray-500 dark:text-gray-400 font-semibold">Tanggal</th>
                <th class="text-right px-6 py-3 text-gray-500 dark:text-gray-400 font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-dark-300">
            @forelse ($contacts as $contact)
                <tr class="hover:bg-gray-50 dark:hover:bg-dark-300 transition {{ $contact->isUnread() ? 'font-semibold' : '' }}">
                    <td class="px-6 py-4">
                        <p class="text-gray-900 dark:text-white">{{ $contact->name }}</p>
                        <p class="text-xs text-gray-400">{{ $contact->email }}</p>
                    </td>
                    <td class="px-6 py-4 text-gray-700 dark:text-gray-300 max-w-xs truncate">
                        {{ $contact->subject }}
                    </td>
                    <td class="px-6 py-4">
                        @if ($contact->status === 'unread')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 inline-block"></span> Belum Dibaca
                            </span>
                        @elseif ($contact->status === 'read')
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400">
                                Dibaca
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400">
                                Dibalas
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-500 dark:text-gray-400 text-xs">
                        {{ $contact->created_at->format('d M Y, H:i') }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.contacts.show', $contact) }}"
                               class="px-3 py-1.5 text-xs font-medium bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-100 transition">
                                Baca
                            </a>
                            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 text-xs font-medium bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 rounded-lg hover:bg-red-100 transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 dark:text-gray-500">
                        <div class="text-4xl mb-2">📭</div>
                        <p>Tidak ada pesan masuk.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @if ($contacts->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 dark:border-dark-300">
            {{ $contacts->links() }}
        </div>
    @endif
</div>
@endsection
