@extends('layouts.portal')

@section('title', 'Kelola Galeri - KADIN Kota Batu')
@section('page_title', 'Manajemen Dokumentasi Galeri')
@section('page_subtitle', 'Unggah dan kelola dokumentasi kegiatan rapat anggaran, audit, dan pemberdayaan UMKM')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 h-fit">
        <h3 class="font-extrabold text-slate-900 mb-4">+ Tambah Dokumentasi</h3>
        <form action="{{ route('portal.galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Judul Dokumentasi *</label>
                <input type="text" name="title" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                <select name="category" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                    <option value="Rapat Anggaran">Rapat Anggaran</option>
                    <option value="Audit & Publikasi">Audit &amp; Publikasi</option>
                    <option value="Kunjungan Pemkot Batu">Kunjungan Pemkot Batu</option>
                    <option value="Pemberdayaan UMKM">Pemberdayaan UMKM</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Kegiatan</label>
                <input type="date" name="event_date" value="{{ date('Y-m-d') }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Gambar / Unggah Foto</label>
                <select name="preset_image" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs mb-2">
                    <option value="images/gallery-1.svg">Ilustrasi Rapat Anggaran</option>
                    <option value="images/gallery-2.svg">Ilustrasi Sinergi Pemkot Batu</option>
                    <option value="images/gallery-3.svg">Ilustrasi Investment Summit</option>
                    <option value="images/gallery-4.svg">Ilustrasi Audit &amp; Publikasi</option>
                    <option value="images/gallery-5.svg">Ilustrasi Pelatihan UMKM</option>
                </select>
                <input type="file" name="image" accept="image/*" class="text-xs text-slate-600">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan Singkat</label>
                <textarea name="description" rows="3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <button type="submit" class="w-full bg-dhl-red hover:bg-red-700 text-white font-extrabold text-sm py-2.5 rounded-xl shadow cursor-pointer">
                Simpan ke Galeri Publik
            </button>
        </form>
    </div>

    <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-5">
        @foreach ($galleries as $gal)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col">
                <img src="{{ $gal->imageUrl() }}" alt="{{ $gal->title }}" loading="lazy"
                     onerror="this.onerror=null;this.src='{{ asset('images/gallery-1.svg') }}'"
                     class="h-44 w-full object-cover">
                <div class="p-4 flex-1 flex flex-col">
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="bg-dhl-yellow text-dhl-dark font-bold px-2 py-0.5 rounded">{{ $gal->category }}</span>
                        <span class="text-slate-400">{{ optional($gal->event_date)->format('d M Y') }}</span>
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm">{{ $gal->title }}</h4>
                    <p class="text-xs text-slate-600 mt-1 flex-1">{{ $gal->description }}</p>
                    <form action="{{ route('portal.galleries.destroy', $gal) }}" method="POST" class="mt-3 pt-3 border-t border-slate-100 text-right" onsubmit="return confirm('Hapus foto dokumentasi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-bold text-dhl-red hover:underline cursor-pointer">Hapus Dokumentasi</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
