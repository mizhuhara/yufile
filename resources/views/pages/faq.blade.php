@extends('layouts.app')

@section('title', 'Frequently Asked Questions')
@section('meta_description', 'Find answers to common questions about YUFILE, our tools, pricing, and features.')

@section('content')
<section class="py-16 lg:py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12 lg:mb-16">
            <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Frequently Asked Questions
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Find answers to the most common questions about YUFILE.
            </p>
        </div>

        <!-- FAQ Accordion -->
        <div class="space-y-4" x-data="{ open: null }">
            <!-- Question 1 -->
            <div class="rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
                <button 
                    @click="open = (open === 1 ? null : 1)" 
                    class="flex items-center justify-between w-full p-6 text-lg font-semibold text-left text-gray-900 dark:text-white"
                >
                    <span>What is YUFILE?</span>
                    <svg 
                        class="w-5 h-5 transition-transform duration-300"
                        :class="{ 'rotate-180': open === 1 }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div 
                    x-show="open === 1" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="px-6 pb-6 text-gray-600 dark:text-gray-400"
                    style="display: none;"
                >
                    <p>YUFILE is a free online platform that provides a suite of tools for processing various types of files, including PDFs, images, office documents, and archives. Our goal is to make file management easy, fast, and secure for everyone.</p>
                </div>
            </div>

            <!-- Question 2 -->
            <div class="rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
                <button 
                    @click="open = (open === 2 ? null : 2)" 
                    class="flex items-center justify-between w-full p-6 text-lg font-semibold text-left text-gray-900 dark:text-white"
                >
                    <span>Is YUFILE really free?</span>
                    <svg 
                        class="w-5 h-5 transition-transform duration-300"
                        :class="{ 'rotate-180': open === 2 }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div 
                    x-show="open === 2" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="px-6 pb-6 text-gray-600 dark:text-gray-400"
                    style="display: none;"
                >
                    <p>Yes, YUFILE offers a comprehensive free plan that allows you to use all basic tools with certain limitations on file size and daily usage. We also offer a Pro plan for advanced features and higher limits.</p>
                </div>
            </div>

            <!-- Question 3 -->
            <div class="rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
                <button 
                    @click="open = (open === 3 ? null : 3)" 
                    class="flex items-center justify-between w-full p-6 text-lg font-semibold text-left text-gray-900 dark:text-white"
                >
                    <span>Do I need to register to use YUFILE?</span>
                    <svg 
                        class="w-5 h-5 transition-transform duration-300"
                        :class="{ 'rotate-180': open === 3 }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div 
                    x-show="open === 3" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="px-6 pb-6 text-gray-600 dark:text-gray-400"
                    style="display: none;"
                >
                    <p>No, you do not need to register to use most of our basic tools. You can start processing your files immediately. However, registration for a free account or a Pro subscription unlocks additional benefits like file history, favorite tools, and higher processing limits.</p>
                </div>
            </div>

            <!-- Question 4 -->
            <div class="rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
                <button 
                    @click="open = (open === 4 ? null : 4)" 
                    class="flex items-center justify-between w-full p-6 text-lg font-semibold text-left text-gray-900 dark:text-white"
                >
                    <span>How does YUFILE ensure my files are secure?</span>
                    <svg 
                        class="w-5 h-5 transition-transform duration-300"
                        :class="{ 'rotate-180': open === 4 }"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div 
                    x-show="open === 4" 
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-2"
                    class="px-6 pb-6 text-gray-600 dark:text-gray-400"
                    style="display: none;"
                >
                    <p>We prioritize your privacy and security. All files uploaded to YUFILE are processed using secure connections and are automatically deleted from our servers after a short period, ensuring your data remains confidential.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
