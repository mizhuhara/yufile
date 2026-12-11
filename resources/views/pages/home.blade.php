@extends('layouts.app')

@section('title', 'Beranda - Studio Pengolah File Online')
@section('meta_description', 'YUFILE — Studio pengolah file online berbasis browser untuk PDF, gambar, dokumen Office, dan arsip ZIP.')

@section('content')
@php
    $stageTools = [
        [
            'id' => 'pdf',
            'name' => 'PDF Engine',
            'subtitle' => 'Gabungkan, pisahkan, kompres, putar, kunci, dan beri watermark pada dokumen PDF.',
            'badge' => 'PDF',
            'count' => '11 tools',
            'url' => route('tools.pdf.merge'),
            'cta' => 'Buka Merge PDF',
        ],
        [
            'id' => 'image',
            'name' => 'Image Studio',
            'subtitle' => 'Kompres, ubah ukuran, potong, putar, serta konversi JPG, PNG, dan WebP.',
            'badge' => 'Gambar',
            'count' => '9 tools',
            'url' => route('tools.image.compress'),
            'cta' => 'Buka Compress Image',
        ],
        [
            'id' => 'office',
            'name' => 'Office Converter',
            'subtitle' => 'Konversi Word, Excel, dan PowerPoint ke PDF, atau ekspor PDF ke gambar.',
            'badge' => 'Office',
            'count' => '4 tools',
            'url' => route('tools.office.word-to-pdf'),
            'cta' => 'Buka Word to PDF',
        ],
        [
            'id' => 'archive',
            'name' => 'Archive Vault',
            'subtitle' => 'Kemas banyak berkas menjadi satu paket ZIP atau ekstrak arsip secara instan.',
            'badge' => 'ZIP',
            'count' => '2 tools',
            'url' => route('tools.archive.zip-creator'),
            'cta' => 'Buka Create ZIP',
        ],
    ];

    $popularTools = [
        ['name' => 'Merge PDF', 'desc' => 'Gabungkan beberapa PDF menjadi satu dokumen terurut.', 'category' => 'pdf', 'route' => route('tools.pdf.merge')],
        ['name' => 'Compress PDF', 'desc' => 'Perkecil bobot file PDF dengan kualitas teks tetap tajam.', 'category' => 'pdf', 'route' => route('tools.pdf.compress')],
        ['name' => 'Split PDF', 'desc' => 'Ambil halaman tertentu dan pisahkan menjadi berkas baru.', 'category' => 'pdf', 'route' => route('tools.pdf.split')],
        ['name' => 'Compress Image', 'desc' => 'Optimalkan ukuran gambar JPG, PNG, dan WebP secara instan.', 'category' => 'image', 'route' => route('tools.image.compress')],
        ['name' => 'Resize Image', 'desc' => 'Ubah dimensi piksel gambar sesuai ukuran yang dibutuhkan.', 'category' => 'image', 'route' => route('tools.image.resize')],
        ['name' => 'Word to PDF', 'desc' => 'Konversi dokumen DOCX menjadi file PDF siap cetak.', 'category' => 'office', 'route' => route('tools.office.word-to-pdf')],
        ['name' => 'Excel to PDF', 'desc' => 'Ubah lembar kerja XLSX menjadi laporan PDF yang rapi.', 'category' => 'office', 'route' => route('tools.office.excel-to-pdf')],
        ['name' => 'Create ZIP', 'desc' => 'Kemas banyak berkas sekaligus ke dalam satu arsip ZIP.', 'category' => 'archive', 'route' => route('tools.archive.zip-creator')],
    ];
@endphp

<!-- Hero Section + Live Three.js WebGL 3D Stage -->
<section class="relative overflow-hidden border-b border-slate-200 dark:border-white/[0.08]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-22">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-12 items-center">
            <!-- Left Editorial Copy & Dropzone -->
            <div class="lg:col-span-6 space-y-7">
                <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.6rem] font-extrabold tracking-[-0.035em] leading-[1.04] text-slate-900 dark:text-white">
                    Olah PDF, gambar, dan dokumen dalam satu studio.
                </h1>

                <p class="text-base sm:text-lg text-slate-600 dark:text-slate-400 leading-relaxed max-w-xl">
                    Gabungkan PDF, kompres gambar, konversi file Office, hingga kemas arsip ZIP langsung dari browser Anda. Tersedia 26 tools aktif tanpa perlu instalasi.
                </p>

                <!-- Immediate Semantic Dropzone -->
                <div
                    id="upload-area"
                    x-data="uploadHandler()"
                    @dragover.prevent="dragOver = true"
                    @dragleave.prevent="dragOver = false"
                    @drop.prevent="handleDrop($event)"
                >
                    <input
                        type="file"
                        id="fileInput"
                        name="quick_file"
                        multiple
                        class="sr-only"
                        @change="handleFiles($event)"
                        accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar"
                    >
                    <label
                        for="fileInput"
                        :class="dragOver && 'drag-over'"
                        class="studio-card group flex items-center justify-between gap-4 rounded-2xl border-dashed border-2 border-slate-300 dark:border-white/15 hover:border-primary dark:hover:border-primary p-5 cursor-pointer transition-colors"
                    >
                        <div class="flex items-center gap-4 min-w-0">
                            <span class="emblem-3d w-11 h-11 rounded-xl bg-gradient-to-b from-indigo-500 to-indigo-700 border border-indigo-400/40 text-white flex items-center justify-center flex-shrink-0 transition-transform duration-200 group-hover:scale-105" aria-hidden="true">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 4v12m0-12l-4 4m4-4l4 4"/>
                                </svg>
                            </span>
                            <span class="min-w-0">
                                <span class="block text-sm font-semibold text-slate-900 dark:text-white truncate">
                                    Tarik file ke sini atau klik untuk memilih
                                </span>
                                <span class="block text-xs text-slate-500 dark:text-slate-400 mt-0.5 truncate">
                                    Otomatis membuka tool yang sesuai (PDF, Gambar, Office, ZIP hingga 100&nbsp;MB)
                                </span>
                            </span>
                        </div>
                        <span class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-lg bg-slate-900 dark:bg-white text-white dark:text-slate-900 text-xs font-semibold flex-shrink-0 group-hover:bg-primary dark:group-hover:bg-primary dark:group-hover:text-white transition-colors">
                            Pilih File
                        </span>
                    </label>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ route('tools') }}" class="inline-flex items-center px-5 py-3 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-600 transition-colors">
                        Jelajahi 26 Tools
                    </a>
                    <a href="#tools-populer" class="inline-flex items-center px-4 py-3 rounded-xl border border-slate-200 dark:border-white/10 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/[0.05] transition-colors">
                        Lihat Tools Populer
                    </a>
                </div>
            </div>

            <!-- Right Column: Live Interactive Three.js WebGL 3D Stage -->
            <div class="lg:col-span-6" id="studio-3d" x-data="threeHeroStage(@js($stageTools))">
                <div class="studio-stage rounded-3xl p-5 sm:p-6">
                    <!-- Top Controls -->
                    <div class="flex items-center justify-between gap-3 mb-2">
                        <div class="flex items-center gap-2 text-xs">
                            <span class="font-display font-bold text-slate-900 dark:text-white text-sm" x-text="activeTool.name"></span>
                            <span class="text-slate-500 dark:text-slate-400 tabular-nums" x-text="activeTool.count"></span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button
                                type="button"
                                @click="toggleAutoRotate()"
                                class="px-2.5 py-1.5 rounded-lg text-xs font-medium border transition-colors cursor-pointer"
                                :class="autoRotate
                                    ? 'border-primary/40 bg-primary/15 text-indigo-600 dark:text-indigo-300'
                                    : 'border-slate-200 dark:border-white/10 bg-white dark:bg-white/[0.04] text-slate-600 dark:text-slate-400'"
                                x-text="autoRotate ? 'Jeda Putaran' : 'Putar 3D'"
                            ></button>
                            <button
                                type="button"
                                @click="resetView()"
                                class="px-2.5 py-1.5 rounded-lg text-xs font-medium border border-slate-200 dark:border-white/10 bg-white dark:bg-white/[0.04] text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors cursor-pointer"
                            >
                                Reset
                            </button>
                        </div>
                    </div>

                    <!-- Three.js WebGL Canvas Container -->
                    <div
                        tabindex="0"
                        role="region"
                        aria-label="Objek 3D interaktif modul tool. Seret dengan mouse atau tekan tombol panah untuk memutar."
                        @keydown="onKeyDown($event)"
                        class="relative h-[320px] sm:h-[360px] w-full rounded-2xl overflow-hidden cursor-grab active:cursor-grabbing select-none"
                    >
                        <div x-ref="canvasHost" class="w-full h-full"></div>
                        <p class="absolute bottom-2 left-1/2 -translate-x-1/2 text-[11px] text-slate-500 dark:text-slate-400 pointer-events-none whitespace-nowrap">
                            Seret objek untuk memutar 360°
                        </p>
                    </div>

                    <!-- Bottom Module Switcher + CTA -->
                    <div class="mt-4 pt-4 border-t border-slate-200/80 dark:border-white/[0.08] space-y-4">
                        <div class="grid grid-cols-4 gap-2" role="tablist" aria-label="Pilih modul 3D">
                            <template x-for="(item, idx) in tools" :key="item.id">
                                <button
                                    type="button"
                                    role="tab"
                                    :aria-selected="(activeIndex === idx).toString()"
                                    @click="selectTool(idx)"
                                    class="py-2 px-2 rounded-xl text-xs font-semibold transition-colors border cursor-pointer"
                                    :class="activeIndex === idx
                                        ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 border-transparent'
                                        : 'bg-white/70 dark:bg-white/[0.04] text-slate-600 dark:text-slate-300 border-slate-200 dark:border-white/[0.08] hover:border-slate-300 dark:hover:border-white/20'"
                                    x-text="item.badge"
                                ></button>
                            </template>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400" x-text="activeTool.subtitle"></p>
                            <a
                                :href="activeTool.url"
                                class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-primary text-white text-xs font-semibold hover:bg-primary-600 transition-colors flex-shrink-0"
                                x-text="activeTool.cta"
                            ></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Popular Tools Bento Grid -->
<section id="tools-populer" class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white">
                    Tools Paling Sering Digunakan
                </h2>
                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 mt-2 max-w-2xl">
                    Akses cepat untuk pengolahan PDF, optimasi gambar, konversi dokumen Office, dan arsip ZIP.
                </p>
            </div>
            <a href="{{ route('tools') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">
                <span>Buka seluruh 26 tools</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($popularTools as $tool)
                <a
                    href="{{ $tool['route'] }}"
                    class="studio-card group flex flex-col justify-between rounded-2xl p-6 hover:border-indigo-500/50 dark:hover:border-indigo-400/50 transition-colors"
                >
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <x-tool-3d-badge :category="$tool['category']" size="md" />
                            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-500 dark:group-hover:text-indigo-400 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                        <h3 class="font-display text-base font-bold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                            {{ $tool['name'] }}
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1.5 leading-relaxed">
                            {{ $tool['desc'] }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section id="faq" class="py-16 lg:py-24 border-t border-slate-200 dark:border-white/[0.08]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10" x-data="{ openFaq: 1 }">
            <div class="lg:col-span-4 space-y-2.5">
                <h2 class="font-display text-3xl font-bold text-slate-900 dark:text-white">
                    Pertanyaan Umum
                </h2>
                <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                    Detail singkat mengenai batas ukuran berkas, privasi, dan format yang didukung.
                </p>
            </div>

            <div class="lg:col-span-8 divide-y divide-slate-200 dark:divide-white/[0.08] border-y border-slate-200 dark:border-white/[0.08]">
                @foreach ([
                    [1, 'Apakah seluruh tools YUFILE gratis digunakan?', 'Ya. Seluruh 26 tool untuk PDF, gambar, dokumen Office, dan arsip ZIP dapat dipakai langsung di browser tanpa biaya.'],
                    [2, 'Apakah saya harus membuat akun terlebih dahulu?', 'Tidak. Anda dapat langsung memproses berkas sebagai tamu. Akun hanya dibutuhkan untuk menyimpan riwayat proses dan favorit.'],
                    [3, 'Bagaimana keamanan dokumen yang saya unggah?', 'Berkas diproses secara terisolasi dan dihapus otomatis setelah sesi selesai agar privasi dokumen Anda tetap terjaga.'],
                    [4, 'Format apa saja yang didukung?', 'PDF, JPG, JPEG, PNG, GIF, WebP, DOC, DOCX, XLS, XLSX, PPT, PPTX, dan ZIP hingga 100 MB per file.'],
                ] as [$id, $q, $a])
                    <div>
                        <button
                            type="button"
                            @click="openFaq = openFaq === {{ $id }} ? null : {{ $id }}"
                            :aria-expanded="(openFaq === {{ $id }}).toString()"
                            class="w-full py-5 flex items-center justify-between gap-4 text-left text-sm sm:text-base font-semibold text-slate-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors cursor-pointer"
                        >
                            <span>{{ $q }}</span>
                            <svg class="w-4 h-4 text-slate-500 transition-transform duration-150 flex-shrink-0" :class="openFaq === {{ $id }} ? 'rotate-180 text-indigo-500' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="openFaq === {{ $id }}" x-transition style="display: none;" class="pb-5 text-sm text-slate-600 dark:text-slate-400 leading-relaxed max-w-2xl">
                            {{ $a }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<script>
function uploadHandler() {
    return {
        dragOver: false,
        files: [],

        handleFiles(event) {
            const newFiles = Array.from(event.target.files || event.dataTransfer.files || []);
            if (!newFiles.length) return;
            this.files = newFiles;
            this.uploadFiles();
        },

        handleDrop(event) {
            this.dragOver = false;
            this.handleFiles(event);
        },

        uploadFiles() {
            if (this.files.length === 0) return;

            const file = this.files[0];
            if (window.showToast) {
                showToast('File terdeteksi', `${file.name} diarahkan ke tool yang sesuai`, 'success');
            }

            const ext = file.name.split('.').pop().toLowerCase();
            const toolMap = {
                'pdf': '{{ route("tools.pdf.merge") }}',
                'jpg': '{{ route("tools.image.compress") }}',
                'jpeg': '{{ route("tools.image.compress") }}',
                'png': '{{ route("tools.image.compress") }}',
                'gif': '{{ route("tools.image.compress") }}',
                'webp': '{{ route("tools.image.compress") }}',
                'doc': '{{ route("tools.office.word-to-pdf") }}',
                'docx': '{{ route("tools.office.word-to-pdf") }}',
                'xls': '{{ route("tools.office.excel-to-pdf") }}',
                'xlsx': '{{ route("tools.office.excel-to-pdf") }}',
                'ppt': '{{ route("tools.office.powerpoint-to-pdf") }}',
                'pptx': '{{ route("tools.office.powerpoint-to-pdf") }}',
                'zip': '{{ route("tools.archive.zip-extractor") }}',
                'rar': '{{ route("tools.archive.zip-extractor") }}'
            };

            const url = toolMap[ext] || '{{ route("tools") }}';
            window.location.href = url;
        }
    };
}
</script>
@endsection
