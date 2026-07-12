<nav 
    data-navbar
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-300"
    :class="window.scrollY > 20 ? 'glass shadow-lg' : 'bg-transparent'"
    x-data="{ 
        mobileOpen: false,
        scrolled: false,
        init() {
            window.addEventListener('scroll', () => {
                this.scrolled = window.scrollY > 20;
            });
        }
    }"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">
            <!-- Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-2 group">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary to-primary-600 flex items-center justify-center shadow-lg shadow-primary/20 group-hover:shadow-primary/40 transition-all duration-300 group-hover:scale-105">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <span class="text-xl font-bold tracking-tight">YUFILE</span>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden lg:flex items-center gap-1">
                <a href="{{ url('/') }}" class="px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors {{ request()->is('/') ? 'text-primary' : 'text-gray-700 dark:text-gray-300' }}">
                    Home
                </a>
                <a href="{{ url('/#features') }}" class="px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors text-gray-700 dark:text-gray-300">
                    Features
                </a>
                <a href="{{ url('/#how-it-works') }}" class="px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors text-gray-700 dark:text-gray-300">
                    How it Works
                </a>
                <a href="{{ url('/#faq') }}" class="px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors text-gray-700 dark:text-gray-300">
                    FAQ
                </a>
                <a href="{{ route('tools') }}" class="px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors {{ request()->is('tools*') ? 'text-primary' : 'text-gray-700 dark:text-gray-300' }}">
                    All Tools
                </a>
                <a href="{{ route('pricing') }}" class="px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors {{ request()->is('pricing') ? 'text-primary' : 'text-gray-700 dark:text-gray-300' }}">
                    Pricing
                </a>
                <a href="{{ route('about') }}" class="px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors {{ request()->is('about') ? 'text-primary' : 'text-gray-700 dark:text-gray-300' }}">
                    About
                </a>
                <a href="{{ route('contact') }}" class="px-4 py-2 text-sm font-medium rounded-lg hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors {{ request()->is('contact') ? 'text-primary' : 'text-gray-700 dark:text-gray-300' }}">
                    Contact
                </a>
            </div>

            <!-- Right Side -->
            <div class="flex items-center gap-3">
                <!-- Dark Mode Toggle -->
                <button 
                    @click="$store.theme.toggle()"
                    class="p-2.5 rounded-xl hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors"
                    aria-label="Toggle dark mode"
                >
                    <svg x-show="!$store.theme.isDark" class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                    </svg>
                    <svg x-show="$store.theme.isDark" class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                </button>

                @auth
                    <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-xl bg-primary text-white hover:bg-primary-600 transition-all hover:shadow-lg hover:shadow-primary/25">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                        </svg>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center px-4 py-2 text-sm font-medium rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors">
                        Log in
                    </a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-xl bg-primary text-white hover:bg-primary-600 transition-all hover:shadow-lg hover:shadow-primary/25">
                        Sign Up Free
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                @endauth

                <!-- Mobile Toggle -->
                <button 
                    @click="mobileOpen = !mobileOpen"
                    class="lg:hidden p-2.5 rounded-xl hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors"
                    aria-label="Toggle menu"
                >
                    <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg x-show="mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div 
            x-show="mobileOpen" 
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-4"
            class="lg:hidden pb-4"
            style="display: none;"
        >
            <div class="flex flex-col gap-1 pt-2 border-t border-gray-200 dark:border-dark-300">
                <a href="{{ url('/') }}" class="px-4 py-2.5 text-sm font-medium rounded-xl hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors {{ request()->is('/') ? 'text-primary bg-primary/5' : 'text-gray-700 dark:text-gray-300' }}">
                    Home
                </a>
                <a href="{{ route('tools') }}" class="px-4 py-2.5 text-sm font-medium rounded-xl hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors {{ request()->is('tools*') ? 'text-primary bg-primary/5' : 'text-gray-700 dark:text-gray-300' }}">
                    All Tools
                </a>
                <a href="{{ route('pricing') }}" class="px-4 py-2.5 text-sm font-medium rounded-xl hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors {{ request()->is('pricing') ? 'text-primary bg-primary/5' : 'text-gray-700 dark:text-gray-300' }}">
                    Pricing
                </a>
                <a href="{{ route('about') }}" class="px-4 py-2.5 text-sm font-medium rounded-xl hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors {{ request()->is('about') ? 'text-primary bg-primary/5' : 'text-gray-700 dark:text-gray-300' }}">
                    About
                </a>
                <a href="{{ url('/#features') }}" class="px-4 py-2.5 text-sm font-medium rounded-xl hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors text-gray-700 dark:text-gray-300">
                    Features
                </a>
                <a href="{{ url('/#how-it-works') }}" class="px-4 py-2.5 text-sm font-medium rounded-xl hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors text-gray-700 dark:text-gray-300">
                    How it Works
                </a>
                <a href="{{ url('/#faq') }}" class="px-4 py-2.5 text-sm font-medium rounded-xl hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors text-gray-700 dark:text-gray-300">
                    FAQ
                </a>
                <a href="{{ route('contact') }}" class="px-4 py-2.5 text-sm font-medium rounded-xl hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors {{ request()->is('contact') ? 'text-primary bg-primary/5' : 'text-gray-700 dark:text-gray-300' }}">
                    Contact
                </a>
                <hr class="my-2 border-gray-200 dark:border-dark-300">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2.5 text-sm font-medium rounded-xl bg-primary text-white text-center">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2.5 text-sm font-medium rounded-xl text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-dark-200 transition-colors text-center">
                        Log in
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2.5 text-sm font-medium rounded-xl bg-primary text-white text-center">
                        Sign Up Free
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Spacer for fixed navbar -->
<div class="h-16 lg:h-20"></div>
