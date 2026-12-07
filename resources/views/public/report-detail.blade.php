@extends('layouts.public')

@section('title', $report->report_code . ' - Rincian Laporan Keuangan KADIN Kota Batu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('public.home') }}#daftar-laporan" class="text-sm font-bold text-slate-600 hover:text-dhl-red">&larr; Kembali ke Dashboard Keuangan</a>
        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-4 py-2 rounded-lg cursor-pointer">
                Cetak / Simpan PDF
            </button>
            <a href="{{ route('public.feedback') }}" class="bg-dhl-yellow hover:bg-amber-300 text-dhl-dark text-xs font-extrabold px-4 py-2 rounded-lg">
                Tanyakan Laporan Ini
            </a>
        </div>
    </div>

    {{-- Report Header Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 mb-8 border-t-4 border-t-dhl-yellow">
        <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="font-mono text-xs font-extrabold bg-dhl-yellow text-dhl-dark px-2.5 py-1 rounded">{{ $report->report_code }}</span>
                    <span class="text-xs font-bold bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">Disetujui &amp; Dipublikasikan</span>
                    <span class="text-xs font-semibold text-slate-500 capitalize">Periode {{ $report->period_type }} • {{ $report->period_label }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900">{{ $report->title }}</h1>
                <p class="text-sm text-slate-600 mt-2 max-w-3xl leading-relaxed">{{ $report->summary }}</p>
            </div>
        </div>

        {{-- 4 KPI Figures --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                <div class="text-xs font-bold text-slate-500">Saldo Awal Periode</div>
                <div class="text-lg font-black text-slate-800 mt-1">Rp {{ number_format($report->opening_balance, 0, ',', '.') }}</div>
            </div>
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                <div class="text-xs font-bold text-emerald-700">Total Pemasukan (+)</div>
                <div class="text-lg font-black text-batu-green mt-1">Rp {{ number_format($report->total_income, 0, ',', '.') }}</div>
            </div>
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200">
                <div class="text-xs font-bold text-rose-700">Total Pengeluaran (-)</div>
                <div class="text-lg font-black text-dhl-red mt-1">Rp {{ number_format($report->total_expense, 0, ',', '.') }}</div>
            </div>
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-300">
                <div class="text-xs font-bold text-amber-900">Saldo Akhir Periode</div>
                <div class="text-lg font-black text-slate-900 mt-1">Rp {{ number_format($report->closing_balance, 0, ',', '.') }}</div>
            </div>
        </div>

        {{-- Governance 3-Tier Chain --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-5 border-t border-slate-200 text-xs">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-emerald-100 text-batu-green font-black flex items-center justify-center">1</span>
                <div>
                    <div class="text-slate-400 font-bold uppercase">Disusun (Anggota Keuangan)</div>
                    <div class="font-bold text-slate-900">{{ optional($report->creator)->name ?? '-' }}</div>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-amber-100 text-amber-800 font-black flex items-center justify-center">2</span>
                <div>
                    <div class="text-slate-400 font-bold uppercase">Diverifikasi (Kepala Keuangan)</div>
                    <div class="font-bold text-slate-900">{{ optional($report->verifier)->name ?? '-' }} • {{ optional($report->verified_at)->format('d M Y') }}</div>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-full bg-rose-100 text-dhl-red font-black flex items-center justify-center">3</span>
                <div>
                    <div class="text-slate-400 font-bold uppercase">Disetujui (Ketua KADIN)</div>
                    <div class="font-bold text-slate-900">{{ optional($report->approver)->name ?? '-' }} • {{ optional($report->approved_at)->format('d M Y') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Category Summary --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 mb-8">
        <h2 class="text-lg font-extrabold text-slate-900 mb-4">Ringkasan per Kategori Anggaran</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($categorySummary as $cat)
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 flex items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full" style="background:{{ $cat['color'] }}"></span>
                            <span class="text-xs font-extrabold uppercase {{ $cat['type'] === 'income' ? 'text-batu-green' : 'text-dhl-red' }}">
                                {{ $cat['type'] === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                            </span>
                        </div>
                        <div class="text-sm font-bold text-slate-900 mt-1">{{ $cat['name'] }}</div>
                        <div class="text-xs text-slate-500">{{ $cat['count'] }} transaksi tercatat</div>
                    </div>
                    <div class="text-sm font-black text-slate-900 whitespace-nowrap">
                        Rp {{ number_format($cat['total'], 0, ',', '.') }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Transactions Detail Tables --}}
    <div class="space-y-8">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-emerald-50 border-b border-emerald-200 flex items-center justify-between">
                <h3 class="font-extrabold text-emerald-900">Rincian Transaksi Pemasukan</h3>
                <span class="text-xs font-bold text-batu-green">{{ $incomeTransactions->count() }} Item</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-bold">
                        <tr>
                            <th class="px-6 py-3">Tanggal &amp; Kode</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Uraian &amp; Sumber Dana</th>
                            <th class="px-4 py-3">No. Bukti</th>
                            <th class="px-6 py-3 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($incomeTransactions as $tx)
                            <tr>
                                <td class="px-6 py-3.5 text-xs">
                                    <div class="font-bold text-slate-900">{{ $tx->transaction_date->format('d M Y') }}</div>
                                    <div class="font-mono text-slate-500">{{ $tx->transaction_code }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs font-bold text-slate-700">{{ $tx->category->name }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $tx->description }}</div>
                                    <div class="text-xs text-slate-500">Sumber: {{ $tx->source_or_recipient }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs font-mono text-slate-600">{{ $tx->evidence_number ?? '-' }}</td>
                                <td class="px-6 py-3.5 text-right font-extrabold text-batu-green whitespace-nowrap">
                                    Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-6 text-center text-slate-400">Tidak ada transaksi pemasukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-rose-50 border-b border-rose-200 flex items-center justify-between">
                <h3 class="font-extrabold text-rose-900">Rincian Transaksi Pengeluaran</h3>
                <span class="text-xs font-bold text-dhl-red">{{ $expenseTransactions->count() }} Item</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-bold">
                        <tr>
                            <th class="px-6 py-3">Tanggal &amp; Kode</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Uraian &amp; Pihak Penerima</th>
                            <th class="px-4 py-3">No. Bukti</th>
                            <th class="px-6 py-3 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($expenseTransactions as $tx)
                            <tr>
                                <td class="px-6 py-3.5 text-xs">
                                    <div class="font-bold text-slate-900">{{ $tx->transaction_date->format('d M Y') }}</div>
                                    <div class="font-mono text-slate-500">{{ $tx->transaction_code }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs font-bold text-slate-700">{{ $tx->category->name }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="font-semibold text-slate-900">{{ $tx->description }}</div>
                                    <div class="text-xs text-slate-500">Penerima: {{ $tx->source_or_recipient }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-xs font-mono text-slate-600">{{ $tx->evidence_number ?? '-' }}</td>
                                <td class="px-6 py-3.5 text-right font-extrabold text-dhl-red whitespace-nowrap">
                                    Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-6 text-center text-slate-400">Tidak ada transaksi pengeluaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
