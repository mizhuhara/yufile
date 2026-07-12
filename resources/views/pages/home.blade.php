@extends('layouts.app')

@section('title', 'Home - Free Online File Processing Tools')
@section('meta_description', 'YUFILE - Free, fast & secure online file processing. Convert, merge, compress PDFs, images, and more. No sign-up required.')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20 lg:pt-0">
    <!-- Animated Background -->
    <div class="absolute inset-0 pointer-events-none">
        <!-- Blobs -->
        <div class="absolute top-20 -left-40 w-80 h-80 bg-primary/20 rounded-full mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute top-40 -right-40 w-80 h-80 bg-primary/10 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-40 left-20 w-80 h-80 bg-primary/15 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000"></div>
        
        <!-- Grid -->
        <div class="absolute inset-0 opacity-5 dark:opacity-10"
            style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23000000" fill-opacity="0.1"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="text-center space-y-8 lg:space-y-12 animate-fade-in">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary/10 border border-primary/20 backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                <span class="text-sm font-medium text-primary">🎉 Welcome to YUFILE</span>
            </div>

            <!-- Heading -->
            <div class="space-y-4">
                <h1 class="text-5xl lg:text-7xl font-bold tracking-tight">
                    <span class="block text-gray-900 dark:text-white">Everything You Need</span>
                    <span class="block gradient-text">for Your Files</span>
                </h1>
                <p class="text-lg lg:text-2xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto leading-relaxed">
                    Free, fast, and secure online file processing. Merge, compress, convert PDFs, images, and more. No sign-up required.
                </p>
            </div>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="#upload-area" class="group inline-flex items-center gap-2 px-8 py-4 rounded-xl bg-gradient-to-r from-primary to-primary-600 text-white font-semibold shadow-lg shadow-primary/30 hover:shadow-primary/50 hover:-translate-y-0.5 transition-all duration-300" data-ripple>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19V5m-7 7h14"></path>
                    </svg>
                    Start Processing
                </a>
                <a href="{{ route('tools') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-xl border-2 border-gray-300 dark:border-dark-300 text-gray-900 dark:text-white font-semibold hover:bg-gray-100 dark:hover:bg-dark-200 transition-all duration-300" data-ripple>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    Explore All Tools
                </a>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-3 gap-4 lg:gap-8 pt-8 border-t border-gray-200 dark:border-dark-300">
                <div class="space-y-1">
                    <p class="text-2xl lg:text-3xl font-bold text-gray-900 dark:text-white" data-counter="500" data-duration="2000">0</p>
                    <p class="text-xs lg:text-sm text-gray-500 dark:text-gray-400">Tools Available</p>
                </div>
                <div class="space-y-1">
                    <p class="text-2xl lg:text-3xl font-bold text-gray-900 dark:text-white" data-counter="1000000" data-duration="2000">0</p>
                    <p class="text-xs lg:text-sm text-gray-500 dark:text-gray-400">Files Processed</p>
                </div>
                <div class="space-y-1">
                    <p class="text-2xl lg:text-3xl font-bold text-gray-900 dark:text-white" data-counter="50" data-duration="2000">0</p>
                    <p class="text-xs lg:text-sm text-gray-500 dark:text-gray-400">Countries</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Upload Area -->
<section id="upload-area" class="relative py-16 lg:py-24 bg-gradient-to-b from-transparent via-gray-50 dark:via-dark-100 to-transparent">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8 lg:mb-12">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Start Processing Your Files
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-400">
                Upload any file and choose from 30+ tools to process it instantly
            </p>
        </div>

        <!-- Upload Box -->
        <div class="relative group">
            <div class="absolute inset-0 bg-gradient-to-r from-primary/20 to-primary/10 rounded-2xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <div class="relative bg-white dark:bg-dark border-2 border-dashed border-gray-300 dark:border-dark-300 rounded-2xl p-12 text-center cursor-pointer hover:border-primary transition-colors duration-300 group-hover:bg-primary/5 dark:group-hover:bg-primary/5" 
                 x-data="uploadHandler()" 
                 @dragover.prevent="dragOver = true" 
                 @dragleave.prevent="dragOver = false" 
                 @drop.prevent="handleDrop($event)"
                 :class="dragOver && 'drag-over border-primary bg-primary/5'"
            >
                <input type="file" id="fileInput" multiple class="hidden" @change="handleFiles($event)" accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar">
                
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-400 dark:text-gray-500 group-hover:text-primary transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 19V5m-7 7h14"></path>
                </svg>
                
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                    Drop your files here
                </h3>
                <p class="text-gray-500 dark:text-gray-400 mb-4">
                    or <button class="text-primary font-semibold hover:underline" onclick="document.getElementById('fileInput').click()">click to browse</button>
                </p>
                <p class="text-xs text-gray-400 dark:text-gray-500">
                    Supported: PDF, JPG, PNG, WEBP, DOCX, XLSX, PPTX, ZIP • Max 100MB per file
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Tool Categories -->
<section class="relative py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 lg:mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Choose Your Category
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-400">
                Select a tool category to get started
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- PDF Tools -->
            <a href="{{ route('tools.pdf.merge') }}" class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-red-50 to-red-100 dark:from-red-950 dark:to-red-900 p-8 border border-red-200 dark:border-red-800 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, rgba(229,57,53,0.1) 0%, transparent 100%);"></div>
                <div class="relative space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-red-500 text-white flex items-center justify-center text-xl">
                        📄
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                        PDF Tools
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Merge, split, compress, convert & more
                    </p>
                    <div class="pt-2 text-primary font-semibold text-sm group-hover:translate-x-1 transition-transform">
                        11 Tools →
                    </div>
                </div>
            </a>

            <!-- Image Tools -->
            <a href="{{ route('tools.image.compress') }}" class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-950 dark:to-blue-900 p-8 border border-blue-200 dark:border-blue-800 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, rgba(59,130,246,0.1) 0%, transparent 100%);"></div>
                <div class="relative space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-500 text-white flex items-center justify-center text-xl">
                        🖼️
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                        Image Tools
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Resize, compress, crop & convert
                    </p>
                    <div class="pt-2 text-primary font-semibold text-sm group-hover:translate-x-1 transition-transform">
                        9 Tools →
                    </div>
                </div>
            </a>

            <!-- Office Tools -->
            <a href="{{ route('tools.office.word-to-pdf') }}" class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-green-50 to-green-100 dark:from-green-950 dark:to-green-900 p-8 border border-green-200 dark:border-green-800 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, rgba(34,197,94,0.1) 0%, transparent 100%);"></div>
                <div class="relative space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-green-500 text-white flex items-center justify-center text-xl">
                        📊
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                        Office Tools
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Word, Excel, PowerPoint to PDF
                    </p>
                    <div class="pt-2 text-primary font-semibold text-sm group-hover:translate-x-1 transition-transform">
                        4 Tools →
                    </div>
                </div>
            </a>

            <!-- Archive Tools -->
            <a href="{{ route('tools.archive.zip-creator') }}" class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-950 dark:to-purple-900 p-8 border border-purple-200 dark:border-purple-800 hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: linear-gradient(135deg, rgba(147,51,234,0.1) 0%, transparent 100%);"></div>
                <div class="relative space-y-4">
                    <div class="w-12 h-12 rounded-xl bg-purple-500 text-white flex items-center justify-center text-xl">
                        📦
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
                        Archive Tools
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Create & extract ZIP files
                    </p>
                    <div class="pt-2 text-primary font-semibold text-sm group-hover:translate-x-1 transition-transform">
                        2 Tools →
                    </div>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-16 lg:py-24 bg-gray-50 dark:bg-dark-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 lg:mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Powerful Tools at Your Fingertips
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Discover a suite of tools designed to simplify your file management.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="p-6 rounded-2xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm animate-slide-up animation-delay-0">
                <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-2xl mb-4">
                    ⚡
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                    Blazing Fast Processing
                </h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">
                    Our powerful servers ensure your files are processed in seconds, not minutes.
                </p>
            </div>
            <div class="p-6 rounded-2xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm animate-slide-up animation-delay-200">
                <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-2xl mb-4">
                    🔒
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                    Secure & Private
                </h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">
                    Your files are handled with utmost security and deleted after processing.
                </p>
            </div>
            <div class="p-6 rounded-2xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm animate-slide-up animation-delay-400">
                <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-2xl mb-4">
                    🆓
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                    Completely Free
                </h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">
                    Access a wide range of essential tools without any hidden costs or subscriptions.
                </p>
            </div>
            <div class="p-6 rounded-2xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm animate-slide-up animation-delay-600">
                <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-2xl mb-4">
                    🖥️
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                    Cross-Platform
                </h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">
                    Use YUFILE on any device, anywhere, anytime – no installation needed.
                </p>
            </div>
            <div class="p-6 rounded-2xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm animate-slide-up animation-delay-800">
                <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-2xl mb-4">
                    ⚙️
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                    Easy to Use
                </h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">
                    Intuitive interface designed for a seamless user experience.
                </p>
            </div>
            <div class="p-6 rounded-2xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm animate-slide-up animation-delay-1000">
                <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-2xl mb-4">
                    ✅
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                    High Quality Results
                </h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">
                    Maintain the original quality of your files after every process.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section id="how-it-works" class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 lg:mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                How YUFILE Works
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Transforming your files is as easy as 1-2-3.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Step 1 -->
            <div class="text-center p-6 rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm animate-slide-up animation-delay-0">
                <div class="w-16 h-16 rounded-full bg-primary/10 text-primary flex items-center justify-center text-3xl font-bold mx-auto mb-4">
                    1
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                    Upload Your File
                </h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">
                    Select the file you want to process from your device or cloud storage.
                </p>
            </div>
            <!-- Step 2 -->
            <div class="text-center p-6 rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm animate-slide-up animation-delay-200">
                <div class="w-16 h-16 rounded-full bg-primary/10 text-primary flex items-center justify-center text-3xl font-bold mx-auto mb-4">
                    2
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                    Choose Your Tool
                </h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">
                    Pick from our extensive list of PDF, image, office, and archive tools.
                </p>
            </div>
            <!-- Step 3 -->
            <div class="text-center p-6 rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm animate-slide-up animation-delay-400">
                <div class="w-16 h-16 rounded-full bg-primary/10 text-primary flex items-center justify-center text-3xl font-bold mx-auto mb-4">
                    3
                </div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">
                    Download & Share
                </h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">
                    Download your processed file instantly or share it with others.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section id="faq" class="py-16 lg:py-24 bg-gray-50 dark:bg-dark-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 lg:mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Frequently Asked Questions
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Quick answers to the most common questions about YUFILE.
            </p>
        </div>

        <div class="space-y-6">
            <!-- FAQ Item 1 -->
            <div class="bg-white dark:bg-dark-200 rounded-2xl shadow-sm border border-gray-200 dark:border-dark-300 overflow-hidden">
                <button type="button" class="flex justify-between items-center w-full px-6 py-4 text-left font-semibold text-lg text-gray-900 dark:text-white" onclick="toggleAccordion('faq1')">
                    What is YUFILE?
                    <svg id="faq1-icon" class="w-5 h-5 text-gray-500 dark:text-gray-400 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="faq1-content" class="px-6 pb-4 text-gray-600 dark:text-gray-400 hidden">
                    <p>YUFILE is a free online platform that provides a suite of tools for processing various types of files, including PDFs, images, office documents, and archives. Our goal is to make file management easy, fast, and secure for everyone.</p>
                </div>
            </div>

            <!-- FAQ Item 2 -->
            <div class="bg-white dark:bg-dark-200 rounded-2xl shadow-sm border border-gray-200 dark:border-dark-300 overflow-hidden">
                <button type="button" class="flex justify-between items-center w-full px-6 py-4 text-left font-semibold text-lg text-gray-900 dark:text-white" onclick="toggleAccordion('faq2')">
                    Is YUFILE really free?
                    <svg id="faq2-icon" class="w-5 h-5 text-gray-500 dark:text-gray-400 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="faq2-content" class="px-6 pb-4 text-gray-600 dark:text-gray-400 hidden">
                    <p>Yes, YUFILE offers a comprehensive free plan that allows you to use all basic tools with certain limitations on file size and daily usage. We also offer a Pro plan for advanced features and higher limits.</p>
                </div>
            </div>

            <!-- FAQ Item 3 -->
            <div class="bg-white dark:bg-dark-200 rounded-2xl shadow-sm border border-gray-200 dark:border-dark-300 overflow-hidden">
                <button type="button" class="flex justify-between items-center w-full px-6 py-4 text-left font-semibold text-lg text-gray-900 dark:text-white" onclick="toggleAccordion('faq3')">
                    Do I need to register to use YUFILE?
                    <svg id="faq3-icon" class="w-5 h-5 text-gray-500 dark:text-gray-400 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="faq3-content" class="px-6 pb-4 text-gray-600 dark:text-gray-400 hidden">
                    <p>No, you do not need to register to use most of our basic tools. You can start processing your files immediately. However, registration for a free account or a Pro subscription unlocks additional benefits like file history, favorite tools, and higher processing limits.</p>
                </div>
            </div>

            <!-- FAQ Item 4 -->
            <div class="bg-white dark:bg-dark-200 rounded-2xl shadow-sm border border-gray-200 dark:border-dark-300 overflow-hidden">
                <button type="button" class="flex justify-between items-center w-full px-6 py-4 text-left font-semibold text-lg text-gray-900 dark:text-white" onclick="toggleAccordion('faq4')">
                    How does YUFILE ensure my files are secure?
                    <svg id="faq4-icon" class="w-5 h-5 text-gray-500 dark:text-gray-400 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div id="faq4-content" class="px-6 pb-4 text-gray-600 dark:text-gray-400 hidden">
                    <p>We prioritize your privacy and security. All files uploaded to YUFILE are processed using secure connections and are automatically deleted from our servers after a short period, ensuring your data remains confidential.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-16 lg:py-24 bg-gradient-to-br from-primary/5 to-primary/10 dark:from-dark-200 dark:to-dark-100">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">
            Ready to Simplify Your File Management?
        </h2>
        <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto mb-8">
            Start using YUFILE today and experience effortless file processing.
        </p>
        <a href="#upload-area" class="inline-flex items-center gap-2 px-8 py-4 rounded-xl bg-gradient-to-r from-primary to-primary-600 text-white font-semibold shadow-lg shadow-primary/30 hover:shadow-primary/50 hover:-translate-y-0.5 transition-all duration-300" data-ripple>
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19V5m-7 7h14"></path></svg>
            Get Started Now
        </a>
    </div>
</section>

<script>
function uploadHandler() {
    return {
        dragOver: false,
        files: [],
        
        handleFiles(event) {
            const newFiles = Array.from(event.target.files || event.dataTransfer.files);
            this.files = [...this.files, ...newFiles];
            this.uploadFiles();
        },
        
        handleDrop(event) {
            this.dragOver = false;
            this.handleFiles(event);
        },
        
        uploadFiles() {
            if (this.files.length === 0) return;
            
            const file = this.files[0];
            showToast('File selected', `${file.name} ready to process`, 'success');
            
            // Redirect to appropriate tool based on file type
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
    }
}

function toggleAccordion(id) {
    const content = document.getElementById(id + '-content');
    const icon = document.getElementById(id + '-icon');
    
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        content.style.maxHeight = content.scrollHeight + 'px';
        icon.classList.add('rotate-180');
    } else {
        content.style.maxHeight = '0';
        content.classList.add('hidden');
        icon.classList.remove('rotate-180');
    }
}
</script>
@endsection
