@extends('admin.layouts.app')

@section('title', 'Manage Users - Admin')
@section('admin_title', 'Manage Users')
@section('admin_subtitle', 'View and manage all user accounts')

@section('admin_actions')
<a href="{{ route('admin.dashboard') }}" class="inline-flex px-4 py-2 rounded-lg text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-dark-300 hover:bg-gray-200 dark:hover:bg-dark-300/80 transition-colors text-sm font-medium">
    ← Back
</a>
@endsection

@section('admin_content')
<!-- Search & Filter -->
<div class="mb-6 flex flex-col sm:flex-row gap-4">
    <input 
        type="text" 
        placeholder="Search by name or email..." 
        class="flex-1 px-4 py-2 rounded-lg border border-gray-300 dark:border-dark-300 bg-white dark:bg-dark-200 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
        id="searchInput"
    >
    <select class="px-4 py-2 rounded-lg border border-gray-300 dark:border-dark-300 bg-white dark:bg-dark-200 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all">
        <option value="">All Status</option>
        <option value="active">Active</option>
        <option value="inactive">Inactive</option>
    </select>
</div>

<!-- Desktop Table -->
<div class="hidden md:block rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 dark:bg-dark-300 border-b border-gray-200 dark:border-dark-300">
            <tr>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Name</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Email</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Status</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Joined</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-dark-300">
            @forelse($users as $user)
                <tr class="hover:bg-gray-50 dark:hover:bg-dark-300/50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                                <span class="text-sm font-semibold text-primary">{{ substr($user->name, 0, 1) }}</span>
                            </div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $user->name }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold @if($user->deleted_at) bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 @else bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 @endif">
                            @if($user->deleted_at) Inactive @else Active @endif
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                        {{ $user->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.users.show', $user) }}" class="px-3 py-1 text-xs font-medium rounded-lg bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-200 dark:hover:bg-blue-900/50 transition-colors">
                                View
                            </a>
                            <a href="{{ route('admin.users.edit', $user) }}" class="px-3 py-1 text-xs font-medium rounded-lg bg-gray-100 dark:bg-dark-300 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-dark-300/80 transition-colors">
                                Edit
                            </a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                        No users found
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Mobile Card View -->
<div class="md:hidden space-y-4">
    @forelse($users as $user)
        <div class="p-4 rounded-lg bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                        <span class="text-sm font-semibold text-primary">{{ substr($user->name, 0, 1) }}</span>
                    </div>
                    <div class="min-w-0">
                        <p class="font-semibold text-gray-900 dark:text-white truncate">{{ $user->name }}</p>
                        <p class="text-xs text-gray-600 dark:text-gray-400 truncate">{{ $user->email }}</p>
                    </div>
                </div>
                <span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold flex-shrink-0 @if($user->deleted_at) bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 @else bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 @endif">
                    @if($user->deleted_at) Inactive @else Active @endif
                </span>
            </div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">Joined {{ $user->created_at->format('M d, Y') }}</p>
            <div class="flex gap-2">
                <a href="{{ route('admin.users.show', $user) }}" class="flex-1 px-3 py-2 text-xs font-medium rounded-lg bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-200 dark:hover:bg-blue-900/50 transition-colors text-center">
                    View
                </a>
                <a href="{{ route('admin.users.edit', $user) }}" class="flex-1 px-3 py-2 text-xs font-medium rounded-lg bg-gray-100 dark:bg-dark-300 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-dark-300/80 transition-colors text-center">
                    Edit
                </a>
            </div>
        </div>
    @empty
        <div class="p-12 text-center text-gray-500 dark:text-gray-400 rounded-lg bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300">
            <p>No users found</p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($users->hasPages())
    <div class="mt-6">
        {{ $users->links() }}
    </div>
@endif
@endsection
