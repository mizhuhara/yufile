@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-dark-100">
    <div class="lg:flex">
        <aside class="lg:fixed lg:top-20 lg:bottom-0 lg:left-0 lg:w-72 bg-white dark:bg-dark-200 border-r border-gray-200 dark:border-dark-300 z-30">
            <div class="p-6 border-b border-gray-200 dark:border-dark-300">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Admin Panel</p>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mt-1">YUFILE</h2>
            </div>
            <nav class="p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-primary/10 text-primary' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-300' }}">
                    <span>📊</span> Dashboard
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-primary/10 text-primary' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-300' }}">
                    <span>👥</span> Users
                </a>
                <a href="{{ route('admin.processing-history.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.processing-history.*') ? 'bg-primary/10 text-primary' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-300' }}">
                    <span>🧾</span> Processing History
                </a>
                <a href="{{ route('admin.contacts.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.contacts.*') ? 'bg-primary/10 text-primary' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-300' }}">
                    <span>✉️</span> Messages
                </a>
                <a href="{{ route('admin.faqs.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.faqs.*') ? 'bg-primary/10 text-primary' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-300' }}">
                    <span>❓</span> FAQs
                </a>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-primary/10 text-primary' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-300' }}">
                    <span>⚙️</span> Settings
                </a>
            </nav>
            <div class="p-4 border-t border-gray-200 dark:border-dark-300 lg:absolute lg:bottom-0 lg:left-0 lg:right-0">
                <a href="{{ route('home') }}" class="block px-4 py-3 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-300 transition-colors">← Back to Site</a>
            </div>
        </aside>

        <main class="lg:ml-72 flex-1">
            <div class="bg-white dark:bg-dark-200 border-b border-gray-200 dark:border-dark-300 sticky top-16 z-20">
                <div class="px-4 sm:px-6 lg:px-8 py-5">
                    <nav class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-primary">Admin</a>
                        <span class="mx-2">/</span>
                        <span class="text-gray-900 dark:text-white">@yield('admin_title', 'Dashboard')</span>
                    </nav>
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 dark:text-white">@yield('admin_title', 'Dashboard')</h1>
                            <p class="text-gray-600 dark:text-gray-400 mt-1">@yield('admin_subtitle', 'Manage your application')</p>
                        </div>
                        <div>@yield('admin_actions')</div>
                    </div>
                </div>
            </div>

            <div class="px-4 sm:px-6 lg:px-8 py-8">
                @yield('admin_content')
            </div>
        </main>
    </div>
</div>
@endsection
