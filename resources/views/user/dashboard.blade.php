@extends('layouts.app')

@section('title', 'Dashboard')
@section('meta_description', 'Your YUFILE dashboard - manage your files, view history, and access exclusive features.')

@section('content')
<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 lg:mb-16">
            <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Welcome to Your Dashboard
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Manage your files, view your history, and access all your tools.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Recent Activity Card -->
            <div class="p-8 rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Recent Activity</h2>
                <ul class="space-y-4">
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center text-lg">📄</div>
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-white">Merged PDF</p>
                            <span class="text-sm text-gray-500 dark:text-gray-400">5 minutes ago</span>
                        </div>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-blue-500/10 text-blue-500 flex items-center justify-center text-lg">🖼️</div>
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-white">Compressed Image</p>
                            <span class="text-sm text-gray-500 dark:text-gray-400">1 hour ago</span>
                        </div>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-green-500/10 text-green-500 flex items-center justify-center text-lg">📊</div>
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-white">Converted Word to PDF</p>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Yesterday</span>
                        </div>
                    </li>
                </ul>
                <div class="mt-6 text-center">
                    <a href="#" class="text-primary hover:underline font-medium text-sm">View all activity</a>
                </div>
            </div>

            <!-- File Storage Card -->
            <div class="p-8 rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">File Storage</h2>
                <div class="flex items-center gap-4 mb-4">
                    <div class="relative w-24 h-24 rounded-full bg-gray-200 dark:bg-dark-200 flex items-center justify-center">
                        <div class="absolute inset-0 rounded-full border-4 border-primary" style="clip-path: inset(0 0 50% 0); transform: rotate(45deg);"></div>
                        <span class="text-xl font-bold text-gray-900 dark:text-white">25%</span>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white mb-1">2.5 GB / 10 GB</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Used storage</p>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <a href="#" class="text-primary hover:underline font-medium text-sm">Manage storage</a>
                </div>
            </div>

            <!-- Quick Tools Card -->
            <div class="p-8 rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Quick Tools</h2>
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('tools.pdf.merge') }}" class="flex flex-col items-center justify-center p-4 rounded-xl bg-gray-50 dark:bg-dark-200 hover:bg-gray-100 dark:hover:bg-dark-300 transition-all text-center">
                        <div class="text-3xl mb-2">📑</div>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">Merge PDF</span>
                    </a>
                    <a href="{{ route('tools.image.compress') }}" class="flex flex-col items-center justify-center p-4 rounded-xl bg-gray-50 dark:bg-dark-200 hover:bg-gray-100 dark:hover:bg-dark-300 transition-all text-center">
                        <div class="text-3xl mb-2">📉</div>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">Compress Image</span>
                    </a>
                    <a href="{{ route('tools.office.word-to-pdf') }}" class="flex flex-col items-center justify-center p-4 rounded-xl bg-gray-50 dark:bg-dark-200 hover:bg-gray-100 dark:hover:bg-dark-300 transition-all text-center">
                        <div class="text-3xl mb-2">📝</div>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">Word to PDF</span>
                    </a>
                    <a href="{{ route('tools.archive.zip-creator') }}" class="flex flex-col items-center justify-center p-4 rounded-xl bg-gray-50 dark:bg-dark-200 hover:bg-gray-100 dark:hover:bg-dark-300 transition-all text-center">
                        <div class="text-3xl mb-2">🗜️</div>
                        <span class="text-sm font-semibold text-gray-900 dark:text-white">Create ZIP</span>
                    </a>
                </div>
                <div class="mt-6 text-center">
                    <a href="{{ route('tools') }}" class="text-primary hover:underline font-medium text-sm">View all tools</a>
                </div>
            </div>
        </div>

        <!-- Call to Action for Upgrade -->
        <div class="mt-16 text-center bg-gradient-to-r from-primary/5 to-primary/10 rounded-2xl p-8 lg:p-12 border border-primary/20">
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 dark:text-white mb-4">Unlock More with Pro</h2>
            <p class="text-gray-600 dark:text-gray-400 mb-6">Upgrade to Pro for unlimited file processing, larger file sizes, and priority support.</p>
            <a href="{{ route('pricing') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-600 transition-all hover:shadow-lg hover:shadow-primary/30" data-ripple>
                View Pro Plans
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>
    </div>
</section>
@endsection
