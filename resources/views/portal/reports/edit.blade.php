@extends('layouts.portal')

@section('title', 'Edit Laporan ' . $report->report_code)
@section('page_title', 'Edit Informasi Laporan ' . $report->report_code)

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <form action="{{ route('portal.reports.update', $report) }}" method="POST" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Laporan Keuangan *</label>
            <input type="text" name="title" value="{{ old('title', $report->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Anggaran *</label>
                <input type="number" name="fiscal_year" value="{{ old('fiscal_year', $report->fiscal_year) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Periode *</label>
                <select name="period_type" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    @foreach (['triwulan' => 'Triwulanan', 'bulanan' => 'Bulanan', 'tahunan' => 'Tahunan', 'program' => 'Program Khusus'] as $k => $lbl)
                        <option value="{{ $k }}" {{ old('period_type', $report->period_type) === $k ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Label Periode *</label>
                <input type="text" name="period_label" value="{{ old('period_label', $report->period_label) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Mulai *</label>
                <input type="date" name="start_date" value="{{ old('start_date', $report->start_date->format('Y-m-d')) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Selesai *</label>
                <input type="date" name="end_date" value="{{ old('end_date', $report->end_date->format('Y-m-d')) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Saldo Awal (Rp) *</label>
                <input type="number" name="opening_balance" value="{{ old('opening_balance', (int)$report->opening_balance) }}" required min="0" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Eksekutif</label>
            <textarea name="summary" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('summary', $report->summary) }}</textarea>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="bg-dhl-red hover:bg-red-700 text-white font-extrabold text-sm px-6 py-2.5 rounded-xl shadow cursor-pointer">Simpan Perubahan</button>
            <a href="{{ route('portal.reports.show', $report) }}" class="text-sm font-bold text-slate-500 hover:text-slate-800 px-3 py-2">Kembali</a>
        </div>
    </form>
</div>
@endsection
