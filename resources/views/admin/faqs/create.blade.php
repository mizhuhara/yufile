@extends('admin.layouts.admin')

@section('admin_content')
<div class="flex items-center gap-4 mb-8">
    <a href="{{ route('admin.faqs.index') }}" class="p-2 rounded-xl bg-gray-100 dark:bg-dark-300 text-gray-600 dark:text-gray-300 hover:bg-gray-200 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Tambah FAQ</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Tambahkan pertanyaan dan jawaban baru</p>
    </div>
</div>

<div class="max-w-2xl">
    <form action="{{ route('admin.faqs.store') }}" method="POST" class="space-y-6 bg-white dark:bg-dark-200 rounded-2xl border border-gray-200 dark:border-dark-300 p-8 shadow-sm">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Pertanyaan <span class="text-red-500">*</span></label>
            <input type="text" name="question" value="{{ old('question') }}" required
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-dark-400 bg-white dark:bg-dark-300 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('question') border-red-400 @enderror"
                   placeholder="Masukkan pertanyaan...">
            @error('question') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Jawaban <span class="text-red-500">*</span></label>
            <textarea name="answer" rows="5" required
                      class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-dark-400 bg-white dark:bg-dark-300 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition resize-none @error('answer') border-red-400 @enderror"
                      placeholder="Masukkan jawaban...">{{ old('answer') }}</textarea>
            @error('answer') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                <input type="text" name="category" value="{{ old('category', 'general') }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-dark-400 bg-white dark:bg-dark-300 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                       placeholder="e.g. general, billing...">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1.5">Urutan</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-dark-400 bg-white dark:bg-dark-300 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition">
            </div>
        </div>

        <div class="flex items-center gap-3">
            <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}
                   class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
            <label for="is_active" class="text-sm font-medium text-gray-700 dark:text-gray-300">Tampilkan (Aktif)</label>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-xl font-semibold text-sm hover:bg-blue-700 transition">
                Simpan FAQ
            </button>
            <a href="{{ route('admin.faqs.index') }}" class="px-6 py-2.5 bg-gray-100 dark:bg-dark-300 text-gray-700 dark:text-gray-300 rounded-xl font-semibold text-sm hover:bg-gray-200 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
