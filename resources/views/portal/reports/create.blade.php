@extends('layouts.portal')

@section('title', 'Buat Laporan Keuangan - KADIN Kota Batu')
@section('page_title', 'Buat Laporan Keuangan Baru')
@section('page_subtitle', 'Langkah awal penyusunan draft laporan sebelum pengisian rincian transaksi')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <form action="{{ route('portal.reports.store') }}" method="POST" class="space-y-5">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kode Laporan Unik *</label>
                <input type="text" name="report_code" value="{{ old('report_code', 'LKP-KB-' . date('Y') . '-' . rand(10, 99)) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Anggaran *</label>
                <input type="number" name="fiscal_year" value="{{ old('fiscal_year', date('Y')) }}" required min="2020" max="2035"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Laporan Keuangan *</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   placeholder="Contoh: Laporan Keuangan Triwulan IV Tahun 2026 KADIN Kota Batu"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Periode *</label>
                <select name="period_type" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    <option value="triwulan" {{ old('period_type') === 'triwulan' ? 'selected' : '' }}>Triwulanan</option>
                    <option value="bulanan" {{ old('period_type') === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                    <option value="tahunan" {{ old('period_type') === 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                    <option value="program" {{ old('period_type') === 'program' ? 'selected' : '' }}>Program Khusus</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Label Periode *</label>
                <input type="text" name="period_label" value="{{ old('period_label') }}" required placeholder="Mis. Triwulan IV 2026"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Mulai *</label>
                <input type="date" name="start_date" value="{{ old('start_date', date('Y-m-01')) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Selesai *</label>
                <input type="date" name="end_date" value="{{ old('end_date', date('Y-m-t')) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Saldo Awal Kas (Rp) *</label>
                <input type="number" name="opening_balance" value="{{ old('opening_balance', 0) }}" required min="0" step="1000" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Eksekutif Laporan</label>
            <textarea name="summary" rows="3" placeholder="Jelaskan fokus penggunaan anggaran dan capaian utama pada periode ini..."
                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('summary') }}</textarea>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-dhl-red hover:bg-red-700 text-white font-extrabold text-sm px-6 py-3 rounded-xl shadow cursor-pointer">
                Simpan Draft &amp; Lanjut Isi Transaksi
            </button>
            <a href="{{ route('portal.reports.index') }}" class="text-sm font-bold text-slate-500 hover:text-slate-800 px-3 py-2">Batal</a>
        </div>
    </form>
</div>
@endsection
