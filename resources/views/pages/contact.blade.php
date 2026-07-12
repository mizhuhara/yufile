@extends('layouts.app')

@section('title', 'Contact Us')
@section('meta_description', 'Get in touch with YUFILE support for any questions, feedback, or inquiries.')

@section('content')
<section class="py-16 lg:py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-12 lg:mb-16">
            <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Contact Us
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                We're here to help! Send us a message and we'll get back to you as soon as possible.
            </p>
        </div>

        {{-- Flash Success --}}
        @if (session('success'))
            <div class="mb-8 p-4 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 flex items-start gap-3">
                <svg class="w-5 h-5 text-green-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm font-medium text-green-700 dark:text-green-400">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Contact Form & Info -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Form -->
            <div class="p-8 rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Send us a message</h2>
                <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="w-full px-4 py-3 rounded-xl border {{ $errors->has('name') ? 'border-red-400' : 'border-gray-300 dark:border-dark-300' }} bg-gray-50 dark:bg-dark-200 focus:ring-primary/50 focus:border-primary outline-none transition-all"
                               placeholder="Your Name" required>
                        @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="w-full px-4 py-3 rounded-xl border {{ $errors->has('email') ? 'border-red-400' : 'border-gray-300 dark:border-dark-300' }} bg-gray-50 dark:bg-dark-200 focus:ring-primary/50 focus:border-primary outline-none transition-all"
                               placeholder="your@example.com" required>
                        @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Subject</label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                               class="w-full px-4 py-3 rounded-xl border {{ $errors->has('subject') ? 'border-red-400' : 'border-gray-300 dark:border-dark-300' }} bg-gray-50 dark:bg-dark-200 focus:ring-primary/50 focus:border-primary outline-none transition-all"
                               placeholder="Subject of your message" required>
                        @error('subject') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Message</label>
                        <textarea id="message" name="message" rows="6"
                                  class="w-full px-4 py-3 rounded-xl border {{ $errors->has('message') ? 'border-red-400' : 'border-gray-300 dark:border-dark-300' }} bg-gray-50 dark:bg-dark-200 focus:ring-primary/50 focus:border-primary outline-none transition-all resize-y"
                                  placeholder="Your message...">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <button type="submit" class="w-full inline-flex justify-center items-center gap-2 px-6 py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-600 transition-all hover:shadow-lg hover:shadow-primary/30" data-ripple>
                            Send Message
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="space-y-8 p-8 rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Our Details</h2>
                <div class="space-y-4">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Email Support</h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            For general inquiries and support, email us at:
                            <a href="mailto:support@yufile.com" class="text-primary hover:underline">support@yufile.com</a>
                        </p>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Address</h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            YUFILE Headquarters <br>
                            Jakarta, Indonesia
                        </p>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Business Hours</h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            Monday - Friday: 9:00 AM - 5:00 PM (GMT+7)
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
