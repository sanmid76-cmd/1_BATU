@extends('layouts.public')

@section('title', 'Berita & Informasi Keuangan - KADIN Kota Batu')

@section('content')
<div class="bg-slate-900 text-white py-12 border-b-4 border-dhl-yellow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-extrabold uppercase tracking-widest text-dhl-yellow">Kabar Resmi KADIN Kota Batu</span>
        <h1 class="text-3xl sm:text-4xl font-black mt-1">Berita &amp; Informasi Transparansi Keuangan</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl">Perkembangan realisasi anggaran, hasil audit, sinergi bersama Pemerintah Kota Batu, dan program pemberdayaan UMKM.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <form action="{{ route('public.news') }}" method="GET" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row gap-3 mb-8">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari berita atau pengumuman..."
               class="flex-1 rounded-xl border border-slate-300 px-4 py-2 text-sm focus:border-dhl-red focus:outline-none">
        <select name="category" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">
            <option value="all" {{ $category === 'all' ? 'selected' : '' }}>Semua Kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-dhl-red hover:bg-red-700 text-white font-bold text-sm px-6 py-2 rounded-xl cursor-pointer">Filter</button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($newsItems as $item)
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col">
                <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" loading="lazy"
                     onerror="this.onerror=null;this.src='{{ asset('images/news-1.svg') }}'"
                     class="h-48 w-full object-cover">
                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex items-center justify-between text-xs mb-2">
                        <span class="bg-amber-100 text-amber-900 font-bold px-2.5 py-0.5 rounded-full">{{ $item->category }}</span>
                        <span class="text-slate-400">{{ optional($item->published_at)->format('d M Y') }}</span>
                    </div>
                    <h2 class="font-extrabold text-slate-900 text-lg leading-snug mb-2">{{ $item->title }}</h2>
                    @if ($item->source_name)
                        <div class="text-[11px] font-bold text-batu-green mb-2">Sumber: {{ $item->source_name }}</div>
                    @endif
                    <p class="text-sm text-slate-600 flex-1">{{ Str::limit($item->excerpt, 140) }}</p>
                    <div class="mt-4 flex items-center justify-between">
                        <a href="{{ route('public.news.detail', $item->slug) }}" class="inline-flex items-center text-sm font-extrabold text-dhl-red hover:underline">
                            Baca Selengkapnya &rarr;
                        </a>
                        @if ($item->source_url)
                            <a href="{{ $item->source_url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-slate-500 hover:text-slate-900">
                                Portal Sumber &nearr;
                            </a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-3 bg-white rounded-2xl p-10 text-center text-slate-500 border border-slate-200">
                Belum ada berita yang sesuai dengan pencarian Anda.
            </div>
        @endforelse
    </div>

    <div class="mt-8 overflow-x-auto">{{ $newsItems->links() }}</div>
</div>
@endsection
