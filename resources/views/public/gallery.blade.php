@extends('layouts.public')

@section('title', 'Galeri Dokumentasi - KADIN Kota Batu')

@section('content')
<div class="bg-slate-900 text-white py-12 border-b-4 border-dhl-yellow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-extrabold uppercase tracking-widest text-dhl-yellow">Dokumentasi Kegiatan</span>
        <h1 class="text-3xl sm:text-4xl font-black mt-1">Galeri Transparansi &amp; Program KADIN Kota Batu</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl">Rekam jejak rapat anggaran, penyerahan audit eksternal, sinergi bersama Pemerintah Kota Batu, dan pelatihan UMKM.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- Category Tabs --}}
    <div class="flex flex-wrap items-center gap-2 mb-8">
        <a href="{{ route('public.gallery') }}"
           class="px-4 py-2 rounded-full text-xs font-bold transition {{ $category === 'all' ? 'bg-dhl-red text-white shadow' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
            Semua Dokumentasi
        </a>
        @foreach ($categories as $cat)
            <a href="{{ route('public.gallery', ['category' => $cat]) }}"
               class="px-4 py-2 rounded-full text-xs font-bold transition {{ $category === $cat ? 'bg-dhl-red text-white shadow' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                {{ $cat }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($galleries as $item)
            <div onclick="openLightbox(@js($item->imageUrl()), @js($item->title), @js($item->description ?? ''), @js($item->category), @js($item->source_url ?? ''))"
                 class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl transition cursor-pointer group">
                <div class="relative overflow-hidden">
                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" loading="lazy"
                         onerror="this.onerror=null;this.src='{{ asset('images/gallery-1.svg') }}'"
                         class="h-52 w-full object-cover group-hover:scale-105 transition duration-300">
                    <span class="absolute top-3 left-3 bg-dhl-yellow text-dhl-dark text-[11px] font-extrabold px-3 py-1 rounded-full shadow">
                        {{ $item->category }}
                    </span>
                </div>
                <div class="p-5">
                    <div class="text-xs text-slate-400 font-semibold mb-1">{{ optional($item->event_date)->format('d M Y') }}</div>
                    <h3 class="font-extrabold text-slate-900 text-base mb-1.5">{{ $item->title }}</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $item->description }}</p>
                    @if ($item->source_name)
                        <div class="text-[11px] font-bold text-batu-green mt-3">
                            Foto: {{ $item->source_name }}
                            @if ($item->source_url)
                                <a href="{{ $item->source_url }}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()" class="text-slate-500 hover:text-slate-900 font-semibold">Lihat Sumber &nearr;</a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-2xl p-10 text-center text-slate-500 border border-slate-200">
                Belum ada dokumentasi galeri untuk kategori ini.
            </div>
        @endforelse
    </div>
</div>

{{-- Lightbox Modal --}}
<div id="galleryLightbox" class="hidden fixed inset-0 z-50 bg-slate-950/85 backdrop-blur-sm flex items-center justify-center p-4" onclick="closeLightbox()">
    <div class="bg-white rounded-2xl max-w-3xl w-full overflow-hidden shadow-2xl" onclick="event.stopPropagation()">
        <img id="lbImg" src="" alt="" class="w-full max-h-[65vh] object-cover bg-slate-900">
        <div class="p-6 flex items-start justify-between gap-4">
            <div>
                <span id="lbCat" class="text-xs font-extrabold bg-dhl-yellow text-dhl-dark px-2.5 py-0.5 rounded-full"></span>
                <h3 id="lbTitle" class="text-lg font-extrabold text-slate-900 mt-2"></h3>
                <p id="lbDesc" class="text-sm text-slate-600 mt-1"></p>
                <a id="lbSource" href="#" target="_blank" rel="noopener noreferrer" class="hidden text-xs font-bold text-dhl-red hover:underline mt-2 inline-block">Lihat Sumber Foto &nearr;</a>
            </div>
            <button type="button" onclick="closeLightbox()" class="bg-slate-200 hover:bg-dhl-red hover:text-white text-slate-700 font-bold text-xs px-3 py-2 rounded-lg cursor-pointer">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openLightbox(src, title, desc, cat, sourceUrl = '') {
    const img = document.getElementById('lbImg');
    img.onerror = function () { this.onerror = null; this.src = '{{ asset('images/gallery-1.svg') }}'; };
    img.src = src;
    document.getElementById('lbTitle').textContent = title;
    document.getElementById('lbDesc').textContent = desc;
    document.getElementById('lbCat').textContent = cat;
    const lbSource = document.getElementById('lbSource');
    if (sourceUrl) { lbSource.href = sourceUrl; lbSource.classList.remove('hidden'); }
    else { lbSource.classList.add('hidden'); }
    document.getElementById('galleryLightbox').classList.remove('hidden');
}
function closeLightbox() {
    document.getElementById('galleryLightbox').classList.add('hidden');
}
</script>
@endpush
