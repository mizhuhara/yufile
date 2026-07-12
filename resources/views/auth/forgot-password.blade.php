@extends('layouts.app')

@section('title', 'Forgot Password')
@section('meta_description', 'Reset your YUFILE account password.')

@section('content')
<section class="min-h-screen flex items-center justify-center py-16 px-4">
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-2xl font-extrabold text-gray-900 dark:text-white">
                <span class="w-8 h-8 rounded-lg bg-primary flex items-center justify-center text-white text-sm font-black">Y</span>
                YU<span class="text-primary">FILE</span>
            </a>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-4">Lupa Password?</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Masukkan email Anda dan kami akan kirimkan link reset password.</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800">
                <p class="text-sm text-green-700 dark:text-green-400 font-medium">{{ session('success') }}</p>
            </div>
        @endif

        <div class="bg-white dark:bg-dark-100 rounded-2xl border border-gray-200 dark:border-dark-300 shadow-sm p-8">
            <form action="{{ route('password.email') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full px-4 py-3 rounded-xl border {{ $errors->has('email') ? 'border-red-400' : 'border-gray-300 dark:border-dark-300' }} bg-gray-50 dark:bg-dark-200 text-gray-900 dark:text-white focus:ring-2 focus:ring-primary/30 focus:border-primary outline-none transition"
                           placeholder="your@email.com">
                    @error('email')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full py-3 px-6 bg-primary text-white font-semibold rounded-xl hover:bg-primary-600 transition-all hover:shadow-lg hover:shadow-primary/30">
                    Kirim Link Reset
                </button>
            </form>
        </div>

        <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-6">
            Ingat password Anda?
            <a href="{{ route('login') }}" class="text-primary font-semibold hover:underline">Masuk</a>
        </p>
    </div>
</section>
@endsection
