@extends('layouts.app')

@section('title', 'Contact Details - Admin')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-dark-100">
    <!-- Header -->
    <div class="bg-white dark:bg-dark-200 border-b border-gray-200 dark:border-dark-300 sticky top-16 z-40">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Contact Message</h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $contact->created_at->format('F d, Y') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 transition-colors text-sm font-medium" onclick="return confirm('Delete this message?')">
                            Delete
                        </button>
                    </form>
                    <a href="{{ route('admin.contacts.index') }}" class="px-4 py-2 rounded-lg text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-dark-300 hover:bg-gray-200 dark:hover:bg-dark-300/80 transition-colors text-sm font-medium">
                        Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="p-8 rounded-xl bg-white dark:bg-dark-200 border border-gray-200 dark:border-dark-300 shadow-sm">
            <!-- Sender Info -->
            <div class="pb-6 border-b border-gray-200 dark:border-dark-300 mb-6">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Name</label>
                        <p class="text-gray-900 dark:text-white mt-1 text-lg">{{ $contact->name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Email</label>
                        <p class="text-gray-900 dark:text-white mt-1 text-lg">
                            <a href="mailto:{{ $contact->email }}" class="text-primary hover:text-primary-600">{{ $contact->email }}</a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Subject -->
            <div class="mb-6">
                <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Subject</label>
                <p class="text-gray-900 dark:text-white mt-1 text-lg font-semibold">{{ $contact->subject }}</p>
            </div>

            <!-- Message -->
            <div>
                <label class="text-sm font-medium text-gray-600 dark:text-gray-400">Message</label>
                <div class="text-gray-900 dark:text-white mt-3 leading-relaxed whitespace-pre-wrap">{{ $contact->message }}</div>
            </div>

            <!-- Reply Action -->
            <div class="mt-8 pt-6 border-t border-gray-200 dark:border-dark-300">
                <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-primary text-white hover:bg-primary-600 transition-colors font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Reply via Email
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
