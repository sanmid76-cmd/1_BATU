@extends('layouts.portal')

@section('title', 'Edit Berita - KADIN Kota Batu')
@section('page_title', 'Edit Berita')

@section('content')
<div class="max-w-3xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <form action="{{ route('portal.news.update', $news) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Judul Berita *</label>
            <input type="text" name="title" value="{{ old('title', $news->title) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                <select name="category" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
                    @foreach (['Transparansi Anggaran', 'UMKM & Investasi', 'Kegiatan KADIN', 'Pengumuman'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $news->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Ganti Gambar (Opsional)</label>
                <input type="file" name="image" accept="image/*" class="text-xs text-slate-600 mt-1">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Singkat *</label>
            <textarea name="excerpt" rows="2" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('excerpt', $news->excerpt) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Sumber Media / Penerbit (Opsional)</label>
                <input type="text" name="source_name" value="{{ old('source_name', $news->source_name) }}" placeholder="Mis. Tugumalang.id / Antara News"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tautan Sumber Berita (Opsional)</label>
                <input type="url" name="source_url" value="{{ old('source_url', $news->source_url) }}" placeholder="https://kadinbatukabkota.org"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Isi Lengkap Berita *</label>
            <textarea name="content" rows="7" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('content', $news->content) }}</textarea>
        </div>

        <label class="inline-flex items-center gap-2 text-sm font-semibold text-slate-700 cursor-pointer">
            <input type="checkbox" name="is_published" value="1" {{ $news->is_published ? 'checked' : '' }} class="rounded border-slate-300 text-batu-green">
            <span>Publikasikan di halaman depan</span>
        </label>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-dhl-red hover:bg-red-700 text-white font-extrabold text-sm px-6 py-2.5 rounded-xl shadow cursor-pointer">Simpan Perubahan</button>
            <a href="{{ route('portal.news.index') }}" class="text-sm font-bold text-slate-500">Batal</a>
        </div>
    </form>
</div>
@endsection
