@extends('admin.layouts.app')

@section('title', 'Contact Messages - Admin')
@section('admin_title', 'Contact Messages')
@section('admin_subtitle', 'View all contact form submissions')

@section('admin_actions')
<a href="{{ route('admin.dashboard') }}" class="inline-flex px-4 py-2 rounded-lg text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-dark-300 hover:bg-gray-200 dark:hover:bg-dark-300/80 transition-colors text-sm font-medium">
    ← Back
</a>
@endsection

@section('admin_content')
<!-- Filters -->
<div class="mb-6">
    <input 
        type="text" 
        placeholder="Search by name or email..." 
        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-dark-300 bg-white dark:bg-dark-200 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none transition-all"
    >
</div>

<!-- Desktop Table -->
<div class="hidden md:block rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 dark:bg-dark-300 border-b border-gray-200 dark:border-dark-300">
            <tr>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Name</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Email</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Subject</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Date</th>
                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-dark-300">
            @forelse($contacts as $contact)
                <tr class="hover:bg-gray-50 dark:hover:bg-dark-300/50 transition-colors">
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-900 dark:text-white">{{ $contact->name }}</p>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $contact->email }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $contact->subject }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                        {{ $contact->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.contacts.show', $contact) }}" class="px-3 py-1 text-xs font-medium rounded-lg bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-200 dark:hover:bg-blue-900/50 transition-colors">
                                View
                            </a>
                            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 text-xs font-medium rounded-lg bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 hover:bg-red-200 dark:hover:bg-red-900/50 transition-colors" onclick="return confirm('Delete this message?')">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                        No contact messages found
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Mobile Card View -->
<div class="md:hidden space-y-4">
    @forelse($contacts as $contact)
        <div class="p-4 rounded-lg bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm">
            <div class="mb-3">
                <p class="font-semibold text-gray-900 dark:text-white">{{ $contact->name }}</p>
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $contact->email }}</p>
            </div>
            <p class="text-sm font-medium text-gray-900 dark:text-white mb-3">{{ $contact->subject }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-4">{{ $contact->created_at->format('M d, Y') }}</p>
            <div class="flex gap-2">
                <a href="{{ route('admin.contacts.show', $contact) }}" class="flex-1 px-3 py-2 text-xs font-medium rounded-lg bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 hover:bg-blue-200 dark:hover:bg-blue-900/50 transition-colors text-center">
                    View
                </a>
                <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-3 py-2 text-xs font-medium rounded-lg bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 hover:bg-red-200 dark:hover:bg-red-900/50 transition-colors" onclick="return confirm('Delete this message?')">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="p-12 text-center text-gray-500 dark:text-gray-400 rounded-lg bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300">
            <p>No contact messages found</p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if($contacts->hasPages())
    <div class="mt-6">
        {{ $contacts->links() }}
    </div>
@endif
@endsection
