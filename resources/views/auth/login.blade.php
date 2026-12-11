@extends('layouts.app')

@section('title', 'Login')
@section('meta_description', 'Login to your YUFILE account to access your dashboard, file history, and favorite tools.')

@section('content')
<section class="relative py-16 lg:py-24 flex items-center justify-center min-h-screen-minus-navbar overflow-hidden">
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-20 -left-32 w-72 h-72 bg-primary/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 -right-32 w-72 h-72 bg-primary/10 rounded-full blur-3xl"></div>
    </div>
    <div class="relative max-w-md w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h1 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-3">
                Welcome Back
            </h1>
            <p class="text-gray-600 dark:text-gray-400">
                Log in to continue to YUFILE
            </p>
        </div>

        <div class="p-8 rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-lg">
            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                    <input type="email" id="email" name="email" class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-dark-300 bg-gray-50 dark:bg-dark-100 focus:ring-primary/50 focus:border-primary outline-none transition-all" placeholder="your@example.com" required autofocus>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password</label>
                    <input type="password" id="password" name="password" class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-dark-300 bg-gray-50 dark:bg-dark-100 focus:ring-primary/50 focus:border-primary outline-none transition-all" placeholder="••••••••" required>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded dark:bg-dark-200 dark:border-dark-300">
                        <label for="remember_me" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">Remember me</label>
                    </div>
                    <a href="#" class="text-sm font-medium text-primary hover:text-primary-600 transition-colors">Forgot your password?</a>
                </div>
                <div>
                    <button type="submit" class="w-full inline-flex justify-center items-center gap-2 px-6 py-3 rounded-lg bg-primary text-white font-semibold hover:bg-primary-600 transition-all hover:shadow-lg hover:shadow-primary/30">
                        Log In
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </button>
                </div>
            </form>

            <p class="mt-8 text-center text-sm text-gray-600 dark:text-gray-400">
                Don't have an account? 
                <a href="{{ route('register') }}" class="font-medium text-primary hover:text-primary-600 transition-colors">Register for free</a>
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
