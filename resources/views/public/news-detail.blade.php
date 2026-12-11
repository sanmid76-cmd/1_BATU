@extends('layouts.public')

@section('title', $article->title . ' - Berita KADIN Kota Batu')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('public.news') }}" class="text-sm font-bold text-slate-600 hover:text-dhl-red">&larr; Kembali ke Daftar Berita</a>

    <article class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mt-4">
        <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}"
             onerror="this.onerror=null;this.src='{{ asset('images/news-1.svg') }}'"
             class="w-full h-64 sm:h-80 object-cover">
        <div class="p-6 sm:p-10">
            <div class="flex flex-wrap items-center gap-3 text-xs mb-4">
                <span class="bg-dhl-yellow text-dhl-dark font-extrabold px-3 py-1 rounded-full">{{ $article->category }}</span>
                @if ($article->source_name)
                    <span class="bg-emerald-100 text-batu-green font-bold px-3 py-1 rounded-full">Sumber: {{ $article->source_name }}</span>
                @endif
                <span class="text-slate-500 font-semibold">{{ optional($article->published_at)->format('d F Y, H:i') }} WIB</span>
                <span class="text-slate-500">• Oleh {{ optional($article->author)->name ?? 'Pengelola KADIN' }}</span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 leading-tight mb-4">{{ $article->title }}</h1>
            <p class="text-base font-semibold text-slate-600 border-l-4 border-batu-green pl-4 mb-6">{{ $article->excerpt }}</p>

            <div class="prose max-w-none text-slate-700 leading-relaxed space-y-4">
                {!! nl2br(e($article->content)) !!}
            </div>

            @if ($article->source_url)
                <div class="mt-8 pt-5 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3 bg-slate-50 p-4 rounded-xl">
                    <div class="text-xs text-slate-600">
                        Sumber rujukan berita: <strong class="text-slate-900">{{ $article->source_name ?? $article->source_url }}</strong>
                    </div>
                    <a href="{{ $article->source_url }}" target="_blank" rel="noopener noreferrer"
                       class="bg-slate-900 hover:bg-dhl-red text-white text-xs font-bold px-4 py-2 rounded-lg transition">
                        Kunjungi Situs Sumber &nearr;
                    </a>
                </div>
            @endif
        </div>
    </article>

    @if ($relatedNews->isNotEmpty())
        <div class="mt-12">
            <h2 class="text-xl font-black text-slate-900 mb-4">Berita Lainnya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($relatedNews as $rel)
                    <a href="{{ route('public.news.detail', $rel->slug) }}" class="bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-md transition">
                        <img src="{{ $rel->imageUrl() }}" alt="{{ $rel->title }}" loading="lazy"
                             onerror="this.onerror=null;this.src='{{ asset('images/news-1.svg') }}'"
                             class="h-32 w-full object-cover">
                        <div class="p-4">
                            <span class="text-[11px] font-bold text-dhl-red uppercase">{{ $rel->category }}</span>
                            <h3 class="font-bold text-slate-900 text-sm mt-1 line-clamp-2">{{ $rel->title }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
