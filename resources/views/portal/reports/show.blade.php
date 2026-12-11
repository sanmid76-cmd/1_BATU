@extends('layouts.portal')

@section('title', $report->report_code . ' - Kelola Laporan Keuangan')
@section('page_title', 'Detail & Alur Persetujuan: ' . $report->report_code)
@section('page_subtitle', $report->title)

@section('content')
@php
    $user = Auth::user();
    $canEditTransactions = ($report->status !== 'published' || $user->isSuperAdmin())
        && (!$user->isMember() || in_array($report->status, ['draft', 'rejected'], true));
@endphp

<div class="mb-5 flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('portal.reports.index') }}" class="text-sm font-bold text-slate-600 hover:text-dhl-red">&larr; Kembali ke Daftar Laporan</a>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('portal.reports.download.pdf', $report) }}"
           class="inline-flex items-center gap-1.5 bg-dhl-red hover:bg-red-700 text-white font-bold text-xs px-3.5 py-2 rounded-lg shadow-sm transition"
           title="Unduh laporan dalam format PDF untuk dicetak">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Unduh PDF
        </a>
        <a href="{{ route('portal.reports.download.word', $report) }}"
           class="inline-flex items-center gap-1.5 bg-white hover:bg-amber-50 text-batu-green border border-batu-green font-bold text-xs px-3.5 py-2 rounded-lg shadow-sm transition"
           title="Unduh laporan dalam format Word (.doc) untuk dicetak/diubah">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Unduh Word
        </a>
        @if ($report->status === 'published')
            <a href="{{ route('public.report.detail', $report->report_code) }}" target="_blank"
               class="bg-emerald-100 text-emerald-900 font-bold text-xs px-3.5 py-2 rounded-lg">
                Lihat Tampilan Publik &nearr;
            </a>
        @endif
        @if ($canEditTransactions)
            <a href="{{ route('portal.reports.edit', $report) }}" class="bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold text-xs px-3.5 py-2 rounded-lg">
                Edit Info Periode
            </a>
        @endif
    </div>
</div>

{{-- Revision Alert --}}
@if ($report->status === 'rejected' && $report->revision_note)
    <div class="mb-6 bg-rose-50 border-l-4 border-dhl-red p-4 rounded-r-xl">
        <div class="text-xs font-extrabold uppercase text-dhl-red">Catatan Revisi dari Pimpinan / Verifikator:</div>
        <p class="text-sm text-rose-900 font-semibold mt-1">{{ $report->revision_note }}</p>
    </div>
@endif

{{-- Summary & Approval Action Box --}}
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <span class="font-mono text-xs font-extrabold bg-dhl-yellow text-dhl-dark px-2.5 py-1 rounded">{{ $report->report_code }}</span>
            <span class="ml-2 text-xs font-bold px-3 py-1 rounded-full border {{ $report->statusBadgeClass() }}">{{ $report->statusLabel() }}</span>
        </div>
        <div class="text-xs text-slate-500 font-semibold">
            Periode: {{ $report->start_date->format('d M Y') }} - {{ $report->end_date->format('d M Y') }}
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
            <div class="text-xs font-bold text-slate-500">Saldo Awal</div>
            <div class="text-lg font-black text-slate-900 mt-0.5">Rp {{ number_format($report->opening_balance, 0, ',', '.') }}</div>
        </div>
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200">
            <div class="text-xs font-bold text-emerald-700">Total Pemasukan</div>
            <div class="text-lg font-black text-batu-green mt-0.5">Rp {{ number_format($report->total_income, 0, ',', '.') }}</div>
        </div>
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200">
            <div class="text-xs font-bold text-rose-700">Total Pengeluaran</div>
            <div class="text-lg font-black text-dhl-red mt-0.5">Rp {{ number_format($report->total_expense, 0, ',', '.') }}</div>
        </div>
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-300">
            <div class="text-xs font-bold text-amber-900">Saldo Akhir</div>
            <div class="text-lg font-black text-slate-900 mt-0.5">Rp {{ number_format($report->closing_balance, 0, ',', '.') }}</div>
        </div>
    </div>

    {{-- Role-Specific Workflow Controls --}}
    <div class="pt-5 border-t border-slate-200 space-y-4">
        {{-- Step 1: Member/Admin Submit --}}
        @if (in_array($report->status, ['draft', 'rejected'], true))
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-emerald-50/70 border border-emerald-200 rounded-xl p-4">
                <div class="text-xs text-emerald-950">
                    <span class="font-extrabold">Tahap Penyusunan:</span> Setelah semua transaksi terinput, ajukan laporan ini kepada Kepala Bidang Keuangan untuk diverifikasi.
                </div>
                <form action="{{ route('portal.reports.submit', $report) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-batu-green hover:bg-emerald-800 text-white text-xs font-extrabold px-5 py-2.5 rounded-lg shadow cursor-pointer">
                        Ajukan ke Kepala Keuangan &rarr;
                    </button>
                </form>
            </div>
        @endif

        {{-- Step 2: Kepala Keuangan (Admin) & Ketua KADIN (Super Admin) Verification --}}
        @if ($report->status === 'pending_admin' && $user->hasRole(['admin', 'super_admin']))
            <div class="bg-amber-50 border border-amber-300 rounded-xl p-4 space-y-3">
                <div class="text-xs font-extrabold text-amber-950">
                    Otorisasi Kepala Keuangan: Periksa bukti transaksi sebelum meneruskan laporan ke Ketua KADIN Kota Batu.
                </div>
                <div class="flex flex-col md:flex-row gap-3 items-stretch md:items-end">
                    <form action="{{ route('portal.reports.verify', $report) }}" method="POST">
                        @csrf
                        <input type="hidden" name="decision" value="verify">
                        <button type="submit" class="bg-batu-green hover:bg-emerald-800 text-white text-xs font-extrabold px-5 py-2.5 rounded-lg shadow cursor-pointer">
                            &check; Verifikasi &amp; Teruskan ke Ketua KADIN
                        </button>
                    </form>

                    <form action="{{ route('portal.reports.verify', $report) }}" method="POST" class="flex-1 flex flex-col sm:flex-row gap-2">
                        @csrf
                        <input type="hidden" name="decision" value="reject">
                        <input type="text" name="revision_note" required placeholder="Alasan pengembalian revisi..."
                               class="flex-1 rounded-lg border border-amber-300 bg-white px-3 py-2 text-xs">
                        <button type="submit" class="bg-dhl-red hover:bg-red-700 text-white text-xs font-bold px-4 py-2 rounded-lg cursor-pointer">
                            Kembalikan Revisi
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Step 3: Ketua KADIN (Super Admin ONLY) Final Approval & Publish --}}
        @if ($report->status === 'verified_admin')
            @if ($user->isSuperAdmin())
                <div class="bg-sky-50 border border-sky-300 rounded-xl p-4 space-y-3">
                    <div class="text-xs font-extrabold text-sky-950">
                        Otorisasi Final Ketua KADIN (Super Admin): Laporan telah diverifikasi oleh {{ optional($report->verifier)->name }}. Setujui untuk mempublikasikan ke masyarakat.
                    </div>
                    <div class="flex flex-col md:flex-row gap-3 items-stretch md:items-end">
                        <form action="{{ route('portal.reports.approve', $report) }}" method="POST">
                            @csrf
                            <input type="hidden" name="decision" value="publish">
                            <button type="submit" class="bg-dhl-red hover:bg-red-700 text-white text-xs font-extrabold px-5 py-2.5 rounded-lg shadow cursor-pointer">
                                &check; Setujui Final &amp; Publikasikan ke Publik
                            </button>
                        </form>

                        <form action="{{ route('portal.reports.approve', $report) }}" method="POST" class="flex-1 flex flex-col sm:flex-row gap-2">
                            @csrf
                            <input type="hidden" name="decision" value="reject">
                            <input type="text" name="revision_note" required placeholder="Catatan revisi dari Ketua KADIN..."
                                   class="flex-1 rounded-lg border border-sky-300 bg-white px-3 py-2 text-xs">
                            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-4 py-2 rounded-lg cursor-pointer">
                                Tolak / Minta Revisi
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="bg-sky-50 border border-sky-200 rounded-xl p-4 text-xs font-semibold text-sky-900">
                    Laporan ini sudah terverifikasi oleh Kepala Keuangan dan sedang menunggu persetujuan final serta publikasi oleh <strong>Ketua KADIN Kota Batu (Super Admin)</strong>.
                </div>
            @endif
        @endif

        @if ($report->status === 'published' && $user->isSuperAdmin())
            <div class="flex items-center justify-between bg-emerald-50 border border-emerald-200 rounded-xl p-4">
                <span class="text-xs font-bold text-emerald-900">Laporan aktif tampil di Dashboard Publik sejak {{ optional($report->published_at)->format('d M Y H:i') }}.</span>
                <form action="{{ route('portal.reports.approve', $report) }}" method="POST">
                    @csrf
                    <input type="hidden" name="decision" value="unpublish">
                    <button type="submit" class="bg-slate-800 hover:bg-dhl-red text-white text-xs font-bold px-4 py-2 rounded-lg cursor-pointer">
                        Tarik Publikasi
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>

{{-- Add Transaction Form (When Editable) --}}
@if ($canEditTransactions)
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-6">
        <h3 class="text-base font-extrabold text-slate-900 mb-4">+ Tambah Rincian Transaksi Pemasukan / Pengeluaran</h3>
        <form action="{{ route('portal.reports.transactions.store', $report) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                <select name="category_id" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">
                            [{{ $cat->type === 'income' ? 'MASUK' : 'KELUAR' }}] {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Transaksi *</label>
                <input type="text" name="transaction_code" value="TRX-{{ date('ym') }}-{{ rand(10,99) }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Transaksi *</label>
                <input type="date" name="transaction_date" value="{{ $report->start_date->format('Y-m-d') }}" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nominal (Rp) *</label>
                <input type="number" name="amount" required min="1000" step="500" placeholder="1500000" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-bold">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Uraian Transaksi *</label>
                <input type="text" name="description" required placeholder="Mis. Pembayaran vendor pelatihan kemasan UMKM..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Sumber Dana / Penerima *</label>
                <input type="text" name="source_or_recipient" required placeholder="Nama pihak / instansi" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">No. Bukti / Kuitansi</label>
                <input type="text" name="evidence_number" placeholder="BKK / KWT / SP2D" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-mono">
            </div>

            <div class="sm:col-span-2 lg:col-span-4 flex justify-end">
                <button type="submit" class="bg-dhl-red hover:bg-red-700 text-white text-xs font-extrabold px-5 py-2.5 rounded-xl shadow cursor-pointer">
                    + Tambahkan Transaksi ke Laporan
                </button>
            </div>
        </form>
    </div>
@endif

{{-- Transactions List --}}
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
        <h3 class="font-extrabold text-slate-900">Daftar Transaksi dalam Laporan ({{ $report->transactions->count() }})</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100 text-xs uppercase text-slate-600 font-bold">
                <tr>
                    <th class="px-5 py-3">Tanggal &amp; Kode</th>
                    <th class="px-4 py-3">Jenis &amp; Kategori</th>
                    <th class="px-4 py-3">Uraian &amp; Pihak Terkait</th>
                    <th class="px-4 py-3">No. Bukti</th>
                    <th class="px-4 py-3 text-right">Nominal</th>
                    @if ($canEditTransactions)
                        <th class="px-5 py-3 text-right">Hapus</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($report->transactions->sortBy('transaction_date') as $tx)
                    <tr>
                        <td class="px-5 py-3.5 text-xs">
                            <div class="font-bold text-slate-900">{{ $tx->transaction_date->format('d M Y') }}</div>
                            <div class="font-mono text-slate-500">{{ $tx->transaction_code }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs">
                            <span class="inline-block font-extrabold px-2 py-0.5 rounded {{ $tx->type === 'income' ? 'bg-emerald-100 text-batu-green' : 'bg-rose-100 text-dhl-red' }}">
                                {{ $tx->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                            </span>
                            <div class="font-semibold text-slate-700 mt-1">{{ $tx->category->name }}</div>
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="font-semibold text-slate-900 text-xs sm:text-sm">{{ $tx->description }}</div>
                            <div class="text-xs text-slate-500">{{ $tx->source_or_recipient }}</div>
                        </td>
                        <td class="px-4 py-3.5 text-xs font-mono text-slate-600">{{ $tx->evidence_number ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-right font-extrabold whitespace-nowrap {{ $tx->type === 'income' ? 'text-batu-green' : 'text-dhl-red' }}">
                            {{ $tx->type === 'income' ? '+' : '-' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                        </td>
                        @if ($canEditTransactions)
                            <td class="px-5 py-3.5 text-right">
                                <form action="{{ route('portal.reports.transactions.destroy', [$report, $tx]) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-dhl-red hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-400">Belum ada transaksi yang dicatat pada laporan ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
