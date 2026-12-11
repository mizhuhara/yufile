<nav
    aria-label="Navigasi utama"
    class="fixed top-0 left-0 right-0 z-50 surface-nav transition-colors duration-200"
    x-data="{ mobileOpen: false }"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Brand -->
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
                <img
                    src="{{ asset('images/yufile-logo.svg') }}"
                    alt="Logo YUFILE"
                    width="30"
                    height="36"
                    class="h-8 w-auto transition-transform duration-200 group-hover:scale-105"
                >
                <span class="font-display text-lg font-extrabold tracking-tight text-slate-900 dark:text-white" translate="no">YUFILE</span>
            </a>

            <!-- Desktop Nav -->
            <div class="hidden lg:flex items-center gap-1">
                <a href="{{ url('/') }}" class="px-3.5 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->is('/') ? 'text-indigo-600 dark:text-white bg-indigo-500/10 dark:bg-white/[0.08]' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-200/60 dark:hover:bg-white/[0.05]' }}">
                    Beranda
                </a>
                <a href="{{ route('tools') }}" class="px-3.5 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->is('tools*') ? 'text-indigo-600 dark:text-white bg-indigo-500/10 dark:bg-white/[0.08]' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-200/60 dark:hover:bg-white/[0.05]' }}">
                    Semua Tools
                </a>
                <a href="{{ route('pricing') }}" class="px-3.5 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->is('pricing') ? 'text-indigo-600 dark:text-white bg-indigo-500/10 dark:bg-white/[0.08]' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-200/60 dark:hover:bg-white/[0.05]' }}">
                    Harga
                </a>
                <a href="{{ route('about') }}" class="px-3.5 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->is('about') ? 'text-indigo-600 dark:text-white bg-indigo-500/10 dark:bg-white/[0.08]' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-200/60 dark:hover:bg-white/[0.05]' }}">
                    Tentang
                </a>
                <a href="{{ route('contact') }}" class="px-3.5 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->is('contact') ? 'text-indigo-600 dark:text-white bg-indigo-500/10 dark:bg-white/[0.08]' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white hover:bg-slate-200/60 dark:hover:bg-white/[0.05]' }}">
                    Kontak
                </a>
            </div>

            <!-- Right Controls -->
            <div class="flex items-center gap-2">
                <button
                    type="button"
                    @click="$store.theme?.toggle()"
                    class="w-9 h-9 rounded-lg border border-slate-200 dark:border-white/10 bg-white dark:bg-white/[0.04] flex items-center justify-center text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:border-slate-300 dark:hover:border-white/20 transition-colors cursor-pointer"
                    aria-label="Ubah tema gelap atau terang"
                >
                    <svg x-show="!$store.theme?.isDark" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                    <svg x-show="$store.theme?.isDark" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display: none;" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </button>

                @auth
                    <div class="relative hidden sm:block" x-data="{ open: false }">
                        <button
                            type="button"
                            @click="open = !open"
                            :aria-expanded="open.toString()"
                            class="flex items-center gap-2 pl-2 pr-3 h-9 rounded-lg border border-slate-200 dark:border-white/10 bg-white dark:bg-white/[0.04] text-sm font-medium text-slate-900 dark:text-slate-100 hover:border-slate-300 dark:hover:border-white/20 transition-colors cursor-pointer"
                        >
                            <span class="w-6 h-6 rounded-md bg-primary/20 text-primary-400 flex items-center justify-center text-xs font-bold uppercase" aria-hidden="true">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </span>
                            <span class="max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-150" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div
                            x-show="open"
                            @click.away="open = false"
                            x-transition
                            style="display: none;"
                            class="studio-card absolute right-0 mt-2 w-48 rounded-xl py-1 z-50"
                        >
                            <a href="{{ route('dashboard') }}" class="block px-3.5 py-2.5 text-sm text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/[0.06]">Dashboard</a>
                            @if(Auth::user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2.5 text-sm text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/[0.06]">Panel Admin</a>
                            @endif
                            <a href="{{ route('dashboard.profile') }}" class="block px-3.5 py-2.5 text-sm text-slate-800 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-white/[0.06]">Profil</a>
                            <div class="my-1 border-t border-slate-200 dark:border-white/10"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-3.5 py-2.5 text-sm text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/30 cursor-pointer">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center px-3.5 h-9 text-sm font-medium rounded-lg text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-200/60 dark:hover:bg-white/[0.06] transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center px-4 h-9 text-sm font-semibold rounded-lg bg-primary text-white hover:bg-primary-600 transition-colors">
                        Daftar Gratis
                    </a>
                @endauth

                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    :aria-expanded="mobileOpen.toString()"
                    class="lg:hidden w-9 h-9 rounded-lg border border-slate-200 dark:border-white/10 bg-white dark:bg-white/[0.04] flex items-center justify-center text-slate-700 dark:text-slate-200 cursor-pointer"
                    aria-label="Buka menu navigasi"
                >
                    <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display: none;" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div
            x-show="mobileOpen"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="lg:hidden pb-4"
            style="display: none;"
        >
            <div class="flex flex-col gap-1 pt-3 border-t border-slate-200 dark:border-white/10">
                <a href="{{ url('/') }}" class="px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->is('/') ? 'text-primary bg-primary/10' : 'text-slate-600 dark:text-slate-300' }}">Beranda</a>
                <a href="{{ route('tools') }}" class="px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->is('tools*') ? 'text-primary bg-primary/10' : 'text-slate-600 dark:text-slate-300' }}">Semua Tools</a>
                <a href="{{ route('pricing') }}" class="px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->is('pricing') ? 'text-primary bg-primary/10' : 'text-slate-600 dark:text-slate-300' }}">Harga</a>
                <a href="{{ route('about') }}" class="px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->is('about') ? 'text-primary bg-primary/10' : 'text-slate-600 dark:text-slate-300' }}">Tentang</a>
                <a href="{{ route('contact') }}" class="px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->is('contact') ? 'text-primary bg-primary/10' : 'text-slate-600 dark:text-slate-300' }}">Kontak</a>
                <div class="my-2 border-t border-slate-200 dark:border-white/10"></div>
                @auth
                    <a href="{{ route('dashboard') }}" class="px-3 py-2.5 text-sm font-semibold rounded-lg bg-primary text-white text-center">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full px-3 py-2.5 text-sm font-medium rounded-lg text-rose-500 text-center cursor-pointer">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2.5 text-sm font-medium rounded-lg text-slate-600 dark:text-slate-300 text-center">Masuk</a>
                    <a href="{{ route('register') }}" class="px-3 py-2.5 text-sm font-semibold rounded-lg bg-primary text-white text-center">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<div class="h-16"></div>
