@extends('layouts.portal')

@section('title', 'Kelola Laporan Keuangan - KADIN Kota Batu')
@section('page_title', 'Manajemen Laporan Keuangan')
@section('page_subtitle', 'Daftar seluruh laporan keuangan dari tahap draft hingga publikasi resmi')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <form action="{{ route('portal.reports.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
        <select name="status" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-700">
            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
            <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft (Anggota)</option>
            <option value="pending_admin" {{ $status === 'pending_admin' ? 'selected' : '' }}>Menunggu Kepala Keuangan</option>
            <option value="verified_admin" {{ $status === 'verified_admin' ? 'selected' : '' }}>Menunggu Ketua KADIN</option>
            <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Dipublikasikan</option>
            <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Perlu Revisi</option>
        </select>

        <select name="year" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs sm:text-sm font-bold text-slate-700">
            <option value="all" {{ $year === 'all' ? 'selected' : '' }}>Semua Tahun</option>
            @foreach ($years as $yr)
                <option value="{{ $yr }}" {{ (string)$year === (string)$yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
            @endforeach
        </select>
    </form>

    <a href="{{ route('portal.reports.create') }}"
       class="bg-dhl-red hover:bg-red-700 text-white font-extrabold text-sm px-5 py-2.5 rounded-xl shadow text-center">
        + Buat Laporan Keuangan Baru
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100 text-slate-600 text-xs uppercase font-bold">
                <tr>
                    <th class="px-6 py-3.5">Kode &amp; Judul Laporan</th>
                    <th class="px-4 py-3.5">Periode</th>
                    <th class="px-4 py-3.5 text-right">Pemasukan</th>
                    <th class="px-4 py-3.5 text-right">Pengeluaran</th>
                    <th class="px-4 py-3.5 text-right">Saldo Akhir</th>
                    <th class="px-4 py-3.5">Status Tata Kelola</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($reports as $rep)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4">
                            <span class="font-mono text-xs font-extrabold bg-dhl-yellow text-dhl-dark px-2 py-0.5 rounded">{{ $rep->report_code }}</span>
                            <div class="font-bold text-slate-900 mt-1">{{ $rep->title }}</div>
                            <div class="text-xs text-slate-400">Penyusun: {{ optional($rep->creator)->name }}</div>
                        </td>
                        <td class="px-4 py-4 text-xs text-slate-600">
                            <div class="font-bold text-slate-800">{{ $rep->period_label }}</div>
                            <div class="capitalize">{{ $rep->period_type }} • {{ $rep->fiscal_year }}</div>
                        </td>
                        <td class="px-4 py-4 text-right font-bold text-batu-green whitespace-nowrap">Rp {{ number_format($rep->total_income, 0, ',', '.') }}</td>
                        <td class="px-4 py-4 text-right font-bold text-dhl-red whitespace-nowrap">Rp {{ number_format($rep->total_expense, 0, ',', '.') }}</td>
                        <td class="px-4 py-4 text-right font-extrabold text-slate-900 whitespace-nowrap">Rp {{ number_format($rep->closing_balance, 0, ',', '.') }}</td>
                        <td class="px-4 py-4">
                            <span class="inline-block text-[11px] font-bold px-2.5 py-1 rounded-full border {{ $rep->statusBadgeClass() }}">
                                {{ $rep->statusLabel() }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex flex-wrap justify-end gap-1.5">
                                <a href="{{ route('portal.reports.show', $rep) }}"
                                   class="inline-flex items-center bg-slate-900 hover:bg-dhl-red text-white text-xs font-bold px-3.5 py-2 rounded-lg transition">
                                    Kelola / Detail
                                </a>
                                <a href="{{ route('portal.reports.download.pdf', $rep) }}"
                                   class="inline-flex items-center bg-dhl-red hover:bg-red-700 text-white text-xs font-bold px-3.5 py-2 rounded-lg transition"
                                   title="Unduh PDF untuk dicetak">
                                    &darr; PDF
                                </a>
                                <a href="{{ route('portal.reports.download.word', $rep) }}"
                                   class="inline-flex items-center bg-white hover:bg-amber-50 text-batu-green border border-batu-green text-xs font-bold px-3.5 py-2 rounded-lg transition"
                                   title="Unduh Word (.doc) untuk dicetak/diubah">
                                    &darr; Word
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-slate-500">Belum ada data laporan keuangan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
