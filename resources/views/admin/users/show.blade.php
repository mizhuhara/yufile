@extends('layouts.app')

@section('title', 'User Details - Admin')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-dark-100">
    <!-- Header -->
    <div class="bg-white dark:bg-dark-200 border-b border-gray-200 dark:border-dark-300 sticky top-16 z-40">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $user->email }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.users.edit', $user) }}" class="px-4 py-2 rounded-lg bg-primary text-white hover:bg-primary-600 transition-colors text-sm font-medium">
                        Edit User
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-lg text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-dark-300 hover:bg-gray-200 dark:hover:bg-dark-300/80 transition-colors text-sm font-medium">
                        Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- User Info -->
            <div class="md:col-span-2">
                <div class="p-6 rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Account Information</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Full Name</label>
                            <p class="text-gray-900 dark:text-white mt-1">{{ $user->name }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Email Address</label>
                            <p class="text-gray-900 dark:text-white mt-1">{{ $user->email }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Account Status</label>
                            <p class="mt-1">
                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold @if($user->deleted_at) bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 @else bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 @endif">
                                    @if($user->deleted_at) Inactive @else Active @endif
                                </span>
                            </p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Member Since</label>
                            <p class="text-gray-900 dark:text-white mt-1">{{ $user->created_at->format('F d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div>
                <div class="p-6 rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Activity</h2>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Files Uploaded</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $user->userFiles()->count() ?? 0 }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Processing Done</p>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $user->processingHistories()->count() ?? 0 }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Last Active</p>
                            <p class="text-sm text-gray-900 dark:text-white mt-1">{{ $user->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
