@extends('layouts.app')

@section('title', 'Favorite Tools')
@section('meta_description', 'Access your favorite YUFILE tools for quick file processing.')

@section('content')
<section class="py-16 lg:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12 lg:mb-16">
            <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-4">
                Favorite Tools
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Your favorite YUFILE tools for quick access.
            </p>
        </div>

        <div class="p-8 rounded-2xl bg-white dark:bg-dark-100 border border-gray-200 dark:border-dark-300 shadow-sm">
            <p class="text-center text-gray-500 dark:text-gray-400 py-16">
                No favorites yet. Browse all tools and add your favorites here.
            </p>
        </div>
    </div>
</section>
@endsection
