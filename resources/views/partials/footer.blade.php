<footer class="bg-white dark:bg-[#0B0D14] border-t border-slate-200 dark:border-white/[0.08]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-4 space-y-3">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
                    <img
                        src="{{ asset('images/yufile-logo.svg') }}"
                        alt="Logo YUFILE"
                        width="30"
                        height="36"
                        loading="lazy"
                        class="h-8 w-auto"
                    >
                    <span class="font-display text-lg font-extrabold tracking-tight text-slate-900 dark:text-white" translate="no">YUFILE</span>
                </a>
                <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed max-w-xs">
                    Studio pengolah dokumen PDF, gambar, berkas Office, dan arsip ZIP langsung dari browser Anda.
                </p>
            </div>

            <div class="lg:col-span-3">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white mb-3.5">Tools Populer</h2>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('tools.pdf.merge') }}" class="text-slate-600 dark:text-slate-400 hover:text-indigo-500 dark:hover:text-white transition-colors">Merge PDF</a></li>
                    <li><a href="{{ route('tools.pdf.compress') }}" class="text-slate-600 dark:text-slate-400 hover:text-indigo-500 dark:hover:text-white transition-colors">Compress PDF</a></li>
                    <li><a href="{{ route('tools.office.word-to-pdf') }}" class="text-slate-600 dark:text-slate-400 hover:text-indigo-500 dark:hover:text-white transition-colors">Word to PDF</a></li>
                    <li><a href="{{ route('tools.image.compress') }}" class="text-slate-600 dark:text-slate-400 hover:text-indigo-500 dark:hover:text-white transition-colors">Compress Image</a></li>
                    <li><a href="{{ route('tools.archive.zip-creator') }}" class="text-slate-600 dark:text-slate-400 hover:text-indigo-500 dark:hover:text-white transition-colors">Create ZIP</a></li>
                    <li><a href="{{ route('tools') }}" class="font-semibold text-indigo-600 dark:text-indigo-400 hover:underline">Lihat semua 26 tools</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white mb-3.5">Navigasi</h2>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('about') }}" class="text-slate-600 dark:text-slate-400 hover:text-indigo-500 dark:hover:text-white transition-colors">Tentang</a></li>
                    <li><a href="{{ route('pricing') }}" class="text-slate-600 dark:text-slate-400 hover:text-indigo-500 dark:hover:text-white transition-colors">Harga</a></li>
                    <li><a href="{{ route('faq') }}" class="text-slate-600 dark:text-slate-400 hover:text-indigo-500 dark:hover:text-white transition-colors">FAQ</a></li>
                    <li><a href="{{ route('contact') }}" class="text-slate-600 dark:text-slate-400 hover:text-indigo-500 dark:hover:text-white transition-colors">Kontak</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="text-sm font-semibold text-slate-900 dark:text-white mb-3.5">Dukungan</h2>
                <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400">
                    <li>support@yufile.com</li>
                    <li>Jakarta, Indonesia</li>
                    <li class="pt-1 text-xs text-slate-500">
                        Berkas yang diproses dihapus otomatis setelah sesi berakhir.
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-12 pt-6 border-t border-slate-200 dark:border-white/[0.08] flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <p>© {{ date('Y') }} <span translate="no">YUFILE</span>. Hak cipta dilindungi.</p>
            <div class="flex items-center gap-6">
                <a href="{{ route('about') }}" class="hover:text-slate-900 dark:hover:text-white transition-colors">Privasi</a>
                <a href="{{ route('about') }}" class="hover:text-slate-900 dark:hover:text-white transition-colors">Ketentuan</a>
                <a href="{{ route('contact') }}" class="hover:text-slate-900 dark:hover:text-white transition-colors">Laporkan Masalah</a>
            </div>
        </div>
    </div>
</footer>
