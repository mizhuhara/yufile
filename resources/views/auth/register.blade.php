@extends('layouts.app')

@section('title', 'Register')
@section('meta_description', 'Register for a free YUFILE account to unlock more features and manage your files.')

@section('content')
<section class="py-16 lg:py-24 flex items-center justify-center min-h-screen-minus-navbar">
    <div class="max-w-md w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8 lg:mb-12">
            <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                Join YUFILE for Free
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400">
                Create your account in seconds
            </p>
        </div>

        <div class="p-8 rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
            <form action="{{ route('register') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name</label>
                    <input type="text" id="name" name="name" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-dark-300 bg-gray-50 dark:bg-dark-200 focus:ring-primary/50 focus:border-primary outline-none transition-all" placeholder="Your Full Name" required autofocus>
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                    <input type="email" id="email" name="email" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-dark-300 bg-gray-50 dark:bg-dark-200 focus:ring-primary/50 focus:border-primary outline-none transition-all" placeholder="your@example.com" required>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password</label>
                    <input type="password" id="password" name="password" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-dark-300 bg-gray-50 dark:bg-dark-200 focus:ring-primary/50 focus:border-primary outline-none transition-all" placeholder="••••••••" required>
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-dark-300 bg-gray-50 dark:bg-dark-200 focus:ring-primary/50 focus:border-primary outline-none transition-all" placeholder="••••••••" required>
                </div>
                <div>
                    <button type="submit" class="w-full inline-flex justify-center items-center gap-2 px-6 py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-600 transition-all hover:shadow-lg hover:shadow-primary/30" data-ripple>
                        Register
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </button>
                </div>
            </form>

            <p class="mt-8 text-center text-sm text-gray-600 dark:text-gray-400">
                Already have an account? 
                <a href="{{ route('login') }}" class="font-medium text-primary hover:text-primary-600 transition-colors">Log in</a>
            </p>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .min-h-screen-minus-navbar {
        min-height: calc(100vh - 4rem); /* Adjust for navbar height, approx 64px = 4rem */
    }
    @media (min-width: 1024px) {
        .min-h-screen-minus-navbar {
            min-height: calc(100vh - 5rem); /* Adjust for larger navbar on desktop */
        }
    }
</style>
@endpush
