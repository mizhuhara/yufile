<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'YUFILE')) — {{ config('app.name') }}</title>
    <meta name="description" content="@yield('meta_description', 'YUFILE — Everything You Need for Your Files. Free online file processing tools for PDF, images, office documents, and archives.')">

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('og_title', config('app.name'))" />
    <meta property="og:description" content="@yield('og_description', 'Everything You Need for Your Files.')" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />

    <!-- Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 dark:bg-dark dark:text-gray-100 transition-colors duration-300">
    
    <!-- Navbar -->
    @include('partials.navbar')

    <!-- Page Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Toast Container -->
    <div 
        x-data="toast()" 
        x-show="show" 
        x-transition:enter="transform ease-out duration-300 transition"
        x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
        x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed bottom-4 right-4 z-50"
        style="display: none;"
    >
        <div class="bg-white dark:bg-dark-200 rounded-xl shadow-2xl border border-gray-200 dark:border-dark-300 p-4 pr-8 max-w-sm backdrop-blur-xl">
            <div class="flex items-start gap-3">
                <div :class="iconClass" class="w-6 h-6 flex-shrink-0 mt-0.5">
                    <svg x-show="type === 'success'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <svg x-show="type === 'error'" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-sm" x-text="title"></p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5" x-text="message"></p>
                </div>
            </div>
        </div>
    </div>

    @stack('scripts')

    <script>
        function toast() {
            return {
                show: false,
                title: '',
                message: '',
                type: 'success',
                iconClass: 'text-green-500',
                timeout: null,
                
                init() {
                    window.showToast = (title, message, type = 'success', duration = 3000) => {
                        if (this.timeout) clearTimeout(this.timeout);
                        
                        this.title = title;
                        this.message = message;
                        this.type = type;
                        this.iconClass = type === 'success' ? 'text-green-500' : 'text-red-500';
                        this.show = true;
                        
                        this.timeout = setTimeout(() => {
                            this.show = false;
                        }, duration);
                    };
                }
            };
        }
    </script>
</body>
</html>
