@extends('layouts.app')

@section('title', 'Reset Password')
@section('meta_description', 'Set a new password for your YUFILE account.')

@section('content')
<section class="min-h-screen flex items-center justify-center py-16 px-4">
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-2xl font-extrabold text-gray-900 dark:text-white">
                <span class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center text-white text-sm font-black">Y</span>
                YU<span class="text-primary">FILE</span>
            </a>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-4">Reset Password</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Buat password baru untuk akun Anda.</p>
        </div>

        <div class="bg-white dark:bg-dark-100 rounded-2xl border border-gray-200 dark:border-dark-300 shadow-sm p-8">
            <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $email) }}" required
                           class="w-full px-4 py-3 rounded-xl border {{ $errors->has('email') ? 'border-red-400' : 'border-gray-300 dark:border-dark-300' }} bg-gray-50 dark:bg-dark-200 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition">
                    @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Password Baru</label>
                    <input type="password" id="password" name="password" required
                           class="w-full px-4 py-3 rounded-xl border {{ $errors->has('password') ? 'border-red-400' : 'border-gray-300 dark:border-dark-300' }} bg-gray-50 dark:bg-dark-200 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition"
                           placeholder="Minimal 8 karakter">
                    @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-dark-300 bg-gray-50 dark:bg-dark-200 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition"
                           placeholder="Ulangi password baru">
                </div>

                <button type="submit" class="w-full py-3 px-6 bg-primary text-white font-semibold rounded-xl hover:bg-primary-600 transition-all hover:shadow-lg hover:shadow-primary/30">
                    Simpan Password Baru
                </button>
            </form>
        </div>

        <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-6">
            <a href="{{ route('login') }}" class="text-primary font-semibold hover:underline">Kembali ke Login</a>
        </p>
    </div>
</section>
@endsection
