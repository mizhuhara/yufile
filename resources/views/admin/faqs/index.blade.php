@extends('admin.layouts.admin')

@section('admin_content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">FAQs</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kelola pertanyaan yang sering diajukan</p>
    </div>
    <a href="{{ route('admin.faqs.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-xl font-semibold text-sm hover:bg-blue-700 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah FAQ
    </a>
</div>

<div class="bg-white dark:bg-dark-200 rounded-2xl border border-gray-200 dark:border-dark-300 overflow-hidden shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-dark-300">
            <tr>
                <th class="text-left px-6 py-3 text-gray-500 dark:text-gray-400 font-semibold">#</th>
                <th class="text-left px-6 py-3 text-gray-500 dark:text-gray-400 font-semibold">Pertanyaan</th>
                <th class="text-left px-6 py-3 text-gray-500 dark:text-gray-400 font-semibold">Kategori</th>
                <th class="text-left px-6 py-3 text-gray-500 dark:text-gray-400 font-semibold">Urutan</th>
                <th class="text-left px-6 py-3 text-gray-500 dark:text-gray-400 font-semibold">Status</th>
                <th class="text-right px-6 py-3 text-gray-500 dark:text-gray-400 font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-dark-300">
            @forelse ($faqs as $faq)
                <tr class="hover:bg-gray-50 dark:hover:bg-dark-300 transition">
                    <td class="px-6 py-4 text-gray-500 dark:text-gray-400">{{ $faq->id }}</td>
                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white max-w-sm">
                        <p class="truncate">{{ $faq->question }}</p>
                        <p class="text-xs text-gray-400 mt-0.5 truncate">{{ Str::limit($faq->answer, 60) }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300">
                            {{ $faq->category }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600 dark:text-gray-300">{{ $faq->sort_order }}</td>
                    <td class="px-6 py-4">
                        @if ($faq->is_active)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span> Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-dark-400 text-gray-500">
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400 inline-block"></span> Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.faqs.edit', $faq) }}"
                               class="px-3 py-1.5 text-xs font-medium bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 rounded-lg hover:bg-blue-100 transition">
                                Edit
                            </a>
                            <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" onsubmit="return confirm('Hapus FAQ ini?')">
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
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400 dark:text-gray-500">
                        <div class="text-4xl mb-2">❓</div>
                        <p>Belum ada FAQ. Silakan tambahkan yang pertama.</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($faqs->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 dark:border-dark-300">
            {{ $faqs->links() }}
        </div>
    @endif
</div>
@endsection
