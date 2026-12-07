@extends('layouts.portal')

@section('title', 'Kelola Berita - KADIN Kota Batu')
@section('page_title', 'Manajemen Berita & Pengumuman')
@section('page_subtitle', 'Publikasikan informasi transparansi keuangan & kegiatan KADIN Kota Batu')

@section('content')
<div class="flex justify-end mb-5">
    <a href="{{ route('portal.news.create') }}" class="bg-dhl-red hover:bg-red-700 text-white font-extrabold text-sm px-5 py-2.5 rounded-xl shadow">
        + Tulis Berita Baru
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-100 text-xs uppercase text-slate-600 font-bold">
                <tr>
                    <th class="px-6 py-3.5">Judul Berita</th>
                    <th class="px-4 py-3.5">Kategori</th>
                    <th class="px-4 py-3.5">Penulis</th>
                    <th class="px-4 py-3.5">Status</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($news as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-900">{{ $item->title }}</div>
                            <div class="text-xs text-slate-400">{{ optional($item->published_at)->format('d M Y H:i') ?? 'Belum terbit' }}</div>
                        </td>
                        <td class="px-4 py-4 text-xs font-bold text-slate-700">{{ $item->category }}</td>
                        <td class="px-4 py-4 text-xs text-slate-600">{{ optional($item->author)->name }}</td>
                        <td class="px-4 py-4">
                            <span class="text-xs font-bold px-2.5 py-0.5 rounded-full {{ $item->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                {{ $item->is_published ? 'Terpublikasi' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('portal.news.edit', $item) }}" class="text-xs font-bold text-slate-900 hover:underline">Edit</a>
                            <form action="{{ route('portal.news.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus berita ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-dhl-red hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">Belum ada berita.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
