@extends('layouts.portal')

@section('title', 'Tulis Berita - KADIN Kota Batu')
@section('page_title', 'Tulis Berita Baru')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <form action="{{ route('portal.news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Berita *</label>
            <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                <select name="category" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    <option value="Transparansi Anggaran">Transparansi Anggaran</option>
                    <option value="UMKM & Investasi">UMKM &amp; Investasi</option>
                    <option value="Kegiatan KADIN">Kegiatan KADIN</option>
                    <option value="Pengumuman">Pengumuman</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ilustrasi Bawaan / Unggah Gambar</label>
                <select name="preset_image" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm mb-2">
                    <option value="images/news-1.svg">Banner Transparansi Anggaran</option>
                    <option value="images/news-2.svg">Banner Pemberdayaan UMKM</option>
                    <option value="images/news-3.svg">Banner Audit Independen</option>
                    <option value="images/news-4.svg">Banner Rencana Anggaran</option>
                </select>
                <input type="file" name="image" accept="image/*" class="text-xs text-slate-600">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Singkat *</label>
            <textarea name="excerpt" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('excerpt') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Sumber Media / Penerbit (Opsional)</label>
                <input type="text" name="source_name" value="{{ old('source_name') }}" placeholder="Mis. Tugumalang.id / Antara News / KADIN Batu Kota"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tautan Sumber Berita (Opsional)</label>
                <input type="url" name="source_url" value="{{ old('source_url') }}" placeholder="https://kadinbatukabkota.org"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Isi Lengkap Berita *</label>
            <textarea name="content" rows="7" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('content') }}</textarea>
        </div>

        <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_published" value="1" checked class="rounded border-slate-300 text-batu-green">
            <span>Terbitkan langsung ke halaman publik</span>
        </label>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-dhl-red hover:bg-red-700 text-white font-extrabold text-sm px-6 py-2.5 rounded-xl shadow cursor-pointer">Simpan Berita</button>
            <a href="{{ route('portal.news.index') }}" class="text-sm font-bold text-slate-500">Batal</a>
        </div>
    </form>
</div>
@endsection
