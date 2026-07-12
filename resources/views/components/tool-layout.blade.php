@props([
    'title' => 'Tool',
    'description' => 'Process your files online, fast and secure.',
    'icon' => '📄',
    'category' => 'pdf',
    'tool' => '',
    'accept' => '.pdf',
    'multiple' => false,
    'maxSize' => 50,
    'options' => [],
])

<section class="py-16 lg:py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Tool Header -->
        <div class="text-center mb-12 lg:mb-16">
            <div class="w-16 h-16 rounded-2xl bg-primary/10 text-primary flex items-center justify-center text-3xl mx-auto mb-4">
                {{ $icon }}
            </div>
            <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                {{ $title }}
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                {{ $description }}
            </p>
        </div>

        <!-- Main Tool Card -->
        <div 
            x-data="fileProcessor({
                category: '{{ $category }}',
                tool: '{{ $tool }}',
                accept: '{{ $accept }}',
                multiple: {{ $multiple ? 'true' : 'false' }},
                maxSize: {{ $maxSize }},
            })"
            x-init="initOptions(@js($options))"
            class="space-y-6"
        >
            <!-- Upload Area -->
            <div class="p-8 lg:p-12 rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
                <!-- Drop Zone -->
                <div 
                    x-show="step === 'upload'"
                    x-transition:enter="animate-slide-up"
                    class="space-y-6"
                >
                    <div 
                        class="relative border-2 border-dashed border-gray-300 dark:border-dark-300 rounded-2xl p-8 lg:p-16 text-center hover:border-primary/50 transition-all duration-300 cursor-pointer group"
                        :class="{ 'drag-over': isDragging }"
                        @dragover.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false"
                        @drop.prevent="handleDrop($event)"
                        @click="document.getElementById('file-input').click()"
                    >
                        <div class="w-16 h-16 rounded-full bg-gray-100 dark:bg-dark-200 flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300" :class="{ '!bg-primary/10 !text-primary': isDragging }">
                            <template x-if="!isDragging">
                                <svg class="w-8 h-8 text-gray-500 dark:text-gray-400 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                            </template>
                            <template x-if="isDragging">
                                <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"></path>
                                </svg>
                            </template>
                        </div>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white mb-2" x-text="isDragging ? 'Drop your files here' : (multiple ? 'Drop your files here' : 'Drop your file here')"></p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">or click to browse</p>
                        <button type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-primary/10 text-primary text-sm font-semibold hover:bg-primary/20 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Choose File{{ $multiple ? 's' : '' }}
                        </button>
                        <p class="mt-4 text-xs text-gray-400 dark:text-gray-500">
                            Max file size: {{ $maxSize }}MB | Supported: {{ str_replace(',', ', ', $accept) }}
                        </p>

                        <!-- Hidden Input -->
                        <input 
                            id="file-input"
                            type="file"
                            class="hidden"
                            accept="{{ $accept }}"
                            {{ $multiple ? 'multiple' : '' }}
                            @change="handleFiles($event.target.files)"
                        >
                    </div>

                    <!-- Options Form -->
                    <div x-show="Object.keys(formOptions).length > 0" class="space-y-4 pt-4 border-t border-gray-200 dark:border-dark-300">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Options</h3>
                        <template x-for="(option, key) in formOptions" :key="key">
                            <div>
                                <!-- Text Input -->
                                <template x-if="option.type === 'text'">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1" x-text="option.label"></label>
                                        <input 
                                            type="text" 
                                            x-model="formData[key]"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-dark-300 bg-white dark:bg-dark-200 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all"
                                            :placeholder="option.placeholder || ''"
                                        >
                                    </div>
                                </template>

                                <!-- Number Input -->
                                <template x-if="option.type === 'number'">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                            <span x-text="option.label"></span>
                                            <span class="text-gray-400 ml-1" x-show="option.suffix" x-text="option.suffix"></span>
                                        </label>
                                        <input 
                                            type="number" 
                                            x-model.number="formData[key]"
                                            :min="option.min || ''"
                                            :max="option.max || ''"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-dark-300 bg-white dark:bg-dark-200 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all"
                                        >
                                    </div>
                                </template>

                                <!-- Range Slider -->
                                <template x-if="option.type === 'range'">
                                    <div>
                                        <div class="flex justify-between items-center mb-1">
                                            <label class="text-sm font-medium text-gray-700 dark:text-gray-300" x-text="option.label"></label>
                                            <span class="text-sm text-gray-500 dark:text-gray-400" x-text="formData[key] + (option.suffix || '')"></span>
                                        </div>
                                        <input 
                                            type="range" 
                                            x-model.number="formData[key]"
                                            :min="option.min || 0"
                                            :max="option.max || 100"
                                            class="w-full accent-primary"
                                        >
                                        <div class="flex justify-between text-xs text-gray-400" x-show="option.min !== undefined">
                                            <span x-text="(option.min || 0) + (option.suffix || '')"></span>
                                            <span x-text="(option.max || 100) + (option.suffix || '')"></span>
                                        </div>
                                    </div>
                                </template>

                                <!-- Select Dropdown -->
                                <template x-if="option.type === 'select'">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1" x-text="option.label"></label>
                                        <select 
                                            x-model="formData[key]"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-dark-300 bg-white dark:bg-dark-200 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all"
                                        >
                                            <template x-for="opt in (option.options || [])" :key="opt.value">
                                                <option :value="opt.value" x-text="opt.label"></option>
                                            </template>
                                        </select>
                                    </div>
                                </template>

                                <!-- Checkbox -->
                                <template x-if="option.type === 'checkbox'">
                                    <label class="flex items-center gap-3 cursor-pointer">
                                        <input 
                                            type="checkbox" 
                                            x-model="formData[key]"
                                            class="w-4 h-4 rounded border-gray-300 dark:border-dark-300 text-primary focus:ring-primary"
                                        >
                                        <span class="text-sm text-gray-700 dark:text-gray-300" x-text="option.label"></span>
                                    </label>
                                </template>

                                <!-- Textarea -->
                                <template x-if="option.type === 'textarea'">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1" x-text="option.label"></label>
                                        <textarea 
                                            x-model="formData[key]"
                                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-dark-300 bg-white dark:bg-dark-200 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary/50 focus:border-primary transition-all"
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
                        <div class="pt-4 border-t border-gray-200 dark:border-dark-300">
                            <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                                Selected Files (<span x-text="selectedFiles.length"></span>)
                            </h3>
                            <div class="space-y-2">
                                <template x-for="(file, idx) in selectedFiles" :key="idx">
                                    <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 dark:bg-dark-200">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center text-sm flex-shrink-0">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate" x-text="file.name"></p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400" x-text="formatSize(file.size)"></p>
                                            </div>
                                        </div>
                                        <button 
                                            type="button"
                                            class="p-1.5 rounded-lg hover:bg-gray-200 dark:hover:bg-dark-300 text-gray-400 hover:text-red-500 transition-all"
                                            @click="removeFile(idx)"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>

                    <!-- Action Button -->
                    <div class="pt-6" x-show="selectedFiles.length > 0">
                        <button 
                            type="button"
                            class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-primary text-white font-semibold hover:bg-primary-600 transition-all hover:shadow-lg hover:shadow-primary/30 disabled:opacity-50 disabled:cursor-not-allowed"
                            :disabled="isProcessing"
                            @click="startProcessing()"
                        >
                            <template x-if="!isProcessing">
                                <>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"></path>
                                    </svg>
                                    Process Files
                                </>
                            </template>
                            <template x-if="isProcessing">
                                <>
                                    <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                    Processing...
                                </>
                            </template>
                        </button>
                    </div>
                </div>

                <!-- Processing Progress -->
                <div 
                    x-show="step === 'processing'"
                    x-transition:enter="animate-slide-up"
                    class="text-center py-12"
                >
                    <div class="w-16 h-16 rounded-full bg-primary/10 text-primary flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Processing Your File</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-8">This should only take a moment...</p>
                    
                    <!-- Progress Bar -->
                    <div class="max-w-md mx-auto bg-gray-200 dark:bg-dark-200 rounded-full h-2 overflow-hidden">
                        <div 
                            class="h-full bg-primary rounded-full upload-progress"
                            :style="'width: ' + progress + '%'"
                        ></div>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-3" x-text="progressText"></p>
                </div>

                <!-- Result -->
                <div 
                    x-show="step === 'result'"
                    x-transition:enter="animate-scale-in"
                    class="text-center py-8"
                >
                    <div class="w-20 h-20 rounded-full bg-green-500/10 text-green-500 flex items-center justify-center mx-auto mb-6 animate-scale-in">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Success!</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-2" x-text="resultMessage"></p>
                    <p class="text-sm text-gray-400 dark:text-gray-500 mb-8" x-show="resultSize">
                        File size: <span x-text="resultSize"></span>
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <button 
                            type="button"
                            @click="triggerDownload()"
                            :disabled="isDownloading"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-600 transition-all hover:shadow-lg hover:shadow-primary/30 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <template x-if="!isDownloading">
                                <>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Download File
                                </>
                            </template>
                            <template x-if="isDownloading">
                                <>
                                    <svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                    Preparing...
                                </>
                            </template>
                        </button>
                        <button 
                            type="button"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gray-100 dark:bg-dark-200 text-gray-700 dark:text-gray-300 font-semibold hover:bg-gray-200 dark:hover:bg-dark-300 transition-all"
                            @click="reset()"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Process Another
                        </button>
                    </div>
                </div>

                <!-- Error State -->
                <div 
                    x-show="step === 'error'"
                    x-transition:enter="animate-scale-in"
                    class="text-center py-8"
                >
                    <div class="w-20 h-20 rounded-full bg-red-500/10 text-red-500 flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Something Went Wrong</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-2" x-text="errorMessage"></p>
                    <button 
                        type="button"
                        class="mt-6 inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gray-100 dark:bg-dark-200 text-gray-700 dark:text-gray-300 font-semibold hover:bg-gray-200 dark:hover:bg-dark-300 transition-all"
                        @click="reset()"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Try Again
                    </button>
                </div>
            </div>

            <!-- How it works -->
            <div class="mt-12">
                <h2 class="text-2xl font-bold text-center text-gray-900 dark:text-white mb-8">How it works</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="text-center p-6">
                        <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xl font-bold mx-auto mb-4">1</div>
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Upload File</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Upload your file from any device</p>
                    </div>
                    <div class="text-center p-6">
                        <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xl font-bold mx-auto mb-4">2</div>
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Process</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">We process your file instantly</p>
                    </div>
                    <div class="text-center p-6">
                        <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center text-xl font-bold mx-auto mb-4">3</div>
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Download</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Download the result for free</p>
                    </div>
                </div>
            </div>
        </div>

        {{ $slot ?? '' }}
    </div>
</section>

<script>
    function fileProcessor(config) {
        return {
            // Config
            category: config.category,
            toolName: config.tool,
            accept: config.accept,
            multiple: config.multiple,
            maxSize: config.maxSize,

            // State
            step: 'upload', // upload | processing | result | error
            selectedFiles: [],
            isDragging: false,
            isProcessing: false,
            isDownloading: false,
            progress: 0,
            progressText: 'Starting...',
            downloadUrl: '',
            downloadName: '',
            resultMessage: '',
            resultSize: '',
            errorMessage: '',
            formOptions: {},
            formData: {},

            // Initialize options from props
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

            // Handle drag and drop
            handleDrop(event) {
                this.isDragging = false;
                const files = event.dataTransfer.files;
                this.handleFiles(files);
            },

            // Handle file selection
            handleFiles(fileList) {
                const files = Array.from(fileList);
                
                if (!this.multiple && files.length > 1) {
                    files.splice(1);
                }

                files.forEach(file => {
                    // Check file type
                    const ext = '.' + file.name.split('.').pop().toLowerCase();
                    const allowed = this.accept.split(',').map(a => a.trim().toLowerCase());
                    if (!allowed.includes(ext) && !allowed.includes('.*')) {
                        window.showToast('Invalid File', `"${file.name}" is not supported. Accepted: ${this.accept}`, 'error');
                        return;
                    }

                    // Check file size
                    if (file.size > this.maxSize * 1024 * 1024) {
                        window.showToast('File Too Large', `"${file.name}" exceeds the ${this.maxSize}MB limit.`, 'error');
                        return;
                    }

                    this.selectedFiles.push(file);
                });
            },

            // Remove file from selection
            removeFile(index) {
                this.selectedFiles.splice(index, 1);
            },

            // Format file size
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

            // Start processing
            async startProcessing() {
                if (this.selectedFiles.length === 0) return;

                this.isProcessing = true;
                this.step = 'processing';
                this.progress = 0;
                this.progressText = 'Preparing files...';

                const formData = new FormData();
                this.selectedFiles.forEach(file => {
                    formData.append('files[]', file);
                });

                // Add options
                Object.keys(this.formData).forEach(key => {
                    const val = this.formData[key];
                    if (val !== '' && val !== null && val !== undefined) {
                        formData.append(key, val);
                    }
                });

                // Simulate progress
                const progressInterval = setInterval(() => {
                    if (this.progress < 90) {
                        this.progress += Math.random() * 15;
                        if (this.progress > 90) this.progress = 90;
                        this.progressText = `Processing... ${Math.round(this.progress)}%`;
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
                    this.progressText = 'Finalizing...';

                    // Safely parse JSON (might fail if server returns HTML error)
                    let data = {};
                    const rawText = await response.text();
                    try {
                        data = JSON.parse(rawText);
                    } catch (jsonErr) {
                        console.error('Server raw response (non-JSON):', rawText.substring(0, 500));
                        // Try to extract meaningful error from HTML
                        const htmlMatch = rawText.match(/<title>([^<]+)<\/title>/);
                        const errTitle = htmlMatch ? htmlMatch[1] : '';
                        throw new Error(
                            response.status === 419 ? 'Session expired. Please refresh the page and try again.' :
                            response.status === 413 ? 'File is too large for the server to accept.' :
                            response.status === 500 ? 'Server error (500). Please check the file and try again.' :
                            errTitle ? `Server error: ${errTitle}` :
                            `Server returned an unexpected response (HTTP ${response.status}). Please try again.`
                        );
                    }

                    if (!response.ok) {
                        const msg = data.error || data.message || `Server error (${response.status})`;
                        throw new Error(msg);
                    }

                    await new Promise(r => setTimeout(r, 500));

                    this.downloadUrl = data.download_url;
                    this.downloadName = data.output_name || 'processed_file';
                    this.resultMessage = data.message || 'Your file is ready for download!';
                    this.step = 'result';

                    if (data.size) {
                        this.resultSize = this.formatSize(data.size);
                    }

                    // Auto-trigger download
                    this.$nextTick(() => this.triggerDownload());

                } catch (error) {
                    clearInterval(progressInterval);
                    console.error('Processing error:', error);
                    this.errorMessage = error.message || 'An unexpected error occurred. Please try again.';
                    this.step = 'error';

                    if (window.showToast) {
                        window.showToast('Processing Failed', this.errorMessage, 'error', 5000);
                    }
                } finally {
                    this.isProcessing = false;
                }

            },

            // Reset to upload state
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
            },

            // Trigger file download programmatically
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
                    // Fallback: open in new tab
                    window.open(this.downloadUrl, '_blank');
                } finally {
                    this.isDownloading = false;
                }
            },
        };
    }
</script>
