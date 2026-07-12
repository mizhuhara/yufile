@extends('layouts.app')

@section('title', 'All Tools')
@section('meta_description', 'Browse all YUFILE tools - PDF, Image, Office, and Archive processing tools.')

@section('content')
<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12 lg:mb-16">
            <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                All Tools
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Choose from 30+ free online tools to process your files instantly
            </p>
        </div>

        <!-- PDF Tools -->
        <div class="mb-12">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-red-500 text-white flex items-center justify-center text-lg">📄</div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">PDF Tools</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <a href="{{ route('tools.pdf.merge') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">📑</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Merge PDF</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Combine multiple PDFs</p>
                </a>
                <a href="{{ route('tools.pdf.split') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">✂️</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Split PDF</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Extract pages from PDF</p>
                </a>
                <a href="{{ route('tools.pdf.compress') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">🗜️</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Compress PDF</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Reduce PDF file size</p>
                </a>
                <a href="{{ route('tools.pdf.rotate') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">🔄</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Rotate PDF</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Rotate PDF pages</p>
                </a>
                <a href="{{ route('tools.pdf.unlock') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">🔓</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Unlock PDF</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Remove PDF password</p>
                </a>
                <a href="{{ route('tools.pdf.protect') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">🔐</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Protect PDF</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Add password to PDF</p>
                </a>
                <a href="{{ route('tools.pdf.watermark') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">🏷️</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Watermark PDF</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Add watermark to PDF</p>
                </a>
                <a href="{{ route('tools.pdf.page-number') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">🔢</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Page Number</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Add page numbers</p>
                </a>
            </div>
        </div>

        <!-- Image Tools -->
        <div class="mb-12">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-blue-500 text-white flex items-center justify-center text-lg">🖼️</div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Image Tools</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <a href="{{ route('tools.image.compress') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">📉</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Compress Image</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Reduce image size</p>
                </a>
                <a href="{{ route('tools.image.resize') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">📐</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Resize Image</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Change image dimensions</p>
                </a>
                <a href="{{ route('tools.image.crop') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">✂️</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Crop Image</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Crop image area</p>
                </a>
                <a href="{{ route('tools.image.rotate') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">🔄</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Rotate Image</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Rotate image</p>
                </a>
            </div>
        </div>

        <!-- Office Tools -->
        <div class="mb-12">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-green-500 text-white flex items-center justify-center text-lg">📊</div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Office Tools</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <a href="{{ route('tools.office.word-to-pdf') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">📝</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Word to PDF</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Convert DOCX to PDF</p>
                </a>
                <a href="{{ route('tools.office.excel-to-pdf') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">📊</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Excel to PDF</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Convert XLSX to PDF</p>
                </a>
                <a href="{{ route('tools.office.powerpoint-to-pdf') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">📽️</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">PowerPoint to PDF</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Convert PPTX to PDF</p>
                </a>
            </div>
        </div>

        <!-- Archive Tools -->
        <div>
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-purple-500 text-white flex items-center justify-center text-lg">📦</div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Archive Tools</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <a href="{{ route('tools.archive.zip-creator') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">🗜️</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Create ZIP</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Compress files to ZIP</p>
                </a>
                <a href="{{ route('tools.archive.zip-extractor') }}" class="group p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-lg transition-all duration-300">
                    <div class="text-3xl mb-3">📂</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Extract ZIP</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Unzip compressed files</p>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
