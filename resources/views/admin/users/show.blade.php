@extends('admin.layouts.admin')

@section('admin_content')
<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <nav class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 mb-2">
                <a href="{{ route('admin.users.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Users</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="text-gray-900 dark:text-white font-medium">{{ $user->name }}</span>
            </nav>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">User Profile</h1>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.users.edit', $user) }}" 
               class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                </svg>
                Edit User
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- User Info Card -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white dark:bg-dark-200 rounded-xl shadow-sm border border-gray-200 dark:border-dark-300 p-6 text-center">
                <div class="w-24 h-24 bg-blue-100 dark:bg-blue-900/20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ substr($user->name, 0, 1) }}</span>
                </div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h2>
                <p class="text-gray-500 dark:text-gray-400 mb-6">{{ $user->email }}</p>
                
                <div class="flex flex-wrap justify-center gap-2 mb-6">
                    @if ($user->is_admin)
                        <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 text-xs font-medium rounded">Admin</span>
                    @endif
                    @if ($user->subscription)
                        <span class="px-2 py-1 bg-green-100 dark:bg-green-900/20 text-green-600 dark:text-green-400 text-xs font-medium rounded">
                            {{ $user->subscription->plan }}
                        </span>
                    @else
                        <span class="px-2 py-1 bg-gray-100 dark:bg-dark-400 text-gray-600 dark:text-gray-400 text-xs font-medium rounded">Free Plan</span>
                    @endif
                </div>
            </div>

            <!-- Stats Card -->
            <div class="bg-white dark:bg-dark-200 rounded-xl shadow-sm border border-gray-200 dark:border-dark-300 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Usage Statistics</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-dark-300 rounded-lg">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Total Files</span>
                        <span class="font-semibold text-gray-900 dark:text-white">{{ $stats['total_files'] }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-dark-300 rounded-lg">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Storage Used</span>
                        <span class="font-semibold text-gray-900 dark:text-white">{{ number_format($stats['storage_used'] / 1024 / 1024, 2) }} MB</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-dark-300 rounded-lg">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Total Processes</span>
                        <span class="font-semibold text-gray-900 dark:text-white">{{ $stats['total_processes'] }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-dark-300 rounded-lg">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Success Rate</span>
                        <span class="font-semibold {{ $stats['success_rate'] >= 80 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $stats['success_rate'] }}%
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Activity -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Recent Processing History -->
            <div class="bg-white dark:bg-dark-200 rounded-xl shadow-sm border border-gray-200 dark:border-dark-300 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-dark-300 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Activity</h3>
                    <a href="{{ route('admin.processing-history.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">All History</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-dark-300">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tool</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-dark-300">
                            @forelse ($user->processingHistory as $process)
                                <tr class="hover:bg-gray-50 dark:hover:bg-dark-300/50">
                                    <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                        {{ ucwords(str_replace('_', ' ', $process->tool_name)) }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if ($process->status === 'success')
                                            <span class="px-2 py-1 bg-green-100 dark:bg-green-900/20 text-green-600 dark:text-green-400 text-xs font-medium rounded">Success</span>
                                        @else
                                            <span class="px-2 py-1 bg-red-100 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-xs font-medium rounded">Failed</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                        {{ $process->created_at->diffForHumans() }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="{{ route('admin.processing-history.show', $process) }}" 
                                           class="text-blue-600 dark:text-blue-400 hover:underline text-sm font-medium">Details</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                        No processing history available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
