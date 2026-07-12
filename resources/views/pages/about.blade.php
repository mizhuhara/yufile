@extends('layouts.app')

@section('title', 'About YUFILE')
@section('meta_description', 'Learn about YUFILE - our mission to simplify file processing and our commitment to user privacy.')

@section('content')
<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12 lg:mb-16">
            <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                About YUFILE
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                We're on a mission to make file processing simple, fast, and accessible to everyone.
            </p>
        </div>

        <!-- Hero Image -->
        <div class="relative rounded-2xl overflow-hidden mb-12 lg:mb-16">
            <div class="aspect-video bg-gradient-to-r from-primary/20 to-primary/10 flex items-center justify-center">
                <div class="text-center p-8">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Everything You Need for Your Files</h2>
                    <p class="text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">Since 2024, we've been helping millions of users process their files with ease.</p>
                </div>
            </div>
        </div>

        <!-- Our Story -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16 lg:mb-20">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Our Story</h2>
                <div class="space-y-4 text-gray-600 dark:text-gray-400">
                    <p>Founded in 2024, YUFILE started with a simple idea: why should file processing be complicated or expensive?</p>
                    <p>We noticed that most online file processing tools were either too expensive, too limited, or too complicated to use. Many required registration, showed intrusive ads, or had hidden fees.</p>
                    <p>So we built YUFILE – a platform that puts users first. Free, fast, secure, and simple.</p>
                </div>
            </div>
            <div class="order-first lg:order-last">
                <div class="relative rounded-2xl overflow-hidden aspect-square bg-gradient-to-br from-primary/10 to-primary/5 border border-gray-200 dark:border-dark-300">
                    <div class="absolute inset-0 flex items-center justify-center p-8">
                        <div class="text-8xl opacity-20">📄</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Values -->
        <div class="mb-16 lg:mb-20">
            <h2 class="text-3xl font-bold text-center text-gray-900 dark:text-white mb-8">Our Values</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300">
                    <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-2xl mb-4">🚀</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Fast & Efficient</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Process files in seconds, not minutes.</p>
                </div>
                <div class="p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300">
                    <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-2xl mb-4">🔒</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Privacy First</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Your files are processed securely and deleted automatically.</p>
                </div>
                <div class="p-6 rounded-xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300">
                    <div class="w-12 h-12 rounded-xl bg-primary/10 text-primary flex items-center justify-center text-2xl mb-4">❤️</div>
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-2">User Focused</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">No registration required for basic tools.</p>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="text-center bg-gradient-to-r from-primary/5 to-primary/10 rounded-2xl p-8 lg:p-12 border border-primary/20">
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 dark:text-white mb-4">Ready to get started?</h2>
            <p class="text-gray-600 dark:text-gray-400 mb-6">Join millions of users who trust YUFILE with their files.</p>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-600 transition-all hover:shadow-lg hover:shadow-primary/30" data-ripple>
                Start Processing
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                </svg>
            </a>
        </div>
    </div>
</section>
@endsection
