@props([
    'title' => 'Tool',
    'description' => 'Proses berkas Anda secara cepat dan aman langsung dari browser.',
    'icon' => '📄',
    'category' => 'pdf',
    'tool' => '',
    'accept' => '.pdf',
    'multiple' => false,
    'maxSize' => 50,
    'options' => [],
])

@php
    $categoryLabels = [
        'pdf' => 'Dokumen PDF',
        'image' => 'Pengolah Gambar',
        'office' => 'Konversi Office',
        'archive' => 'Arsip ZIP',
    ];
    $categoryName = $categoryLabels[$category] ?? ucfirst($category);
@endphp

<section class="py-10 lg:py-16 min-h-[calc(100vh-4rem)]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav aria-label="Breadcrumb" class="mb-6 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
            <a href="{{ route('tools') }}" class="inline-flex items-center gap-1.5 font-medium hover:text-indigo-500 dark:hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Semua Tools
            </a>
            <a href="{{ route('tools', ['category' => $category]) }}" class="px-2.5 py-1 rounded-lg bg-white dark:bg-white/[0.04] border border-slate-200 dark:border-white/10 font-medium hover:border-primary transition-colors">
                {{ $categoryName }}
            </a>
        </nav>

        <!-- Main Tool Workspace (with live Three.js WebGL 3D active tool visualizer) -->
        <div
            x-data="fileProcessor({
                category: '{{ $category }}',
                tool: '{{ $tool }}',
                accept: '{{ $accept }}',
                multiple: {{ $multiple ? 'true' : 'false' }},
                maxSize: {{ $maxSize }},
            })"
            x-init="initOptions(@js($options)); initCanvas3D()"
            class="space-y-6"
        >
            <!-- Tool Header + Live Three.js 3D Object -->
            <div class="studio-stage rounded-3xl p-6 sm:p-8 flex flex-col sm:flex-row items-center gap-6">
                <div class="w-36 h-36 sm:w-40 sm:h-40 flex-shrink-0 cursor-grab active:cursor-grabbing" aria-hidden="true">
                    <div x-ref="toolCanvasHost" class="w-full h-full"></div>
                </div>
                <div class="text-center sm:text-left min-w-0">
                    <h1 class="font-display text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white mb-2">
                        {{ $title }}
                    </h1>
                    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 max-w-xl">
                        {{ $description }}
                    </p>
                </div>
            </div>

            <!-- 3-Step Sequence -->
            <ol class="studio-card grid grid-cols-3 gap-2 rounded-2xl p-2">
                <li class="flex items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-xs sm:text-sm font-semibold transition-colors" :class="step === 'upload' ? 'bg-primary text-white' : 'text-slate-500 dark:text-slate-400'">
                    <span class="tabular-nums">1.</span>
                    <span>Upload</span>
                </li>
                <li class="flex items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-xs sm:text-sm font-semibold transition-colors" :class="step === 'processing' ? 'bg-primary text-white' : 'text-slate-500 dark:text-slate-400'">
                    <span class="tabular-nums">2.</span>
                    <span>Proses</span>
                </li>
                <li class="flex items-center justify-center gap-2 rounded-xl px-3 py-2.5 text-xs sm:text-sm font-semibold transition-colors" :class="step === 'result' ? 'bg-emerald-600 text-white' : 'text-slate-500 dark:text-slate-400'">
                    <span class="tabular-nums">3.</span>
                    <span>Unduh</span>
                </li>
            </ol>

            <!-- Workspace Card -->
            <div class="studio-card p-6 sm:p-8 lg:p-10 rounded-2xl">
                <!-- Step 1: Upload & Options -->
                <div
                    x-show="step === 'upload'"
                    x-transition:enter="animate-slide-up"
                    class="space-y-6"
                >
                    <div
                        @dragover.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false"
                        @drop.prevent="handleDrop($event)"
                    >
                        <input
                            id="file-input"
                            name="files[]"
                            type="file"
                            class="sr-only"
                            accept="{{ $accept }}"
                            {{ $multiple ? 'multiple' : '' }}
                            @change="handleFiles($event.target.files)"
                        >
                        <label
                            for="file-input"
                            :class="{ 'drag-over !border-primary !bg-primary/10': isDragging }"
                            class="block border-2 border-dashed border-slate-300 dark:border-white/15 rounded-2xl p-8 sm:p-12 text-center hover:border-primary hover:bg-primary/[0.04] transition-colors cursor-pointer group"
                        >
                            <span class="emblem-3d w-14 h-14 rounded-2xl bg-gradient-to-b from-indigo-500 to-indigo-700 border border-indigo-400/40 text-white flex items-center justify-center mx-auto mb-4 transition-transform duration-200 group-hover:scale-105" aria-hidden="true">
                                <svg x-show="!isDragging" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                                <svg x-show="isDragging" style="display: none;" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"></path>
                                </svg>
                            </span>

                            <span class="block font-display text-lg font-bold text-slate-900 dark:text-white mb-1" x-text="isDragging ? 'Lepaskan file di sini' : (multiple ? 'Tarik beberapa file ke sini' : 'Tarik file ke sini')"></span>
                            <span class="block text-sm text-slate-500 dark:text-slate-400 mb-5">atau klik untuk memilih dari perangkat Anda</span>

                            <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold group-hover:bg-primary-600 transition-colors">
                                Pilih File{{ $multiple ? ' (Multi)' : '' }}
                            </span>

                            <span class="mt-5 flex flex-wrap items-center justify-center gap-2 text-xs text-slate-500 dark:text-slate-400">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-white/[0.05] border border-slate-200 dark:border-white/[0.08] tabular-nums">
                                    Maksimal {{ $maxSize }}&nbsp;MB
                                </span>
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-white/[0.05] border border-slate-200 dark:border-white/[0.08]" translate="no">
                                    {{ strtoupper(str_replace(',', ', ', $accept)) }}
                                </span>
                            </span>
                        </label>
                    </div>

                    <!-- Options Form -->
                    <div x-show="Object.keys(formOptions).length > 0" class="space-y-4 pt-6 border-t border-slate-200 dark:border-white/[0.08]">
                        <h2 class="font-display text-base font-bold text-slate-900 dark:text-white">Opsi Pemrosesan</h2>
                        <template x-for="(option, key) in formOptions" :key="key">
                            <div>
                                <template x-if="option.type === 'text'">
                                    <div>
                                        <label :for="'opt-' + key" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5" x-text="option.label"></label>
                                        <input
                                            :id="'opt-' + key"
                                            :name="key"
                                            type="text"
                                            autocomplete="off"
                                            x-model="formData[key]"
                                            class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-white/10 bg-slate-100/80 dark:bg-white/[0.04] text-slate-900 dark:text-white focus:border-primary transition-colors"
                                            :placeholder="option.placeholder || ''"
                                        >
                                    </div>
                                </template>

                                <template x-if="option.type === 'number'">
                                    <div>
                                        <label :for="'opt-' + key" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                            <span x-text="option.label"></span>
                                            <span class="text-slate-400 ml-1" x-show="option.suffix" x-text="option.suffix"></span>
                                        </label>
                                        <input
                                            :id="'opt-' + key"
                                            :name="key"
                                            type="number"
                                            inputmode="numeric"
                                            x-model.number="formData[key]"
                                            :min="option.min || ''"
                                            :max="option.max || ''"
                                            class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-white/10 bg-slate-100/80 dark:bg-white/[0.04] text-slate-900 dark:text-white focus:border-primary transition-colors tabular-nums"
                                        >
                                    </div>
                                </template>

                                <template x-if="option.type === 'range'">
                                    <div>
                                        <div class="flex justify-between items-center mb-1.5">
                                            <label :for="'opt-' + key" class="text-xs font-semibold text-slate-700 dark:text-slate-300" x-text="option.label"></label>
                                            <span class="text-xs font-semibold text-indigo-500 dark:text-indigo-400 tabular-nums" x-text="formData[key] + (option.suffix || '')"></span>
                                        </div>
                                        <input
                                            :id="'opt-' + key"
                                            :name="key"
                                            type="range"
                                            x-model.number="formData[key]"
                                            :min="option.min || 0"
                                            :max="option.max || 100"
                                            class="w-full accent-primary cursor-pointer"
                                        >
                                        <div class="flex justify-between text-xs text-slate-400 tabular-nums" x-show="option.min !== undefined">
                                            <span x-text="(option.min || 0) + (option.suffix || '')"></span>
                                            <span x-text="(option.max || 100) + (option.suffix || '')"></span>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="option.type === 'select'">
                                    <div>
                                        <label :for="'opt-' + key" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5" x-text="option.label"></label>
                                        <select
                                            :id="'opt-' + key"
                                            :name="key"
                                            x-model="formData[key]"
                                            class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-white/10 bg-slate-100/80 dark:bg-white/[0.04] text-slate-900 dark:text-white focus:border-primary transition-colors"
                                        >
                                            <template x-for="opt in (option.options || [])" :key="opt.value">
                                                <option :value="opt.value" x-text="opt.label"></option>
                                            </template>
                                        </select>
                                    </div>
                                </template>

                                <template x-if="option.type === 'checkbox'">
                                    <label class="inline-flex items-center gap-2.5 cursor-pointer py-1">
                                        <input
                                            :name="key"
                                            type="checkbox"
                                            x-model="formData[key]"
                                            class="w-4 h-4 rounded border-slate-300 dark:border-white/20 text-primary focus:ring-primary"
                                        >
                                        <span class="text-sm text-slate-700 dark:text-slate-300" x-text="option.label"></span>
                                    </label>
                                </template>

                                <template x-if="option.type === 'textarea'">
                                    <div>
                                        <label :for="'opt-' + key" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5" x-text="option.label"></label>
                                        <textarea
                                            :id="'opt-' + key"
                                            :name="key"
                                            x-model="formData[key]"
                                            class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-slate-200 dark:border-white/10 bg-slate-100/80 dark:bg-white/[0.04] text-slate-900 dark:text-white focus:border-primary transition-colors"
                                            :placeholder="option.placeholder || ''"
                                            rows="3"
                                        ></textarea>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>

                    <!-- Selected Files Preview -->
                    <template x-if="selectedFiles.length > 0">
                        <div class="pt-6 border-t border-slate-200 dark:border-white/[0.08]">
                            <h2 class="font-display text-base font-bold text-slate-900 dark:text-white mb-3 tabular-nums">
                                File Terpilih (<span class="text-indigo-500 dark:text-indigo-400" x-text="selectedFiles.length"></span>)
                            </h2>
                            <div class="space-y-2">
                                <template x-for="(file, idx) in selectedFiles" :key="idx">
                                    <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-slate-100/80 dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08]">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="w-8 h-8 rounded-lg bg-primary/15 text-indigo-500 dark:text-indigo-400 flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            </span>
                                            <div class="min-w-0">
                                                <p class="text-sm font-medium text-slate-900 dark:text-white truncate" x-text="file.name"></p>
                                                <p class="text-xs text-slate-500 dark:text-slate-400 tabular-nums" x-text="formatSize(file.size)"></p>
                                            </div>
                                        </div>
                                        <button
                                            type="button"
                                            class="w-9 h-9 rounded-lg flex items-center justify-center hover:bg-slate-200 dark:hover:bg-white/10 text-slate-400 hover:text-rose-500 transition-colors cursor-pointer flex-shrink-0"
                                            @click="removeFile(idx)"
                                            aria-label="Hapus file dari daftar"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Action Button -->
                    <div class="pt-2" x-show="selectedFiles.length > 0">
                        <button
                            type="button"
                            class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-600 transition-colors disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                            :disabled="isProcessing"
                            @click="startProcessing()"
                        >
                            <span x-show="!isProcessing">Proses File Sekarang</span>
                            <span x-show="isProcessing" style="display: none;" class="inline-flex items-center gap-2">
                                <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Memproses…
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Step 2: Processing Progress -->
                <div
                    x-show="step === 'processing'"
                    x-transition:enter="animate-slide-up"
                    style="display: none;"
                    role="status"
                    aria-live="polite"
                    class="text-center py-10 space-y-6"
                >
                    <div>
                        <h2 class="font-display text-2xl font-bold text-slate-900 dark:text-white">Sedang Memproses File…</h2>
                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Tunggu sebentar dan jangan tutup halaman ini.</p>
                    </div>

                    <div class="max-w-md mx-auto space-y-2.5">
                        <div class="w-full bg-slate-200 dark:bg-white/10 rounded-full h-2.5 overflow-hidden">
                            <div
                                class="h-full bg-primary rounded-full transition-[width] duration-300"
                                :style="'width: ' + progress + '%'"
                            ></div>
                        </div>
                        <div class="flex items-center justify-between text-xs tabular-nums">
                            <span class="text-slate-500 dark:text-slate-400" x-text="progressText"></span>
                            <span class="font-semibold text-indigo-500 dark:text-indigo-400" x-text="Math.round(progress) + '%'"></span>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Result -->
                <div
                    x-show="step === 'result'"
                    x-transition:enter="animate-scale-in"
                    style="display: none;"
                    class="text-center py-8 space-y-7"
                >
                    <div class="space-y-3">
                        <div class="w-16 h-16 rounded-2xl bg-emerald-500/15 text-emerald-500 border border-emerald-500/30 flex items-center justify-center mx-auto" aria-hidden="true">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-display text-2xl font-bold text-slate-900 dark:text-white">Pemrosesan Selesai</h2>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1" x-text="resultMessage"></p>
                        </div>
                    </div>

                    <div class="bg-slate-100/80 dark:bg-white/[0.04] border border-slate-200 dark:border-white/[0.08] rounded-xl p-4 max-w-sm mx-auto">
                        <p class="text-xs font-medium text-slate-500 dark:text-slate-400">Ukuran berkas hasil</p>
                        <p class="font-display text-2xl font-bold text-slate-900 dark:text-white mt-1 tabular-nums" x-text="resultSize || '-'"></p>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 max-w-md mx-auto">
                        <button
                            type="button"
                            @click="triggerDownload()"
                            :disabled="isDownloading"
                            class="w-full sm:flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-600 transition-colors disabled:opacity-50 cursor-pointer"
                        >
                            <span x-show="!isDownloading">Unduh Hasil</span>
                            <span x-show="isDownloading" style="display: none;">Menyiapkan…</span>
                        </button>
                        <button
                            type="button"
                            class="w-full sm:flex-1 inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-slate-100 dark:bg-white/[0.06] border border-slate-200 dark:border-white/10 text-slate-800 dark:text-slate-200 text-sm font-semibold hover:border-slate-300 dark:hover:border-white/20 transition-colors cursor-pointer"
                            @click="reset()"
                        >
                            Proses File Lain
                        </button>
                    </div>
                </div>

                <!-- Error State -->
                <div
                    x-show="step === 'error'"
                    x-transition:enter="animate-scale-in"
                    style="display: none;"
                    role="alert"
                    class="text-center py-8 space-y-6"
                >
                    <div class="space-y-3">
                        <div class="w-16 h-16 rounded-2xl bg-rose-500/15 text-rose-500 border border-rose-500/30 flex items-center justify-center mx-auto" aria-hidden="true">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-display text-2xl font-bold text-slate-900 dark:text-white">Pemrosesan Gagal</h2>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1" x-text="errorMessage"></p>
                        </div>
                    </div>

                    <div class="bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-900/50 rounded-xl p-4 text-xs text-rose-800 dark:text-rose-300 max-w-md mx-auto text-left space-y-1">
                        <p class="font-semibold mb-1">Langkah perbaikan:</p>
                        <p>Pastikan ukuran file tidak melebihi {{ $maxSize }}&nbsp;MB.</p>
                        <p>Pastikan format file sesuai ({{ str_replace(',', ', ', $accept) }}).</p>
                    </div>

                    <button
                        type="button"
                        class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-600 transition-colors cursor-pointer"
                        @click="reset()"
                    >
                        Coba Lagi
                    </button>
                </div>
            </div>
        </div>

        {{ $slot ?? '' }}
    </div>
</section>

<script>
    function fileProcessor(config) {
        return {
            category: config.category,
            toolName: config.tool,
            accept: config.accept,
            multiple: config.multiple,
            maxSize: config.maxSize,

            step: 'upload',
            selectedFiles: [],
            isDragging: false,
            isProcessing: false,
            isDownloading: false,
            progress: 0,
            progressText: 'Menyiapkan…',
            downloadUrl: '',
            downloadName: '',
            resultMessage: '',
            resultSize: '',
            errorMessage: '',
            formOptions: {},
            formData: {},
            canvas3D: null,

            initCanvas3D() {
                this.$nextTick(() => {
                    if (window.mountToolCanvas3D && this.$refs.toolCanvasHost) {
                        this.canvas3D = window.mountToolCanvas3D(this.$refs.toolCanvasHost, {
                            category: this.category,
                            interactive: true,
                            scale: 0.96,
                        });
                    }
                });
            },

            initOptions(options) {
                this.formOptions = options;
                Object.keys(options).forEach(key => {
                    const opt = options[key];
                    if (opt.default !== undefined) {
                        this.formData[key] = opt.default;
                    } else if (opt.type === 'range') {
                        this.formData[key] = opt.min || 0;
                    } else if (opt.type === 'checkbox') {
                        this.formData[key] = false;
                    } else if (opt.type === 'select' && opt.options && opt.options.length > 0) {
                        this.formData[key] = opt.options[0].value;
                    } else {
                        this.formData[key] = '';
                    }
                });
            },

            handleDrop(event) {
                this.isDragging = false;
                const files = event.dataTransfer.files;
                this.handleFiles(files);
            },

            handleFiles(fileList) {
                const files = Array.from(fileList);

                if (!this.multiple && files.length > 1) {
                    files.splice(1);
                }

                files.forEach(file => {
                    const ext = '.' + file.name.split('.').pop().toLowerCase();
                    const allowed = this.accept.split(',').map(a => a.trim().toLowerCase());
                    if (!allowed.includes(ext) && !allowed.includes('.*')) {
                        window.showToast('Format Tidak Didukung', `“${file.name}” tidak sesuai format (${this.accept}).`, 'error');
                        return;
                    }

                    if (file.size > this.maxSize * 1024 * 1024) {
                        window.showToast('File Terlalu Besar', `“${file.name}” melebihi batas ${this.maxSize} MB.`, 'error');
                        return;
                    }

                    this.selectedFiles.push(file);
                });
            },

            removeFile(index) {
                this.selectedFiles.splice(index, 1);
            },

            formatSize(bytes) {
                const units = ['B', 'KB', 'MB', 'GB'];
                let size = bytes;
                let unitIndex = 0;
                while (size >= 1024 && unitIndex < units.length - 1) {
                    size /= 1024;
                    unitIndex++;
                }
                return size.toFixed(1) + ' ' + units[unitIndex];
            },

            async startProcessing() {
                if (this.selectedFiles.length === 0) return;

                this.isProcessing = true;
                this.step = 'processing';
                this.canvas3D?.setProcessing(true);
                this.progress = 0;
                this.progressText = 'Menyiapkan file…';

                const formData = new FormData();
                this.selectedFiles.forEach(file => {
                    formData.append('files[]', file);
                });

                Object.keys(this.formData).forEach(key => {
                    const val = this.formData[key];
                    if (val !== '' && val !== null && val !== undefined) {
                        formData.append(key, val);
                    }
                });

                const progressInterval = setInterval(() => {
                    if (this.progress < 90) {
                        this.progress += Math.random() * 15;
                        if (this.progress > 90) this.progress = 90;
                        this.progressText = `Memproses… ${Math.round(this.progress)}%`;
                    }
                }, 500);

                try {
                    const response = await fetch(`/process/${this.category}/${this.toolName}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: formData,
                    });

                    clearInterval(progressInterval);
                    this.progress = 100;
                    this.progressText = 'Menyelesaikan…';

                    let data = {};
                    const rawText = await response.text();
                    try {
                        data = JSON.parse(rawText);
                    } catch (jsonErr) {
                        const htmlMatch = rawText.match(/<title>([^<]+)<\/title>/);
                        const errTitle = htmlMatch ? htmlMatch[1] : '';
                        throw new Error(
                            response.status === 419 ? 'Sesi berakhir. Muat ulang halaman lalu coba lagi.' :
                            response.status === 413 ? 'Ukuran file terlalu besar untuk diterima server.' :
                            response.status === 500 ? 'Terjadi kesalahan server (500). Periksa berkas Anda lalu coba lagi.' :
                            errTitle ? `Server error: ${errTitle}` :
                            `Respon server tidak terduga (HTTP ${response.status}).`
                        );
                    }

                    if (!response.ok) {
                        const msg = data.error || data.message || `Server error (${response.status})`;
                        throw new Error(msg);
                    }

                    await new Promise(r => setTimeout(r, 350));

                    this.downloadUrl = data.download_url;
                    this.downloadName = data.output_name || 'processed_file';
                    this.resultMessage = data.message || 'Berkas hasil siap diunduh.';
                    this.step = 'result';

                    if (data.size) {
                        this.resultSize = this.formatSize(data.size);
                    }

                    this.$nextTick(() => this.triggerDownload());

                } catch (error) {
                    clearInterval(progressInterval);
                    this.errorMessage = error.message || 'Terjadi kesalahan tidak terduga.';
                    this.step = 'error';

                    if (window.showToast) {
                        window.showToast('Pemrosesan Gagal', this.errorMessage, 'error', 5000);
                    }
                } finally {
                    this.isProcessing = false;
                    this.canvas3D?.setProcessing(false);
                }
            },

            reset() {
                this.step = 'upload';
                this.selectedFiles = [];
                this.progress = 0;
                this.progressText = '';
                this.downloadUrl = '';
                this.downloadName = '';
                this.resultMessage = '';
                this.resultSize = '';
                this.errorMessage = '';
                this.isProcessing = false;
                this.isDownloading = false;
                this.canvas3D?.setProcessing(false);
            },

            async triggerDownload() {
                if (!this.downloadUrl) return;
                this.isDownloading = true;
                try {
                    const response = await fetch(this.downloadUrl, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                        }
                    });

                    if (!response.ok) throw new Error('Download failed');

                    const blob = await response.blob();
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = this.downloadName || 'processed_file';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    window.URL.revokeObjectURL(url);
                } catch (e) {
                    window.open(this.downloadUrl, '_blank');
                } finally {
                    this.isDownloading = false;
                }
            },
        };
    }
</script>
