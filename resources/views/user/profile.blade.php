@extends('layouts.app')

@section('title', 'Profile Settings')
@section('meta_description', 'Manage your YUFILE user profile, update personal information and account settings.')

@section('content')
<section class="py-16 lg:py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 lg:mb-16">
            <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Profile Settings
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Update your personal information and account settings.
            </p>
        </div>

        <div class="p-8 rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
            <form action="#" method="POST" class="space-y-6">
                @csrf
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name</label>
                    <input type="text" id="name" name="name" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-dark-300 bg-gray-50 dark:bg-dark-200 focus:ring-primary/50 focus:border-primary outline-none transition-all" value="John Doe" required>
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email Address</label>
                    <input type="email" id="email" name="email" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-dark-300 bg-gray-50 dark:bg-dark-200 focus:ring-primary/50 focus:border-primary outline-none transition-all" value="john.doe@example.com" required>
                </div>

                <!-- Password (Optional change) -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">New Password</label>
                    <input type="password" id="password" name="password" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-dark-300 bg-gray-50 dark:bg-dark-200 focus:ring-primary/50 focus:border-primary outline-none transition-all" placeholder="••••••••">
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Leave blank to keep current password.</p>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Confirm New Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-dark-300 bg-gray-50 dark:bg-dark-200 focus:ring-primary/50 focus:border-primary outline-none transition-all" placeholder="••••••••">
                </div>

                <div>
                    <button type="submit" class="inline-flex justify-center items-center gap-2 px-6 py-3 rounded-xl bg-primary text-white font-semibold hover:bg-primary-600 transition-all hover:shadow-lg hover:shadow-primary/30" data-ripple>
                        Save Changes
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
