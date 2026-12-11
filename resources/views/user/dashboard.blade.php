@extends('layouts.app')

@section('title', 'Dashboard')
@section('meta_description', 'Your YUFILE dashboard - manage your files, view history, and access exclusive features.')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-dark-100">
    <!-- Header -->
    <div class="fixed top-20 left-0 right-0 bg-white dark:bg-dark-200 border-b border-gray-200 dark:border-dark-300 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1 text-sm">Welcome, {{ Auth::user()->name }}</p>
            </div>
        </div>
    </div>

    <!-- Spacer for fixed header -->
    <div class="h-28"></div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Tabs Navigation -->
        <div class="flex gap-1 mb-8 border-b border-gray-200 dark:border-dark-300">
            <a href="{{ route('dashboard') }}" class="px-4 py-3 text-sm font-medium rounded-t-lg text-primary bg-primary/10 border-b-2 border-primary">
                Overview
            </a>
            <a href="{{ route('dashboard.history') }}" class="px-4 py-3 text-sm font-medium rounded-t-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-300">
                History
            </a>
            <a href="{{ route('dashboard.favorites') }}" class="px-4 py-3 text-sm font-medium rounded-t-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-300">
                Favorites
            </a>
            <a href="{{ route('dashboard.profile') }}" class="px-4 py-3 text-sm font-medium rounded-t-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-300">
                Profile
            </a>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="p-6 rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-400">Total Uploads</h3>
                    <span class="text-2xl">📁</span>
                </div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $totalUploads ?? 0 }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">files uploaded</p>
            </div>

            <div class="p-6 rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-400">Processing Done</h3>
                    <span class="text-2xl">✅</span>
                </div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $successfulProcessing ?? 0 }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">completed successfully</p>
            </div>

            <div class="p-6 rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-400">Favorite Tools</h3>
                    <span class="text-2xl">⭐</span>
                </div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $favoriteCount ?? 0 }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">bookmarked tools</p>
            </div>
        </div>

        <!-- Quick Tools Section -->
        <div class="mb-12">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Quick Access Tools</h2>
                <a href="{{ route('tools') }}" class="text-sm text-primary hover:text-primary-600 font-medium">View All →</a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                <a href="{{ route('tools.pdf.merge') }}" class="group p-4 rounded-lg bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-md transition-all text-center">
                    <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">📑</div>
                    <p class="text-xs font-semibold text-gray-900 dark:text-white line-clamp-2">Merge PDF</p>
                </a>
                <a href="{{ route('tools.pdf.compress') }}" class="group p-4 rounded-lg bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-md transition-all text-center">
                    <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">🗜️</div>
                    <p class="text-xs font-semibold text-gray-900 dark:text-white line-clamp-2">Compress PDF</p>
                </a>
                <a href="{{ route('tools.image.compress') }}" class="group p-4 rounded-lg bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-md transition-all text-center">
                    <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">📉</div>
                    <p class="text-xs font-semibold text-gray-900 dark:text-white line-clamp-2">Compress Image</p>
                </a>
                <a href="{{ route('tools.image.resize') }}" class="group p-4 rounded-lg bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 hover:border-primary hover:shadow-md transition-all text-center">
                    <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">📐</div>
                    <p class="text-xs font-semibold text-gray-900 dark:text-white line-clamp-2">Resize Image</p>
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div>
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-bold text-gray-900 dark:text-white">Recent Activity</h2>
                <a href="{{ route('dashboard.history') }}" class="text-sm text-primary hover:text-primary-600 font-medium">View All →</a>
            </div>
            <div class="rounded-lg bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm overflow-hidden">
                @forelse($recentActivity as $activity)
                    <div class="p-4 sm:p-6 flex items-center gap-4 border-b border-gray-200 dark:border-dark-300 last:border-b-0 hover:bg-gray-50 dark:hover:bg-dark-300 transition-colors">
                        <div class="flex-shrink-0 w-12 h-12 rounded-lg bg-primary/10 text-primary flex items-center justify-center text-lg">
                            @if(str_contains($activity->tool_name, 'pdf'))
                                📄
                            @elseif(str_contains($activity->tool_name, 'image'))
                                🖼️
                            @elseif(str_contains($activity->tool_name, 'zip'))
                                📦
                            @else
                                📝
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-gray-900 dark:text-white truncate">{{ $activity->tool_name }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $activity->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="inline-flex px-2 py-1 rounded text-xs font-semibold
                            @if($activity->status === 'success')
                                bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400
                            @else
                                bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400
                            @endif
                        ">
                            {{ ucfirst($activity->status) }}
                        </span>
                    </div>
                @empty
                    <div class="p-12 text-center text-gray-500 dark:text-gray-400">
                        <p>No activity yet. Start by processing a file!</p>
                        <a href="{{ route('tools') }}" class="inline-block mt-4 px-4 py-2 rounded-lg bg-primary text-white hover:bg-primary-600 transition-colors text-sm font-medium">
                            Go to Tools
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
