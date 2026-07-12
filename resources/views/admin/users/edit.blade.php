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
                <a href="{{ route('admin.users.show', $user) }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">{{ $user->name }}</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="text-gray-900 dark:text-white font-medium">Edit</span>
            </nav>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edit User</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Editing profile for <strong>{{ $user->name }}</strong></p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.users.show', $user) }}"
               class="px-4 py-2 bg-gray-200 dark:bg-dark-400 hover:bg-gray-300 dark:hover:bg-dark-500 text-gray-700 dark:text-gray-300 font-medium rounded-lg transition-colors">
                Cancel
            </a>
        </div>
    </div>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="bg-white dark:bg-dark-200 rounded-xl shadow-sm border border-gray-200 dark:border-dark-300 p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-4 py-2 border border-gray-300 dark:border-dark-400 rounded-lg bg-white dark:bg-dark-300 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                       class="w-full px-4 py-2 border border-gray-300 dark:border-dark-400 rounded-lg bg-white dark:bg-dark-300 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    New Password <span class="text-gray-400 font-normal">(leave empty to keep current)</span>
                </label>
                <input type="password" name="password" id="password"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-dark-400 rounded-lg bg-white dark:bg-dark-300 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Admin Status -->
            <div class="flex items-center gap-3">
                <input type="checkbox" name="is_admin" id="is_admin" value="1" 
                       {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}
                       class="w-5 h-5 text-blue-600 border-gray-300 dark:border-dark-400 rounded focus:ring-blue-500">
                <label for="is_admin" class="text-sm font-medium text-gray-700 dark:text-gray-300">Admin Privileges</label>
            </div>

            <!-- Submit -->
            <div class="flex items-center gap-3 pt-4 border-t border-gray-200 dark:border-dark-300">
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                    Save Changes
                </button>
                <a href="{{ route('admin.users.show', $user) }}" 
                   class="px-6 py-2 bg-gray-200 dark:bg-dark-400 hover:bg-gray-300 dark:hover:bg-dark-500 text-gray-700 dark:text-gray-300 font-medium rounded-lg transition-colors">
                    Cancel
                </a>
            </div>
        </form>

        <!-- Danger Zone -->
        <div class="mt-8 bg-red-50 dark:bg-red-900/10 border border-red-200 dark:border-red-800 rounded-xl p-6">
            <h3 class="text-lg font-semibold text-red-700 dark:text-red-400 mb-2">Danger Zone</h3>
            <p class="text-sm text-red-600 dark:text-red-300 mb-4">
                Once you delete a user, there is no going back. Please be certain.
            </p>
            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" 
                  onsubmit="return confirm('Are you sure you want to delete {{ $user->name }}? This action cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors">
                    Delete User
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
