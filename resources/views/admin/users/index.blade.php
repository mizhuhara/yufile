@extends('admin.layouts.admin')

@section('admin_content')
<div>
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">User Management</h1>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white dark:bg-dark-200 rounded-xl shadow-sm border border-gray-200 dark:border-dark-300 p-6 mb-8">
        <form method="GET" class="flex flex-col sm:flex-row gap-4">
            <!-- Search -->
            <div class="flex-1">
                <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Search Users</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                           class="pl-10 w-full px-4 py-2 border border-gray-300 dark:border-dark-400 rounded-lg bg-white dark:bg-dark-300 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                           placeholder="Search by name or email...">
                </div>
            </div>

            <!-- Filter -->
            <div>
                <label for="filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Filter</label>
                <select name="filter" id="filter" 
                        class="w-full sm:w-40 px-4 py-2 border border-gray-300 dark:border-dark-400 rounded-lg bg-white dark:bg-dark-300 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                    <option value="">All Users</option>
                    <option value="admin" {{ request('filter') === 'admin' ? 'selected' : '' }}>Admin Users</option>
                    <option value="premium" {{ request('filter') === 'premium' ? 'selected' : '' }}>Premium Users</option>
                    <option value="active" {{ request('filter') === 'active' ? 'selected' : '' }}>Active Users</option>
                </select>
            </div>

            <!-- Actions -->
            <div class="flex items-end gap-2">
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                    Apply Filters
                </button>
                <a href="{{ route('admin.users.index') }}"
                   class="px-4 py-2 bg-gray-200 dark:bg-dark-400 hover:bg-gray-300 dark:hover:bg-dark-500 text-gray-700 dark:text-gray-300 font-medium rounded-lg transition-colors">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white dark:bg-dark-200 rounded-xl shadow-sm border border-gray-200 dark:border-dark-300 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-dark-300">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Subscription</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Files</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Processes</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Joined</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-dark-300">
                    @forelse ($users as $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-dark-300/50">
                            <!-- User Info -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/20 rounded-full flex items-center justify-center">
                                        <span class="text-sm font-semibold text-blue-600 dark:text-blue-400">{{ substr($user->name, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <p class="font-medium text-gray-900 dark:text-white">{{ $user->name }}</p>
                                            @if ($user->is_admin)
                                                <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 text-xs font-medium rounded">Admin</span>
                                            @endif
                                        </div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Subscription -->
                            <td class="px-6 py-4">
                                @if ($user->subscription)
                                    @if ($user->subscription->status === 'active')
                                        <span class="px-2 py-1 bg-green-100 dark:bg-green-900/20 text-green-600 dark:text-green-400 text-xs font-medium rounded">{{ $user->subscription->plan }}</span>
                                    @else
                                        <span class="px-2 py-1 bg-gray-100 dark:bg-dark-400 text-gray-600 dark:text-gray-400 text-xs font-medium rounded">{{ $user->subscription->plan }}</span>
                                    @endif
                                @else
                                    <span class="px-2 py-1 bg-gray-100 dark:bg-dark-400 text-gray-600 dark:text-gray-400 text-xs font-medium rounded">Free</span>
                                @endif
                            </td>

                            <!-- Files -->
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                {{ $user->files()->count() }}
                            </td>

                            <!-- Processes -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm text-gray-900 dark:text-white">{{ $user->processingHistory()->count() }}</span>
                                    @php
                                        $success_count = $user->processingHistory()->where('status', 'success')->count();
                                        $total_count = $user->processingHistory()->count();
                                        $success_rate = $total_count > 0 ? round(($success_count / $total_count) * 100) : 0;
                                    @endphp
                                    <span class="text-xs {{ $success_rate >= 80 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                        {{ $success_rate }}%
                                    </span>
                                </div>
                            </td>

                            <!-- Joined Date -->
                            <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.users.show', $user) }}"
                                       class="px-3 py-1.5 bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-900/30 text-sm font-medium rounded-lg transition-colors">
                                        View
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="px-3 py-1.5 bg-gray-50 dark:bg-dark-400 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-500 text-sm font-medium rounded-lg transition-colors">
                                        Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="text-gray-500 dark:text-gray-400">
                                    <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 13a4 4 0 100-8 4 4 0 000 8z"></path>
                                    </svg>
                                    <p class="text-lg font-medium">No users found</p>
                                    <p class="text-sm mt-1">Try adjusting your search or filters</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($users->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 dark:border-dark-300">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
