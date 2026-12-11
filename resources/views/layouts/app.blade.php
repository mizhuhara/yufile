<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark" x-data>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#090A0F">

    <title>@yield('title', config('app.name', 'YUFILE')) | {{ config('app.name') }}</title>
    <meta name="description" content="@yield('meta_description', 'YUFILE — Studio pengolah file online untuk PDF, gambar, dokumen Office, dan arsip ZIP langsung di browser.')">

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('og_title', config('app.name'))" />
    <meta property="og:description" content="@yield('og_description', 'Pengolah file online untuk PDF, gambar, dokumen Office, dan arsip ZIP.')" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />

    <!-- Prevent theme flash (defaults to Dark 3D Studio) -->
    <script>
        (function () {
            const saved = localStorage.getItem('theme');
            const isDark = saved ? saved === 'dark' : true;
            document.documentElement.classList.toggle('dark', isDark);
            const meta = document.querySelector('meta[name="theme-color"]');
            if (meta) meta.setAttribute('content', isDark ? '#090A0F' : '#F8FAFC');
        })();
    </script>

    <!-- Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @stack('styles')
</head>
<body class="font-sans antialiased bg-[#F8FAFC] text-[#0F172A] dark:bg-dark dark:text-slate-100 transition-colors duration-200 selection:bg-primary/25 selection:text-white">

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:px-4 focus:py-2 focus:rounded-lg focus:bg-primary focus:text-white focus:text-sm focus:font-semibold">
        Lewati ke konten utama
    </a>

    @include('partials.navbar')

    <main id="main-content" class="min-h-screen">
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Toast Container -->
    <div
        x-data="toast()"
        x-show="show"
        role="status"
        aria-live="polite"
        x-transition:enter="transform ease-out duration-200 transition"
        x-transition:enter-start="translate-y-2 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed bottom-5 right-5 z-50"
        style="display: none;"
    >
        <div class="studio-card rounded-xl p-4 pr-6 max-w-sm">
            <div class="flex items-start gap-3">
                <div :class="iconClass" class="w-5 h-5 flex-shrink-0 mt-0.5" aria-hidden="true">
                    <svg x-show="type === 'success'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <svg x-show="type === 'error'" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="font-semibold text-sm text-[#0F172A] dark:text-white" x-text="title"></p>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-0.5 break-words" x-text="message"></p>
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
                iconClass: 'text-emerald-500',
                timeout: null,

                init() {
                    window.showToast = (title, message, type = 'success', duration = 3500) => {
                        if (this.timeout) clearTimeout(this.timeout);
                        this.title = title;
                        this.message = message;
                        this.type = type;
                        this.iconClass = type === 'success' ? 'text-emerald-500' : 'text-rose-500';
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
