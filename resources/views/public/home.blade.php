@extends('layouts.public')

@section('title', 'Dashboard Transparansi Keuangan - KADIN Kota Batu')

@section('content')
{{-- Hero Section (Perpaduan DHL Tracking Hero & Pemkot Batu "Sugeng Rawuh") --}}
<section class="relative bg-slate-900 overflow-hidden pb-24 sm:pb-28">
    <img src="{{ asset('images/hero-batu-kadin.svg') }}" alt="Panorama Kota Batu" class="absolute inset-0 w-full h-full object-cover opacity-90">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-emerald-950/65 to-slate-900/40"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-16 sm:pt-16 sm:pb-20">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-sm border border-white/20 text-dhl-yellow text-xs font-bold px-3.5 py-1.5 rounded-full mb-4">
                <span>Sugeng Rawuh di Portal Transparansi Keuangan KADIN Kota Batu</span>
            </div>

            <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight mb-4">
                Keterbukaan Laporan Keuangan <span class="text-dhl-yellow">KADIN Kota Batu</span>
            </h1>

            <p class="text-sm sm:text-base text-slate-200 leading-relaxed mb-8 max-w-2xl">
                Pantau arus kas, realisasi anggaran pemberdayaan UMKM, dan laporan keuangan resmi KADIN Kota Batu yang telah diverifikasi Kepala Keuangan serta disetujui Ketua KADIN.
            </p>

            {{-- DHL-Inspired Search / Track Financial Report Box --}}
            <form action="{{ route('public.home') }}#daftar-laporan" method="GET"
                  class="bg-white rounded-xl shadow-2xl p-2 sm:p-2.5 flex flex-col sm:flex-row items-stretch sm:items-center gap-2 max-w-2xl border-l-4 border-dhl-yellow">
                <div class="flex-1 flex items-center px-3">
                    <svg class="w-5 h-5 text-slate-400 mr-2.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="q" value="{{ $searchQuery }}"
                           placeholder="Lacak kode laporan (mis. LKP-KB-2026-Q2) atau kata kunci..."
                           class="w-full py-2 text-sm text-slate-800 placeholder-slate-400 focus:outline-none">
                </div>
                <div class="border-t sm:border-t-0 sm:border-l border-slate-200 px-3 py-1 sm:py-0">
                    <select name="year" class="w-full sm:w-auto text-sm font-bold text-slate-700 bg-transparent py-2 focus:outline-none cursor-pointer">
                        <option value="all" {{ $selectedYear === 'all' ? 'selected' : '' }}>Semua Tahun</option>
                        @foreach ($availableYears as $yr)
                            <option value="{{ $yr }}" {{ (string)$selectedYear === (string)$yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit"
                        class="bg-dhl-red hover:bg-red-700 text-white font-extrabold text-sm px-6 py-3 rounded-lg shadow transition cursor-pointer shrink-0">
                    Lacak Laporan
                </button>
            </form>
        </div>
    </div>
</section>

{{-- 3 Straddling Floating Service/Summary Cards (Exact DHL Signature Card Straddle + Yellow Corner Tag) --}}
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-20">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-0 md:gap-4">
        <a href="#dashboard-grafik"
           class="bg-white rounded-t-xl md:rounded-xl shadow-xl border border-slate-200/80 p-6 text-center hover:-translate-y-1 transition duration-200 group">
            <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-rose-50 text-dhl-red flex items-center justify-center group-hover:bg-dhl-red group-hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Total Pemasukan Terpublikasi</div>
            <div class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Rp {{ number_format($totalIncome, 0, ',', '.') }}</div>
            <p class="text-xs text-slate-500 mt-1.5">Dari {{ $publishedCount }} laporan keuangan resmi terpublikasi</p>
        </a>

        <a href="#dashboard-grafik"
           class="bg-white md:rounded-xl shadow-xl border border-slate-200/80 p-6 text-center hover:-translate-y-1 transition duration-200 group">
            <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-rose-50 text-dhl-red flex items-center justify-center group-hover:bg-dhl-red group-hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Total Realisasi Pengeluaran</div>
            <div class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Rp {{ number_format($totalExpense, 0, ',', '.') }}</div>
            <p class="text-xs text-slate-500 mt-1.5">Alokasi UMKM, Rakerkab, Sekretariat &amp; Audit</p>
        </a>

        <a href="{{ route('public.feedback') }}"
           class="relative bg-white rounded-b-xl md:rounded-xl shadow-xl border border-slate-200/80 p-6 text-center hover:-translate-y-1 transition duration-200 group overflow-hidden">
            {{-- DHL Yellow Corner Accent --}}
            <div class="absolute top-0 right-0 w-0 h-0 border-t-[36px] border-t-dhl-yellow border-l-[36px] border-l-transparent"></div>
            <div class="w-12 h-12 mx-auto mb-3 rounded-xl bg-emerald-50 text-batu-green flex items-center justify-center group-hover:bg-batu-green group-hover:text-white transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Posisi Saldo Kas Terkini</div>
            <div class="text-xl sm:text-2xl font-black text-batu-green mt-1">Rp {{ number_format($latestBalance, 0, ',', '.') }}</div>
            <p class="text-xs text-slate-500 mt-1.5">
                @if($latestReport)
                    Per {{ $latestReport->period_label }} • Kirim Feedback &rarr;
                @else
                    Belum ada laporan terpublikasi
                @endif
            </p>
        </a>
    </div>
</section>

{{-- Interactive Public Financial Dashboard --}}
<section id="dashboard-grafik" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-widest text-batu-green">Dashboard Interaktif Publik</span>
            <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">Visualisasi Arus Kas &amp; Alokasi Anggaran</h2>
            <p class="text-sm text-slate-600 mt-1">Filter periode laporan untuk menganalisis perbandingan pemasukan, pengeluaran, serta sebaran kategori secara real-time.</p>
        </div>

        {{-- Interactive Filter Bar --}}
        <form action="{{ route('public.home') }}#dashboard-grafik" method="GET" class="flex flex-wrap items-center gap-2 bg-white p-2 rounded-xl border border-slate-200 shadow-sm">
            @if ($searchQuery !== '')
                <input type="hidden" name="q" value="{{ $searchQuery }}">
            @endif
            <select name="year" onchange="this.form.submit()" class="text-xs sm:text-sm font-bold text-slate-700 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 focus:outline-none">
                <option value="all" {{ $selectedYear === 'all' ? 'selected' : '' }}>Semua Tahun Anggaran</option>
                @foreach ($availableYears as $yr)
                    <option value="{{ $yr }}" {{ (string)$selectedYear === (string)$yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
                @endforeach
            </select>

            <select name="period_type" onchange="this.form.submit()" class="text-xs sm:text-sm font-bold text-slate-700 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 focus:outline-none">
                <option value="all" {{ $selectedPeriod === 'all' ? 'selected' : '' }}>Semua Jenis Periode</option>
                <option value="triwulan" {{ $selectedPeriod === 'triwulan' ? 'selected' : '' }}>Triwulanan</option>
                <option value="bulanan" {{ $selectedPeriod === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                <option value="tahunan" {{ $selectedPeriod === 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                <option value="program" {{ $selectedPeriod === 'program' ? 'selected' : '' }}>Program Khusus</option>
            </select>

            @if ($selectedYear !== 'all' || $selectedPeriod !== 'all' || $searchQuery !== '')
                <a href="{{ route('public.home') }}#dashboard-grafik" class="text-xs font-bold text-dhl-red hover:underline px-2 py-1.5">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Interactive Charts Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-12">
        {{-- Left Chart: Grouped Bar + Balance Line Chart --}}
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Tren Pemasukan, Pengeluaran &amp; Saldo Akhir</h3>
                    <p class="text-xs text-slate-500">Arahkan kursor ke batang grafik untuk melihat nominal detail per periode</p>
                </div>
                <div class="flex items-center gap-3 text-xs font-bold">
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-batu-green"></span>Pemasukan</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-dhl-red"></span>Pengeluaran</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-1 rounded bg-amber-500"></span>Saldo</span>
                </div>
            </div>
            <div class="relative h-72 w-full">
                <canvas id="periodChartCanvas" class="w-full h-full"></canvas>
                <div id="periodTooltip" class="hidden pointer-events-none absolute z-10 bg-slate-900 text-white text-xs rounded-lg px-3 py-2 shadow-lg"></div>
            </div>
        </div>

        {{-- Right Chart: Interactive Category Breakdown Donut --}}
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Komposisi per Kategori</h3>
                    <p class="text-xs text-slate-500">Distribusi sumber dana &amp; belanja</p>
                </div>
                <div class="inline-flex rounded-lg bg-slate-100 p-1 text-xs font-bold">
                    <button type="button" id="btnShowExpense" onclick="switchCategoryChart('expense')"
                            class="px-2.5 py-1 rounded-md bg-dhl-red text-white shadow-sm cursor-pointer transition">
                        Pengeluaran
                    </button>
                    <button type="button" id="btnShowIncome" onclick="switchCategoryChart('income')"
                            class="px-2.5 py-1 rounded-md text-slate-600 hover:text-slate-900 cursor-pointer transition">
                        Pemasukan
                    </button>
                </div>
            </div>

            <div class="flex-1 flex flex-col sm:flex-row items-center gap-4">
                <div class="relative w-44 h-44 shrink-0">
                    <canvas id="categoryDonutCanvas" class="w-full h-full"></canvas>
                    <div id="donutCenterLabel" class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center px-3">
                        <span class="text-[10px] font-bold uppercase text-slate-400">Total</span>
                        <span id="donutTotalText" class="text-xs font-black text-slate-900">Rp 0</span>
                    </div>
                </div>
                <div id="categoryLegend" class="flex-1 w-full space-y-2 text-xs max-h-56 overflow-y-auto pr-1"></div>
            </div>
        </div>
    </div>

    {{-- Published Reports Table --}}
    <div id="daftar-laporan" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/70">
            <div>
                <h3 class="text-lg font-extrabold text-slate-900">Daftar Laporan Keuangan Resmi Terpublikasi</h3>
                <p class="text-xs text-slate-500">Semua laporan di bawah telah melewati verifikasi Kepala Keuangan &amp; pengesahan Ketua KADIN Kota Batu.</p>
            </div>
            <span class="inline-flex items-center gap-1.5 text-xs font-bold bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">
                <span class="w-2 h-2 rounded-full bg-batu-green"></span>
                {{ $publishedReports->count() }} Laporan Tersedia
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600 text-xs uppercase font-bold">
                    <tr>
                        <th class="px-6 py-3.5">Kode &amp; Judul Laporan</th>
                        <th class="px-4 py-3.5">Periode</th>
                        <th class="px-4 py-3.5 text-right">Pemasukan</th>
                        <th class="px-4 py-3.5 text-right">Pengeluaran</th>
                        <th class="px-4 py-3.5 text-right">Saldo Akhir</th>
                        <th class="px-4 py-3.5">Pengesahan</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($publishedReports as $rep)
                        <tr class="hover:bg-amber-50/40 transition">
                            <td class="px-6 py-4">
                                <span class="inline-block font-mono text-xs font-bold bg-dhl-yellow text-dhl-dark px-2 py-0.5 rounded mb-1">{{ $rep->report_code }}</span>
                                <div class="font-bold text-slate-900">{{ $rep->title }}</div>
                            </td>
                            <td class="px-4 py-4 text-xs text-slate-600">
                                <div class="font-bold text-slate-800">{{ $rep->period_label }}</div>
                                <div class="capitalize">{{ $rep->period_type }} • {{ $rep->fiscal_year }}</div>
                            </td>
                            <td class="px-4 py-4 text-right font-bold text-batu-green whitespace-nowrap">
                                Rp {{ number_format($rep->total_income, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 text-right font-bold text-dhl-red whitespace-nowrap">
                                Rp {{ number_format($rep->total_expense, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 text-right font-extrabold text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($rep->closing_balance, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 text-xs text-slate-600">
                                <span class="inline-flex items-center gap-1 bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full font-bold">Disetujui Ketua</span>
                                <div class="text-[11px] text-slate-400 mt-1">{{ optional($rep->published_at)->format('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('public.report.detail', $rep->report_code) }}"
                                   class="inline-flex items-center gap-1 bg-slate-900 hover:bg-dhl-red text-white text-xs font-bold px-3.5 py-2 rounded-lg transition">
                                    Rincian &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                                Tidak ditemukan laporan keuangan terpublikasi yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

{{-- Berita Terbaru --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-end justify-between mb-6">
        <div>
            <span class="text-xs font-extrabold uppercase tracking-widest text-dhl-red">Kabar Transparansi</span>
            <h2 class="text-2xl font-black text-slate-900 mt-1">Berita &amp; Informasi Keuangan</h2>
        </div>
        <a href="{{ route('public.news') }}" class="text-sm font-bold text-dhl-red hover:underline">Lihat Semua Berita &rarr;</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($latestNews as $news)
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col">
                <img src="{{ $news->imageUrl() }}" alt="{{ $news->title }}" loading="lazy"
                     onerror="this.onerror=null;this.src='{{ asset('images/news-1.svg') }}'"
                     class="h-44 w-full object-cover">
                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="bg-amber-100 text-amber-900 font-bold px-2.5 py-0.5 rounded-full">{{ $news->category }}</span>
                        <span class="text-slate-400">{{ optional($news->published_at)->format('d M Y') }}</span>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-base leading-snug mb-2">{{ $news->title }}</h3>
                    @if ($news->source_name)
                        <div class="text-[11px] font-bold text-batu-green mb-1.5">Sumber: {{ $news->source_name }}</div>
                    @endif
                    <p class="text-xs text-slate-600 leading-relaxed flex-1">{{ Str::limit($news->excerpt, 120) }}</p>
                    <a href="{{ route('public.news.detail', $news->slug) }}" class="mt-4 inline-flex items-center text-xs font-extrabold text-dhl-red hover:underline">
                        Baca Selengkapnya &rarr;
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</section>

{{-- Galeri Dokumentasi & Feedback CTA --}}
<section class="bg-slate-900 text-white py-14 mt-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-extrabold uppercase tracking-widest text-dhl-yellow">Dokumentasi Kegiatan</span>
                <h2 class="text-2xl font-black mt-1">Galeri Transparansi &amp; Program KADIN Kota Batu</h2>
            </div>
            <a href="{{ route('public.gallery') }}" class="text-sm font-bold text-dhl-yellow hover:underline">Buka Galeri Lengkap &rarr;</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-12">
            @foreach ($galleryHighlights as $gal)
                <a href="{{ route('public.gallery') }}" class="group relative rounded-xl overflow-hidden bg-slate-800 border border-slate-700">
                    <img src="{{ $gal->imageUrl() }}" alt="{{ $gal->title }}" loading="lazy"
                         onerror="this.onerror=null;this.src='{{ asset('images/gallery-1.svg') }}'"
                         class="h-44 w-full object-cover group-hover:scale-105 transition duration-300">
                    <div class="p-4">
                        <span class="text-[11px] font-bold text-dhl-yellow uppercase">{{ $gal->category }}</span>
                        <h3 class="text-sm font-bold text-white mt-1 line-clamp-2">{{ $gal->title }}</h3>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Public Feedback Banner --}}
        <div class="bg-gradient-to-r from-dhl-yellow via-amber-400 to-yellow-300 text-dhl-dark rounded-2xl p-6 sm:p-8 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6 shadow-xl">
            <div class="max-w-2xl">
                <span class="inline-block bg-dhl-red text-white text-xs font-extrabold px-3 py-1 rounded-full uppercase mb-2">Partisipasi Publik</span>
                <h3 class="text-xl sm:text-2xl font-black">Punya Pertanyaan atau Masukan Mengenai Laporan Keuangan?</h3>
                <p class="text-sm font-medium text-slate-800 mt-1">
                    Sampaikan aspirasi, pertanyaan rincian pos anggaran, atau masukan Anda langsung kepada pengelola keuangan KADIN Kota Batu dan pantau statusnya dengan kode tiket.
                </p>
            </div>
            <a href="{{ route('public.feedback') }}"
               class="bg-slate-900 hover:bg-dhl-red text-white font-extrabold text-sm px-6 py-3.5 rounded-xl shadow-lg transition shrink-0">
                Kirim Feedback / Lacak Tiket &rarr;
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
const periodData = @json($periodChart);
const categoryData = {
    expense: @json($expenseByCategory),
    income: @json($incomeByCategory)
};
let activeCategoryMode = 'expense';

function formatRupiah(val) {
    return 'Rp ' + Math.round(val).toLocaleString('id-ID');
}

function formatCompact(val) {
    if (val >= 1e9) return (val / 1e9).toFixed(1) + ' M';
    if (val >= 1e6) return (val / 1e6).toFixed(0) + ' Jt';
    if (val >= 1e3) return (val / 1e3).toFixed(0) + ' Rb';
    return val.toString();
}

function drawPeriodChart() {
    const canvas = document.getElementById('periodChartCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const dpr = window.devicePixelRatio || 1;
    const rect = canvas.parentElement.getBoundingClientRect();
    canvas.width = rect.width * dpr;
    canvas.height = rect.height * dpr;
    ctx.scale(dpr, dpr);

    const w = rect.width;
    const h = rect.height;
    ctx.clearRect(0, 0, w, h);

    if (!periodData.labels || periodData.labels.length === 0) {
        ctx.fillStyle = '#64748b';
        ctx.font = 'bold 13px sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('Belum ada data laporan terpublikasi pada filter ini.', w / 2, h / 2);
        return;
    }

    const pad = { top: 20, right: 20, bottom: 44, left: 58 };
    const plotW = w - pad.left - pad.right;
    const plotH = h - pad.top - pad.bottom;

    const maxVal = Math.max(
        1,
        ...periodData.income,
        ...periodData.expense,
        ...periodData.balance
    ) * 1.15;

    // Horizontal grid lines
    ctx.strokeStyle = '#e2e8f0';
    ctx.lineWidth = 1;
    ctx.font = '11px sans-serif';
    ctx.fillStyle = '#64748b';
    ctx.textAlign = 'right';
    for (let i = 0; i <= 4; i++) {
        const y = pad.top + (plotH * i) / 4;
        const val = maxVal * (1 - i / 4);
        ctx.beginPath();
        ctx.moveTo(pad.left, y);
        ctx.lineTo(w - pad.right, y);
        ctx.stroke();
        ctx.fillText(formatCompact(val), pad.left - 8, y + 4);
    }

    const count = periodData.labels.length;
    const groupW = plotW / count;
    // Di layar sempit, tampilkan label secukupnya agar tidak tumpang tindih
    const labelStep = Math.max(1, Math.ceil(count / Math.max(1, Math.floor(plotW / 72))));
    const barW = Math.min(26, groupW * 0.28);
    const barRegions = [];

    periodData.labels.forEach((label, idx) => {
        const cx = pad.left + groupW * idx + groupW / 2;

        // Income bar
        const incH = (periodData.income[idx] / maxVal) * plotH;
        const incX = cx - barW - 3;
        const incY = pad.top + plotH - incH;
        ctx.fillStyle = '#047857';
        ctx.fillRect(incX, incY, barW, incH);

        // Expense bar
        const expH = (periodData.expense[idx] / maxVal) * plotH;
        const expX = cx + 3;
        const expY = pad.top + plotH - expH;
        ctx.fillStyle = '#D40511';
        ctx.fillRect(expX, expY, barW, expH);

        // X axis label
        ctx.fillStyle = '#334155';
        ctx.font = 'bold 11px sans-serif';
        ctx.textAlign = 'center';
        const shortLabel = periodData.codes[idx] || label;
        if (idx % labelStep === 0 || idx === count - 1) {
            ctx.fillText(shortLabel, cx, h - 18);
        }

        barRegions.push({
            x1: pad.left + groupW * idx,
            x2: pad.left + groupW * (idx + 1),
            idx: idx
        });
    });

    // Balance trend line
    ctx.strokeStyle = '#F59E0B';
    ctx.lineWidth = 3;
    ctx.beginPath();
    periodData.balance.forEach((bal, idx) => {
        const cx = pad.left + groupW * idx + groupW / 2;
        const y = pad.top + plotH - (bal / maxVal) * plotH;
        if (idx === 0) ctx.moveTo(cx, y);
        else ctx.lineTo(cx, y);
    });
    ctx.stroke();

    periodData.balance.forEach((bal, idx) => {
        const cx = pad.left + groupW * idx + groupW / 2;
        const y = pad.top + plotH - (bal / maxVal) * plotH;
        ctx.fillStyle = '#FFCC00';
        ctx.strokeStyle = '#1A1A1A';
        ctx.lineWidth = 2;
        ctx.beginPath();
        ctx.arc(cx, y, 4.5, 0, Math.PI * 2);
        ctx.fill();
        ctx.stroke();
    });

    // Interactive hover tooltip
    const tooltip = document.getElementById('periodTooltip');
    canvas.onmousemove = (e) => {
        const r = canvas.getBoundingClientRect();
        const mx = e.clientX - r.left;
        const my = e.clientY - r.top;
        const hit = barRegions.find(b => mx >= b.x1 && mx <= b.x2);
        if (!hit) {
            tooltip.classList.add('hidden');
            return;
        }
        const i = hit.idx;
        tooltip.innerHTML = `
            <div class="font-extrabold text-dhl-yellow mb-1">${periodData.labels[i]}</div>
            <div>Pemasukan: <span class="font-bold text-emerald-300">${formatRupiah(periodData.income[i])}</span></div>
            <div>Pengeluaran: <span class="font-bold text-rose-300">${formatRupiah(periodData.expense[i])}</span></div>
            <div>Saldo Akhir: <span class="font-bold text-amber-300">${formatRupiah(periodData.balance[i])}</span></div>
        `;
        tooltip.style.left = Math.min(mx + 12, r.width - 210) + 'px';
        tooltip.style.top = Math.max(10, my - 70) + 'px';
        tooltip.classList.remove('hidden');
    };
    canvas.onmouseleave = () => tooltip.classList.add('hidden');
}

function switchCategoryChart(mode) {
    activeCategoryMode = mode;
    const btnExp = document.getElementById('btnShowExpense');
    const btnInc = document.getElementById('btnShowIncome');
    if (mode === 'expense') {
        btnExp.className = 'px-2.5 py-1 rounded-md bg-dhl-red text-white shadow-sm cursor-pointer transition';
        btnInc.className = 'px-2.5 py-1 rounded-md text-slate-600 hover:text-slate-900 cursor-pointer transition';
    } else {
        btnInc.className = 'px-2.5 py-1 rounded-md bg-batu-green text-white shadow-sm cursor-pointer transition';
        btnExp.className = 'px-2.5 py-1 rounded-md text-slate-600 hover:text-slate-900 cursor-pointer transition';
    }
    drawCategoryDonut();
}

function drawCategoryDonut() {
    const canvas = document.getElementById('categoryDonutCanvas');
    const legend = document.getElementById('categoryLegend');
    const totalEl = document.getElementById('donutTotalText');
    if (!canvas || !legend) return;

    const items = categoryData[activeCategoryMode] || [];
    const total = items.reduce((s, item) => s + item.total, 0);
    totalEl.textContent = formatCompact(total);

    const ctx = canvas.getContext('2d');
    const dpr = window.devicePixelRatio || 1;
    const size = 176;
    canvas.width = size * dpr;
    canvas.height = size * dpr;
    ctx.scale(dpr, dpr);
    ctx.clearRect(0, 0, size, size);

    const cx = size / 2;
    const cy = size / 2;
    const radius = 74;
    const innerRadius = 46;

    if (total <= 0) {
        ctx.fillStyle = '#e2e8f0';
        ctx.beginPath();
        ctx.arc(cx, cy, radius, 0, Math.PI * 2);
        ctx.arc(cx, cy, innerRadius, 0, Math.PI * 2, true);
        ctx.fill();
        legend.innerHTML = '<p class="text-slate-400">Belum ada data transaksi pada kategori ini.</p>';
        return;
    }

    let startAngle = -Math.PI / 2;
    legend.innerHTML = '';

    items.forEach((item) => {
        const slice = (item.total / total) * Math.PI * 2;
        ctx.fillStyle = item.color || '#047857';
        ctx.beginPath();
        ctx.arc(cx, cy, radius, startAngle, startAngle + slice);
        ctx.arc(cx, cy, innerRadius, startAngle + slice, startAngle, true);
        ctx.closePath();
        ctx.fill();
        startAngle += slice;

        const pct = ((item.total / total) * 100).toFixed(1);
        legend.innerHTML += `
            <div class="flex items-center justify-between gap-2 p-1.5 rounded-lg bg-slate-50 border border-slate-100">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background:${item.color}"></span>
                    <span class="font-semibold text-slate-700 truncate">${item.name}</span>
                </div>
                <div class="text-right shrink-0">
                    <div class="font-extrabold text-slate-900">${pct}%</div>
                    <div class="text-[10px] text-slate-500">${formatCompact(item.total)}</div>
                </div>
            </div>
        `;
    });
}

document.addEventListener('DOMContentLoaded', () => {
    drawPeriodChart();
    drawCategoryDonut();
    window.addEventListener('resize', drawPeriodChart);
});
</script>
@endpush
