<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Pengelola Keuangan - KADIN Kota Batu')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script defer src="{{ asset('js/app.js') }}"></script>
</head>
<body class="bg-slate-100 text-slate-900 antialiased min-h-screen flex">

    {{-- Mobile Backdrop --}}
    <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden"></div>

    {{-- Sidebar --}}
    <aside id="portal-sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-72 bg-slate-900 text-slate-200 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out border-r-4 border-dhl-yellow">
        <div class="p-5 border-b border-slate-800 flex items-center gap-3">
            <img src="{{ asset('images/kadin-batu-logo.svg') }}" alt="Logo" class="h-10 w-10 rounded-lg">
            <div>
                <div class="text-xs font-bold uppercase tracking-widest text-dhl-yellow">Portal Internal</div>
                <div class="text-base font-extrabold text-white leading-tight">KADIN Kota Batu</div>
            </div>
        </div>

        {{-- User Role Badge --}}
        <div class="p-4 mx-4 mt-4 rounded-xl bg-slate-800/90 border border-slate-700">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full
                    @if(Auth::user()->isSuperAdmin()) bg-dhl-red text-white
                    @elseif(Auth::user()->isAdmin()) bg-dhl-yellow text-dhl-dark
                    @else bg-batu-green text-white @endif">
                    {{ Auth::user()->roleLabel() }}
                </span>
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
            </div>
            <div class="text-sm font-bold text-white truncate mt-1">{{ Auth::user()->name }}</div>
            <div class="text-xs text-slate-400 truncate">{{ Auth::user()->jabatan }}</div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-4 py-5 space-y-1.5 overflow-y-auto text-sm font-semibold">
            <a href="{{ route('portal.dashboard') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('portal.dashboard') ? 'bg-dhl-yellow text-dhl-dark font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard Internal</span>
            </a>

            <a href="{{ route('portal.reports.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('portal.reports.*') ? 'bg-dhl-yellow text-dhl-dark font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Laporan Keuangan</span>
            </a>

            <a href="{{ route('portal.feedbacks.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('portal.feedbacks.*') ? 'bg-dhl-yellow text-dhl-dark font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                <span>Feedback Publik</span>
            </a>

            @if(Auth::user()->hasRole(['admin', 'super_admin']))
                <div class="pt-4 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    Publikasi (Kepala Keuangan &amp; Ketua)
                </div>

                <a href="{{ route('portal.news.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('portal.news.*') ? 'bg-dhl-yellow text-dhl-dark font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <span>Kelola Berita</span>
                </a>

                <a href="{{ route('portal.galleries.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('portal.galleries.*') ? 'bg-dhl-yellow text-dhl-dark font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Kelola Galeri</span>
                </a>
            @endif

            @if(Auth::user()->isSuperAdmin())
                <div class="pt-4 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-amber-400">
                    Otoritas Ketua KADIN
                </div>

                <a href="{{ route('portal.users.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('portal.users.*') ? 'bg-dhl-yellow text-dhl-dark font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span>Manajemen Akun</span>
                </a>

                <a href="{{ route('portal.audit.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('portal.audit.*') ? 'bg-dhl-yellow text-dhl-dark font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span>Jejak Audit</span>
                </a>
            @endif
        </nav>

        <div class="p-4 border-t border-slate-800 space-y-2">
            <a href="{{ route('public.home') }}" class="flex items-center justify-center gap-2 w-full bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold py-2.5 rounded-lg transition">
                <span>&larr; Lihat Halaman Publik</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-dhl-red hover:bg-red-700 text-white text-xs font-bold py-2.5 rounded-lg transition cursor-pointer">
                    Keluar / Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 px-4 sm:px-8 py-3.5 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button id="sidebar-toggle-btn" type="button" class="lg:hidden inline-flex items-center justify-center min-h-[44px] min-w-[44px] p-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 shrink-0" aria-label="Menu portal" aria-expanded="false" aria-controls="portal-sidebar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-extrabold text-slate-900 truncate">@yield('page_title', 'Dashboard Pengelola')</h1>
                    <p class="text-xs text-slate-500 hidden sm:block">@yield('page_subtitle', 'Sistem Pengelolaan & Verifikasi Laporan Keuangan KADIN Kota Batu')</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <img src="{{ asset('images/shining-batu-badge.svg') }}" alt="Shining Batu" class="h-8 hidden md:block">
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
            @if (session('success'))
                <div class="mb-6 bg-emerald-50 border-l-4 border-batu-green text-emerald-900 px-4 py-3 rounded-r-lg shadow-sm text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 bg-rose-50 border-l-4 border-dhl-red text-rose-900 px-4 py-3 rounded-r-lg shadow-sm text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 bg-rose-50 border-l-4 border-dhl-red text-rose-900 px-4 py-3 rounded-r-lg shadow-sm text-sm">
                    <div class="font-bold mb-1">Terdapat kesalahan input:</div>
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
