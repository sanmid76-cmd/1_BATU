<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Transparansi Keuangan - KADIN Kota Batu')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script defer src="{{ asset('js/app.js') }}"></script>
</head>
<body class="bg-slate-50 text-slate-900 antialiased flex flex-col min-h-screen">

    {{-- Top Institutional Bar (Referensi Pemerintah Kota Batu & Shining Batu) --}}
    <div class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex items-center justify-between gap-4">
            <a href="{{ route('public.home') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('images/kadin-batu-logo.svg') }}" alt="Logo KADIN Kota Batu" class="h-10 w-10 rounded-lg shadow-sm group-hover:scale-105 transition">
                <div class="min-w-0">
                    <div class="text-[11px] sm:text-xs font-bold tracking-widest text-batu-green uppercase">Kamar Dagang &amp; Industri</div>
                    <div class="text-base sm:text-lg font-extrabold tracking-tight text-slate-900 leading-tight">
                        KADIN KOTA BATU <span class="hidden md:inline font-semibold text-slate-500 text-sm">• Transparansi Keuangan</span>
                    </div>
                </div>
            </a>

            <div class="flex items-center gap-3">
                <a href="https://kadinbatukabkota.org" target="_blank" rel="noopener noreferrer"
                   class="hidden md:inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 hover:text-dhl-red bg-slate-100 hover:bg-amber-50 border border-slate-200 px-3 py-1.5 rounded-full transition">
                    <span>Website Resmi: kadinbatukabkota.org</span>
                    <span>&nearr;</span>
                </a>
                <a href="https://www.instagram.com/kadinbatu/" target="_blank" rel="noopener noreferrer"
                   class="hidden lg:inline-flex items-center gap-1.5 text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 px-3 py-1.5 rounded-full transition">
                    <span>IG @kadinbatu</span>
                </a>
                <div class="hidden sm:flex items-center gap-2 text-xs text-slate-600 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">
                    <span class="w-2 h-2 rounded-full bg-batu-green animate-pulse"></span>
                    <span>Sinergi Ekonomi <strong>Kota Batu</strong></span>
                </div>
                <img src="{{ asset('images/shining-batu-badge.svg') }}" alt="Shining Kota Batu" class="h-9 w-auto hidden sm:block">
            </div>
        </div>
    </div>

    {{-- Main Corporate Action Navbar (Referensi DHL Golden Yellow + Crimson Red Accent) --}}
    <header class="bg-dhl-yellow shadow-md sticky top-0 z-40 border-b-2 border-amber-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14">
                <div class="flex items-center gap-1 md:gap-2">
                    <a href="{{ route('public.home') }}" class="inline-flex items-center gap-2 pr-3 mr-2 border-r border-amber-500/40">
                        <span class="bg-dhl-red text-white font-black text-xs px-2.5 py-1 rounded tracking-wider uppercase shadow-sm">KADIN-FIN</span>
                    </a>

                    <nav class="hidden lg:flex items-center gap-1 text-sm font-bold text-dhl-dark">
                        <a href="{{ route('public.home') }}"
                           class="px-3 py-2 rounded-md transition {{ request()->routeIs('public.home', 'public.report.detail') ? 'bg-dhl-dark text-dhl-yellow' : 'hover:bg-amber-300/60' }}">
                            Dashboard Keuangan
                        </a>
                        <a href="{{ route('public.news') }}"
                           class="px-3 py-2 rounded-md transition {{ request()->routeIs('public.news*') ? 'bg-dhl-dark text-dhl-yellow' : 'hover:bg-amber-300/60' }}">
                            Berita
                        </a>
                        <a href="{{ route('public.about') }}"
                           class="px-3 py-2 rounded-md transition {{ request()->routeIs('public.about') ? 'bg-dhl-dark text-dhl-yellow' : 'hover:bg-amber-300/60' }}">
                            Tentang KADIN
                        </a>
                        <a href="{{ route('public.gallery') }}"
                           class="px-3 py-2 rounded-md transition {{ request()->routeIs('public.gallery') ? 'bg-dhl-dark text-dhl-yellow' : 'hover:bg-amber-300/60' }}">
                            Galeri
                        </a>
                        <a href="{{ route('public.feedback') }}"
                           class="px-3 py-2 rounded-md transition {{ request()->routeIs('public.feedback*') ? 'bg-dhl-dark text-dhl-yellow' : 'hover:bg-amber-300/60' }}">
                            Feedback Publik
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('portal.dashboard') }}"
                           class="inline-flex items-center gap-2 bg-dhl-red hover:bg-red-700 text-white text-xs sm:text-sm font-bold px-4 py-2 rounded-lg shadow transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span class="hidden min-[430px]:inline">Portal Pengelola ({{ Auth::user()->roleLabel() }})</span>
                            <span class="min-[430px]:hidden">Portal</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center gap-2 bg-dhl-red hover:bg-red-700 text-white text-xs sm:text-sm font-bold px-4 py-2 rounded-lg shadow transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <span class="hidden min-[430px]:inline">Login Pengelola KADIN</span>
                            <span class="min-[430px]:hidden">Login</span>
                        </a>
                    @endauth

                    <button id="mobile-menu-btn" type="button" class="lg:hidden inline-flex items-center justify-center min-h-[44px] min-w-[44px] p-2 rounded-md text-dhl-dark hover:bg-amber-300/60 focus:outline-none" aria-label="Menu" aria-expanded="false" aria-controls="mobile-menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Menu --}}
            <div id="mobile-menu" class="hidden lg:hidden pb-4 pt-2 border-t border-amber-500/30 space-y-1 text-sm font-bold">
                <a href="{{ route('public.home') }}" class="block px-3 py-3 rounded-md {{ request()->routeIs('public.home') ? 'bg-dhl-dark text-dhl-yellow' : 'text-dhl-dark hover:bg-amber-300/60' }}">Dashboard Keuangan</a>
                <a href="{{ route('public.news') }}" class="block px-3 py-3 rounded-md {{ request()->routeIs('public.news*') ? 'bg-dhl-dark text-dhl-yellow' : 'text-dhl-dark hover:bg-amber-300/60' }}">Berita</a>
                <a href="{{ route('public.about') }}" class="block px-3 py-3 rounded-md {{ request()->routeIs('public.about') ? 'bg-dhl-dark text-dhl-yellow' : 'text-dhl-dark hover:bg-amber-300/60' }}">Tentang KADIN</a>
                <a href="{{ route('public.gallery') }}" class="block px-3 py-3 rounded-md {{ request()->routeIs('public.gallery') ? 'bg-dhl-dark text-dhl-yellow' : 'text-dhl-dark hover:bg-amber-300/60' }}">Galeri</a>
                <a href="{{ route('public.feedback') }}" class="block px-3 py-3 rounded-md {{ request()->routeIs('public.feedback*') ? 'bg-dhl-dark text-dhl-yellow' : 'text-dhl-dark hover:bg-amber-300/60' }}">Feedback Publik</a>
            </div>
        </div>
    </header>

    {{-- Flash Notifications --}}
    @if (session('success') || session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-batu-green text-emerald-900 px-4 py-3 rounded-r-lg shadow-sm flex items-center justify-between">
                    <span class="text-sm font-semibold">{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="bg-rose-50 border-l-4 border-dhl-red text-rose-900 px-4 py-3 rounded-r-lg shadow-sm">
                    <span class="text-sm font-semibold">{{ session('error') }}</span>
                </div>
            @endif
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-slate-900 text-slate-300 mt-16 border-t-4 border-dhl-yellow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <img src="{{ asset('images/kadin-batu-logo.svg') }}" alt="KADIN Kota Batu" class="h-10 w-10 rounded-lg">
                    <div>
                        <h3 class="text-white font-extrabold text-base">KADIN KOTA BATU</h3>
                        <p class="text-xs text-amber-300 font-semibold">Portal Resmi Transparansi Laporan Keuangan</p>
                    </div>
                </div>
                <p class="text-sm text-slate-400 leading-relaxed max-w-md mb-4">
                    Mitra utama dalam mendorong pertumbuhan ekonomi Kota Batu melalui inovasi, digitalisasi, serta tata kelola keuangan yang akuntabel, terbuka, dan bersinergi dengan Pemerintah Kota Batu.
                </p>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <a href="https://kadinbatukabkota.org" target="_blank" rel="noopener noreferrer"
                       class="bg-slate-800 hover:bg-slate-700 text-dhl-yellow font-bold px-3 py-1.5 rounded-lg border border-slate-700 transition">
                        Website Utama: kadinbatukabkota.org &nearr;
                    </a>
                    <a href="https://www.instagram.com/kadinbatu/" target="_blank" rel="noopener noreferrer"
                       class="bg-slate-800 hover:bg-slate-700 text-rose-300 font-bold px-3 py-1.5 rounded-lg border border-slate-700 transition">
                        Instagram @kadinbatu &nearr;
                    </a>
                </div>
            </div>

            <div>
                <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-3">Akses Publik</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('public.home') }}" class="hover:text-dhl-yellow transition">Dashboard Keuangan Interaktif</a></li>
                    <li><a href="{{ route('public.news') }}" class="hover:text-dhl-yellow transition">Berita &amp; Liputan Media</a></li>
                    <li><a href="{{ route('public.about') }}" class="hover:text-dhl-yellow transition">Tentang &amp; Kontak KADIN</a></li>
                    <li><a href="{{ route('public.gallery') }}" class="hover:text-dhl-yellow transition">Galeri Dokumentasi</a></li>
                    <li><a href="{{ route('public.feedback') }}" class="hover:text-dhl-yellow transition">Feedback &amp; Lacak Tiket</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-white font-bold text-sm uppercase tracking-wider mb-3">Kontak &amp; Lokasi</h4>
                <p class="text-xs text-slate-400 leading-relaxed mb-3 space-y-1">
                    <span class="block text-slate-200 font-bold">Sekretariat KADIN Kota Batu</span>
                    <span class="block">Jl. Kartini No. 10, Kel. Sisir, Kec. Batu, Kota Batu 65311</span>
                    <span class="block">Kantor Web: Jl. Panglima Sudirman No. 1, Kel. Sisir, Kota Batu 65314</span>
                    <span class="block">Telp: (0341) 593039</span>
                    <span class="block">Email: kadinbatu@yahoo.com / admin@kadinbatukabkota.org</span>
                </p>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-xs font-bold bg-dhl-yellow text-dhl-dark px-3.5 py-2 rounded-md hover:bg-amber-300 transition">
                    Masuk Portal Pengelola (Internal) &rarr;
                </a>
            </div>
        </div>
        <div class="bg-slate-950 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Kamar Dagang dan Industri (KADIN) Kota Batu • Sistem Transparansi &amp; Pelaporan Keuangan.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
