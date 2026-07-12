@extends('layouts.app')

@section('title', 'Pricing')
@section('meta_description', 'Simple, transparent pricing for YUFILE. Free plan available, upgrade for more features.')

@section('content')
<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12 lg:mb-16">
            <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Simple, Transparent Pricing
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Choose the plan that's right for you. All plans include free features.
            </p>
        </div>

        <!-- Pricing Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 max-w-4xl mx-auto">
            <!-- Free Plan -->
            <div class="relative rounded-2xl border border-gray-200 dark:border-dark-300 p-8 bg-white dark:bg-dark-100 shadow-sm hover:shadow-lg transition-all duration-300">
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Free</h3>
                    <div class="flex items-baseline">
                        <span class="text-4xl font-bold text-gray-900 dark:text-white">$0</span>
                        <span class="text-gray-500 dark:text-gray-400 ml-2">/ month</span>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Perfect for occasional use</p>
                </div>
                <ul class="space-y-3 mb-8">
                    <li class="flex items-center gap-3 text-sm">
                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>All basic tools available</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm">
                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>File size limit: 50MB</span>
                    </li>
                    <li class="flex items-center gap-3 text-sm">
                        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>No registration required</span>
                    </li>
                </ul>
                <a href="{{ route('home') }}" class="w-full inline-flex justify-center items-center px-4 py-3 rounded-xl bg-gray-100 dark:bg-dark-200 text-gray-900 dark:text-white font-semibold hover:bg-gray-200 dark:hover:bg-dark-300 transition-all">
                    Start Free
                </a>
            </div>

            <!-- Pro Plan -->
            <div class="relative rounded-2xl border-2 border-primary bg-gradient-to-b from-white to-gray-50 dark:from-dark dark:to-dark-200 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="absolute top-0 right-0">
                    <span class="inline-block bg-primary text-white text-xs font-semibold px-4 py-2 rounded-bl-xl rounded-tr-xl">Popular</span>
                </div>
                <div class="p-8">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Pro</h3>
                        <div class="flex items-baseline">
                            <span class="text-4xl font-bold text-gray-900 dark:text-white">$9</span>
                            <span class="text-gray-500 dark:text-gray-400 ml-2">/ month</span>
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">For professionals & businesses</p>
                    </div>
                    <ul class="space-y-3 mb-8">
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>All free features included</span>
                        </li>
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>File size limit: 1GB</span>
                        </li>
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Priority processing</span>
                        </li>
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>No ads</span>
                        </li>
                        <li class="flex items-center gap-3 text-sm">
                            <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Advanced tools</span>
                        </li>
                    </ul>
                    <a href="{{ route('register') }}" class="w-full inline-flex justify-center items-center gap-2 px-4 py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-600 transition-all hover:shadow-lg hover:shadow-primary/30" data-ripple>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                        Get Started
                    </a>
                </div>
            </div>
        </div>

        <!-- FAQ -->
        <div class="mt-16 max-w-3xl mx-auto">
            <h2 class="text-2xl font-bold text-center text-gray-900 dark:text-white mb-8">Frequently Asked Questions</h2>
            <div class="space-y-4">
                <div class="border border-gray-200 dark:border-dark-300 rounded-xl p-6">
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Is there really a free plan?</h3>
                    <p class="text-gray-600 dark:text-gray-400">Yes! All basic tools are free to use with a 50MB file size limit.</p>
                </div>
                <div class="border border-gray-200 dark:border-dark-300 rounded-xl p-6">
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Can I cancel anytime?</h3>
                    <p class="text-gray-600 dark:text-gray-400">Absolutely. Cancel your Pro subscription anytime with no questions asked.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
