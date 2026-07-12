@extends('layouts.app')

@section('title', 'Account Settings')
@section('meta_description', 'Manage your YUFILE account settings, including subscriptions, security, and preferences.')

@section('content')
<section class="py-16 lg:py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 lg:mb-16">
            <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Account Settings
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Manage your subscription, security, and other account preferences.
            </p>
        </div>

        <div class="space-y-8">
            <!-- Subscription Settings -->
            <div class="p-8 rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Subscription</h2>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">Current Plan: Free</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Upgrade to Pro for more features.</p>
                    </div>
                    <a href="{{ route('pricing') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-primary text-white text-sm font-semibold hover:bg-primary-600 transition-all" data-ripple>
                        Upgrade Plan
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
                <hr class="border-gray-200 dark:border-dark-300 my-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">Billing Information</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Update your payment details.</p>
                    </div>
                    <a href="#" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-300 dark:border-dark-300 bg-gray-50 dark:bg-dark-200 text-gray-900 dark:text-white text-sm font-semibold hover:bg-gray-100 dark:hover:bg-dark-300 transition-all">
                        Edit Billing
                    </a>
                </div>
            </div>

            <!-- Security Settings -->
            <div class="p-8 rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Security</h2>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">Two-Factor Authentication</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Add an extra layer of security to your account.</p>
                    </div>
                    <button type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-300 dark:border-dark-300 bg-gray-50 dark:bg-dark-200 text-gray-900 dark:text-white text-sm font-semibold hover:bg-gray-100 dark:hover:bg-dark-300 transition-all">
                        Enable 2FA
                    </button>
                </div>
                <hr class="border-gray-200 dark:border-dark-300 my-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">Connected Devices</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Manage devices logged into your account.</p>
                    </div>
                    <button type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-300 dark:border-dark-300 bg-gray-50 dark:bg-dark-200 text-gray-900 dark:text-white text-sm font-semibold hover:bg-gray-100 dark:hover:bg-dark-300 transition-all">
                        View Devices
                    </button>
                </div>
            </div>

            <!-- Delete Account -->
            <div class="p-8 rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Danger Zone</h2>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-lg font-semibold text-red-600 dark:text-red-500">Delete Account</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Permanently delete your YUFILE account and all associated data.</p>
                    </div>
                    <button type="button" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-red-500 text-white text-sm font-semibold hover:bg-red-600 transition-all" data-ripple>
                        Delete Account
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
