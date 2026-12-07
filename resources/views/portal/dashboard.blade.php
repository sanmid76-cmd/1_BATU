@extends('layouts.portal')

@section('title', 'Dashboard Internal - KADIN Kota Batu')
@section('page_title', 'Dashboard Pengelola Keuangan')
@section('page_subtitle', 'Selamat datang, ' . $user->name . ' (' . $user->roleLabel() . ')')

@section('content')
{{-- Role Banner --}}
<div class="bg-slate-900 text-white rounded-2xl p-6 mb-8 border-l-4 border-dhl-yellow shadow-md flex flex-col md:flex-row md:items-center justify-between gap-4">
    <div>
        <span class="inline-block text-xs font-extrabold uppercase tracking-wider px-3 py-1 rounded-full mb-2
            @if($user->isSuperAdmin()) bg-dhl-red text-white
            @elseif($user->isAdmin()) bg-dhl-yellow text-dhl-dark
            @else bg-batu-green text-white @endif">
            Akses: {{ $user->roleLabel() }}
        </span>
        <h2 class="text-xl font-black">
            @if($user->isSuperAdmin())
                Otoritas Final Persetujuan, Publikasi &amp; Pengawasan KADIN Kota Batu
            @elseif($user->isAdmin())
                Verifikasi Teknis Laporan Keuangan, Publikasi Berita/Galeri &amp; Tanggapan Publik
            @else
                Penyusunan Draft Laporan Keuangan &amp; Pencatatan Transaksi Harian
            @endif
        </h2>
        <p class="text-xs text-slate-300 mt-1">
            @if($user->isSuperAdmin())
                Anda dapat menyetujui laporan terverifikasi untuk dipublikasikan ke masyarakat, mengelola akun pengelola, dan memeriksa jejak audit.
            @elseif($user->isAdmin())
                Periksa kelengkapan bukti transaksi yang diajukan Anggota Keuangan sebelum diteruskan ke Ketua KADIN.
            @else
                Input pemasukan/pengeluaran ke dalam draft laporan keuangan lalu ajukan kepada Kepala Keuangan untuk diverifikasi.
            @endif
        </p>
    </div>

    <a href="{{ route('portal.reports.create') }}"
       class="bg-dhl-yellow hover:bg-amber-300 text-dhl-dark font-extrabold text-sm px-5 py-3 rounded-xl shadow shrink-0 text-center">
        + Buat Laporan Baru
    </a>
</div>

{{-- Financial & Workflow KPIs --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <div class="text-xs font-bold text-slate-500 uppercase">Pemasukan Terpublikasi</div>
        <div class="text-xl font-black text-batu-green mt-1">Rp {{ number_format($publishedIncome, 0, ',', '.') }}</div>
        <div class="text-xs text-slate-400 mt-1">{{ $statusCounts['published'] }} laporan aktif di publik</div>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <div class="text-xs font-bold text-slate-500 uppercase">Pengeluaran Terpublikasi</div>
        <div class="text-xl font-black text-dhl-red mt-1">Rp {{ number_format($publishedExpense, 0, ',', '.') }}</div>
        <div class="text-xs text-slate-400 mt-1">Saldo terkini: Rp {{ number_format($currentBalance, 0, ',', '.') }}</div>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <div class="text-xs font-bold text-slate-500 uppercase">Antrean Persetujuan</div>
        <div class="text-xl font-black text-amber-600 mt-1">{{ $statusCounts['pending_admin'] + $statusCounts['verified_admin'] }} Laporan</div>
        <div class="text-xs text-slate-400 mt-1">{{ $statusCounts['pending_admin'] }} di Kepala Keuangan • {{ $statusCounts['verified_admin'] }} di Ketua</div>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <div class="text-xs font-bold text-slate-500 uppercase">Feedback Publik Masuk</div>
        <div class="text-xl font-black text-slate-900 mt-1">{{ $openFeedbackCount }} Perlu Tindak Lanjut</div>
        <div class="text-xs text-slate-400 mt-1">{{ $newsCount }} berita • {{ $galleryCount }} galeri</div>
    </div>
</div>

{{-- Action Queue Tailored to Role --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-slate-900">Tugas Prioritas Anda</h3>
                <p class="text-xs text-slate-500">Laporan keuangan yang memerlukan tindakan sesuai peran Anda</p>
            </div>
            <a href="{{ route('portal.reports.index') }}" class="text-xs font-bold text-dhl-red hover:underline">Semua Laporan &rarr;</a>
        </div>
        <div class="divide-y divide-slate-200">
            @forelse ($actionQueue as $rep)
                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-amber-50/40">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-mono text-xs font-bold bg-dhl-yellow text-dhl-dark px-2 py-0.5 rounded">{{ $rep->report_code }}</span>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full border {{ $rep->statusBadgeClass() }}">{{ $rep->statusLabel() }}</span>
                        </div>
                        <div class="font-bold text-sm text-slate-900">{{ $rep->title }}</div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            Masuk: Rp {{ number_format($rep->total_income, 0, ',', '.') }} • Keluar: Rp {{ number_format($rep->total_expense, 0, ',', '.') }}
                        </div>
                    </div>
                    <a href="{{ route('portal.reports.show', $rep) }}"
                       class="bg-slate-900 hover:bg-dhl-red text-white text-xs font-bold px-4 py-2 rounded-lg shrink-0 text-center transition">
                        Proses Laporan &rarr;
                    </a>
                </div>
            @empty
                <div class="p-8 text-center text-sm text-slate-500">
                    Tidak ada antrean laporan mendesak untuk peran Anda saat ini.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Recent Feedbacks --}}
    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
            <h3 class="font-extrabold text-slate-900">Feedback Publik Terbaru</h3>
            <a href="{{ route('portal.feedbacks.index') }}" class="text-xs font-bold text-dhl-red hover:underline">Kelola &rarr;</a>
        </div>
        <div class="divide-y divide-slate-200">
            @forelse ($recentFeedbacks as $fb)
                <div class="p-4">
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="font-mono font-bold text-slate-500">{{ $fb->ticket_code }}</span>
                        <span class="px-2 py-0.5 rounded-full font-bold {{ $fb->status === 'dijawab' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $fb->statusLabel() }}
                        </span>
                    </div>
                    <div class="font-bold text-sm text-slate-900 truncate">{{ $fb->subject }}</div>
                    <div class="text-xs text-slate-500 mt-0.5">{{ $fb->sender_name }} • {{ $fb->created_at->diffForHumans() }}</div>
                </div>
            @empty
                <div class="p-6 text-center text-xs text-slate-400">Belum ada feedback masuk.</div>
            @endforelse
        </div>
    </div>
</div>

{{-- Super Admin Recent Audit Trail --}}
@if ($user->isSuperAdmin() && $recentLogs->isNotEmpty())
    <div class="mt-8 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
            <h3 class="font-extrabold text-slate-900">Jejak Audit Aktivitas Terbaru (Khusus Ketua KADIN)</h3>
            <a href="{{ route('portal.audit.index') }}" class="text-xs font-bold text-dhl-red hover:underline">Lihat Lengkap &rarr;</a>
        </div>
        <div class="divide-y divide-slate-200 text-xs">
            @foreach ($recentLogs as $log)
                <div class="px-6 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <span class="font-mono font-bold bg-slate-100 text-slate-700 px-2 py-0.5 rounded mr-2">{{ $log->action }}</span>
                        <span class="font-semibold text-slate-800">{{ $log->description }}</span>
                    </div>
                    <div class="text-slate-400 shrink-0">
                        {{ optional($log->user)->name ?? 'Sistem' }} • {{ $log->created_at->format('d M Y H:i') }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
