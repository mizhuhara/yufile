@extends('layouts.app')

@section('title', 'Semua Tools')
@section('meta_description', 'Jelajahi 26 tools pengolah file YUFILE untuk PDF, gambar, dokumen Office, dan arsip ZIP.')

@section('content')
@php
    $allTools = [
        // PDF (11)
        ['name' => 'Merge PDF', 'desc' => 'Gabungkan beberapa file PDF menjadi satu dokumen.', 'category' => 'pdf', 'route' => route('tools.pdf.merge')],
        ['name' => 'Split PDF', 'desc' => 'Pisahkan halaman tertentu dari dokumen PDF.', 'category' => 'pdf', 'route' => route('tools.pdf.split')],
        ['name' => 'Compress PDF', 'desc' => 'Perkecil ukuran file PDF agar ringan dibagikan.', 'category' => 'pdf', 'route' => route('tools.pdf.compress')],
        ['name' => 'Rotate PDF', 'desc' => 'Putar orientasi halaman PDF 90°, 180°, atau 270°.', 'category' => 'pdf', 'route' => route('tools.pdf.rotate')],
        ['name' => 'Unlock PDF', 'desc' => 'Hapus proteksi kata sandi dari file PDF.', 'category' => 'pdf', 'route' => route('tools.pdf.unlock')],
        ['name' => 'Protect PDF', 'desc' => 'Kunci dokumen PDF dengan enkripsi kata sandi.', 'category' => 'pdf', 'route' => route('tools.pdf.protect')],
        ['name' => 'Watermark PDF', 'desc' => 'Tambahkan teks watermark ke setiap halaman PDF.', 'category' => 'pdf', 'route' => route('tools.pdf.watermark')],
        ['name' => 'Remove Pages', 'desc' => 'Hapus halaman yang tidak diperlukan dari PDF.', 'category' => 'pdf', 'route' => route('tools.pdf.remove-pages')],
        ['name' => 'Extract Pages', 'desc' => 'Ambil halaman pilihan menjadi file PDF baru.', 'category' => 'pdf', 'route' => route('tools.pdf.extract-pages')],
        ['name' => 'Page Number', 'desc' => 'Tambahkan penomoran halaman otomatis pada PDF.', 'category' => 'pdf', 'route' => route('tools.pdf.page-number')],
        ['name' => 'Organize PDF', 'desc' => 'Susun ulang urutan halaman dokumen PDF Anda.', 'category' => 'pdf', 'route' => route('tools.pdf.organize')],

        // Image (9)
        ['name' => 'Compress Image', 'desc' => 'Perkecil ukuran gambar tanpa merusak tampilan.', 'category' => 'image', 'route' => route('tools.image.compress')],
        ['name' => 'Resize Image', 'desc' => 'Ubah lebar dan tinggi piksel gambar secara presisi.', 'category' => 'image', 'route' => route('tools.image.resize')],
        ['name' => 'Crop Image', 'desc' => 'Potong area tertentu pada gambar sesuai rasio.', 'category' => 'image', 'route' => route('tools.image.crop')],
        ['name' => 'Rotate Image', 'desc' => 'Putar sudut gambar ke arah yang diinginkan.', 'category' => 'image', 'route' => route('tools.image.rotate')],
        ['name' => 'JPG to PNG', 'desc' => 'Konversi gambar JPG ke format PNG lossless.', 'category' => 'image', 'route' => route('tools.image.jpg-to-png')],
        ['name' => 'PNG to JPG', 'desc' => 'Konversi gambar PNG ke format JPG lebih ringan.', 'category' => 'image', 'route' => route('tools.image.png-to-jpg')],
        ['name' => 'WebP to JPG', 'desc' => 'Ubah gambar WebP modern ke format JPG universal.', 'category' => 'image', 'route' => route('tools.image.webp-to-jpg')],
        ['name' => 'JPG to WebP', 'desc' => 'Konversi JPG ke WebP agar halaman web lebih cepat.', 'category' => 'image', 'route' => route('tools.image.jpg-to-webp')],
        ['name' => 'PNG to WebP', 'desc' => 'Konversi PNG ke WebP dengan ukuran jauh lebih kecil.', 'category' => 'image', 'route' => route('tools.image.png-to-webp')],

        // Office (4)
        ['name' => 'Word to PDF', 'desc' => 'Konversi dokumen Microsoft Word (DOCX) ke PDF.', 'category' => 'office', 'route' => route('tools.office.word-to-pdf')],
        ['name' => 'Excel to PDF', 'desc' => 'Ubah spreadsheet Excel (XLSX) menjadi PDF rapi.', 'category' => 'office', 'route' => route('tools.office.excel-to-pdf')],
        ['name' => 'PowerPoint to PDF', 'desc' => 'Ekspor slide presentasi PPTX ke format PDF.', 'category' => 'office', 'route' => route('tools.office.powerpoint-to-pdf')],
        ['name' => 'PDF to Image', 'desc' => 'Render halaman dokumen PDF menjadi file gambar.', 'category' => 'office', 'route' => route('tools.office.pdf-to-image')],

        // Archive (2)
        ['name' => 'Create ZIP', 'desc' => 'Kemas banyak file sekaligus menjadi satu arsip ZIP.', 'category' => 'archive', 'route' => route('tools.archive.zip-creator')],
        ['name' => 'Extract ZIP', 'desc' => 'Bongkar isi file arsip ZIP secara instan.', 'category' => 'archive', 'route' => route('tools.archive.zip-extractor')],
    ];

    $initialCategory = request('category', 'all');
    if (!in_array($initialCategory, ['all', 'pdf', 'image', 'office', 'archive'], true)) {
        $initialCategory = 'all';
    }
@endphp

<section
    class="py-12 lg:py-16 min-h-screen"
    x-data="{
        search: '',
        category: @js($initialCategory),
        setCategory(cat) {
            this.category = cat;
            const url = new URL(window.location.href);
            if (cat === 'all') {
                url.searchParams.delete('category');
            } else {
                url.searchParams.set('category', cat);
            }
            window.history.replaceState({}, '', url);
        },
        matches(name, desc, cat) {
            const catOk = this.category === 'all' || this.category === cat;
            const q = this.search.trim().toLowerCase();
            if (!q) return catOk;
            return catOk && (name.toLowerCase().includes(q) || desc.toLowerCase().includes(q) || cat.includes(q));
        },
        visibleCount() {
            const q = this.search.trim().toLowerCase();
            return @js($allTools).filter(t => {
                const catOk = this.category === 'all' || this.category === t.category;
                if (!q) return catOk;
                return catOk && (t.name.toLowerCase().includes(q) || t.desc.toLowerCase().includes(q) || t.category.includes(q));
            }).length;
        }
    }"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white">
                    Semua Tools YUFILE
                </h1>
                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 mt-1.5">
                    Pilih tool untuk memulai pemrosesan dokumen, gambar, Office, atau arsip ZIP.
                </p>
            </div>
            <p class="text-sm text-slate-500 dark:text-slate-400 tabular-nums" aria-live="polite">
                Menampilkan <strong class="text-slate-900 dark:text-white" x-text="visibleCount()">26</strong> dari 26 tools
            </p>
        </div>

        <!-- Search & Filter -->
        <div class="studio-card mb-10 p-3 rounded-2xl flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <label for="tool-search" class="sr-only">Cari tool</label>
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
                <input
                    id="tool-search"
                    name="q"
                    type="search"
                    autocomplete="off"
                    x-model="search"
                    placeholder="Cari tool, misalnya merge, compress, webp, word, atau zip…"
                    class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl bg-slate-100/80 dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08] text-slate-900 dark:text-white placeholder-slate-400 focus:border-primary transition-colors"
                >
            </div>

            <div class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Filter kategori tool">
                @foreach ([
                    ['all', 'Semua', 26],
                    ['pdf', 'PDF', 11],
                    ['image', 'Gambar', 9],
                    ['office', 'Office', 4],
                    ['archive', 'Arsip', 2],
                ] as [$key, $label, $count])
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="(category === '{{ $key }}').toString()"
                        @click="setCategory('{{ $key }}')"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-colors border cursor-pointer"
                        :class="category === '{{ $key }}'
                            ? 'bg-primary text-white border-primary'
                            : 'bg-slate-100/80 dark:bg-white/[0.04] text-slate-600 dark:text-slate-300 border-slate-200 dark:border-white/[0.08] hover:border-slate-300 dark:hover:border-white/20'"
                    >
                        <span>{{ $label }}</span>
                        <span class="tabular-nums opacity-75">{{ $count }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Tool Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($allTools as $tool)
                <a
                    href="{{ $tool['route'] }}"
                    x-show="matches(@js($tool['name']), @js($tool['desc']), @js($tool['category']))"
                    class="studio-card group flex items-center gap-4 rounded-2xl hover:border-indigo-500/50 dark:hover:border-indigo-400/50 p-5 transition-colors"
                >
                    <x-tool-3d-badge :category="$tool['category']" size="md" />
                    <div class="min-w-0 flex-1">
                        <h2 class="font-display text-base font-bold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors truncate">
                            {{ $tool['name'] }}
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1 line-clamp-2 leading-relaxed">
                            {{ $tool['desc'] }}
                        </p>
                    </div>
                    <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-500 dark:group-hover:text-indigo-400 group-hover:translate-x-0.5 transition-transform flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @endforeach
        </div>

        <!-- Empty State -->
        <div
            x-show="visibleCount() === 0"
            style="display: none;"
            class="studio-card text-center py-16 rounded-2xl"
        >
            <p class="font-display text-lg font-bold text-slate-900 dark:text-white">Tool tidak ditemukan</p>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Ubah kata kunci pencarian atau tampilkan semua kategori.</p>
            <button
                type="button"
                @click="search = ''; setCategory('all')"
                class="mt-4 px-4 py-2.5 rounded-xl bg-primary text-white text-xs font-semibold hover:bg-primary-600 transition-colors cursor-pointer"
            >
                Tampilkan Semua Tools
            </button>
        </div>
    </div>
</section>
@endsection
