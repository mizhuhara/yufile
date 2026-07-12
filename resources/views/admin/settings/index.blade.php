@extends('admin.layouts.admin')

@section('admin_content')
<div class="mb-8">
    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Pengaturan Sistem</h1>
    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Kelola konfigurasi aplikasi YUFILE</p>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
    @csrf

    @forelse ($settings as $group => $groupSettings)
        <div class="bg-white dark:bg-dark-200 rounded-2xl border border-gray-200 dark:border-dark-300 p-6 shadow-sm">
            <h2 class="text-sm font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400 mb-5">
                {{ ucfirst($group) }}
            </h2>
            <div class="space-y-4">
                @foreach ($groupSettings as $setting)
                    <div class="grid grid-cols-3 gap-4 items-start">
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $setting->label ?? $setting->key }}</p>
                            @if ($setting->description)
                                <p class="text-xs text-gray-400 mt-0.5">{{ $setting->description }}</p>
                            @endif
                        </div>
                        <div class="col-span-2">
                            <input type="hidden" name="settings[{{ $loop->index }}][key]" value="{{ $setting->key }}">
                            @if ($setting->type === 'boolean')
                                <select name="settings[{{ $loop->index }}][value]"
                                        class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-dark-400 bg-white dark:bg-dark-300 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none">
                                    <option value="1" {{ $setting->value ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ !$setting->value ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                            @else
                                <input type="text" name="settings[{{ $loop->index }}][value]" value="{{ $setting->value }}"
                                       class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-dark-400 bg-white dark:bg-dark-300 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 outline-none transition">
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="bg-white dark:bg-dark-200 rounded-2xl border border-gray-200 dark:border-dark-300 p-12 text-center shadow-sm">
            <div class="text-4xl mb-3">⚙️</div>
            <p class="text-gray-500 dark:text-gray-400">Belum ada pengaturan yang terdaftar.</p>
            <p class="text-sm text-gray-400 mt-1">Gunakan <code class="bg-gray-100 dark:bg-dark-300 px-1 rounded">Setting::set('key', 'value')</code> untuk menambahkan.</p>
        </div>
    @endforelse

    @if ($settings->isNotEmpty())
        <div>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-xl font-semibold text-sm hover:bg-blue-700 transition">
                Simpan Semua Pengaturan
            </button>
        </div>
    @endif
</form>
@endsection
