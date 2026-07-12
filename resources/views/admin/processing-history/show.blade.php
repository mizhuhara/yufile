@extends('admin.layouts.admin')

@section('admin_content')
<div>
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <nav class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400 mb-2">
                <a href="{{ route('admin.processing-history.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Processing History</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="text-gray-900 dark:text-white font-medium">#{{ $processingHistory->id }}</span>
            </nav>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Process Details</h1>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.processing-history.index') }}"
               class="px-4 py-2 bg-gray-200 dark:bg-dark-400 hover:bg-gray-300 dark:hover:bg-dark-500 text-gray-700 dark:text-gray-300 font-medium rounded-lg transition-colors">
                Back to List
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <!-- Processing Details Card -->
            <div class="bg-white dark:bg-dark-200 rounded-xl shadow-sm border border-gray-200 dark:border-dark-300 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Process Information</h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Tool Type</p>
                            <p class="font-medium text-gray-900 dark:text-white">{{ ucwords(str_replace('_', ' ', $processingHistory->tool_name)) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Status</p>
                            @if ($processingHistory->status === 'success')
                                <span class="inline-block mt-1 px-2 py-1 bg-green-100 dark:bg-green-900/20 text-green-600 dark:text-green-400 text-xs font-medium rounded">Success</span>
                            @else
                                <span class="inline-block mt-1 px-2 py-1 bg-red-100 dark:bg-red-900/20 text-red-600 dark:text-red-400 text-xs font-medium rounded">Failed</span>
                            @endif
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Created At</p>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $processingHistory->created_at->format('M d, Y H:i:s') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Updated At</p>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $processingHistory->updated_at->format('M d, Y H:i:s') }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Input File</p>
                            <p class="font-medium text-gray-900 dark:text-white break-all">{{ $processingHistory->input_file ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Output File</p>
                            <p class="font-medium text-gray-900 dark:text-white break-all">{{ $processingHistory->output_file_name ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Error Details -->
            @if ($processingHistory->error_message)
            <div class="bg-red-50 dark:bg-red-900/10 border border-red-200 dark:border-red-800 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-red-700 dark:text-red-400 mb-3 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Error Details
                </h3>
                <p class="text-sm text-red-600 dark:text-red-300 font-mono bg-white dark:bg-dark-300 p-4 rounded-lg">
                    {{ $processingHistory->error_message }}
                </p>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- User Info Card -->
            <div class="bg-white dark:bg-dark-200 rounded-xl shadow-sm border border-gray-200 dark:border-dark-300 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">User</h3>
                @if ($processingHistory->user)
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/20 rounded-full flex items-center justify-center">
                            <span class="text-lg font-semibold text-blue-600 dark:text-blue-400">{{ substr($processingHistory->user->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $processingHistory->user->name }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $processingHistory->user->email }}</p>
                            <a href="{{ route('admin.users.show', $processingHistory->user) }}" 
                               class="text-sm text-blue-600 dark:text-blue-400 hover:underline mt-1 inline-block">View Profile</a>
                        </div>
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400">User deleted</p>
                @endif
            </div>

            <!-- Action Card -->
            <div class="bg-white dark:bg-dark-200 rounded-xl shadow-sm border border-gray-200 dark:border-dark-300 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Actions</h3>
                <form method="POST" action="{{ route('admin.processing-history.destroy', $processingHistory) }}"
                      onsubmit="return confirm('Delete this processing record? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Delete Record
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
