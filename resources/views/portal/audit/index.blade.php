@extends('layouts.portal')

@section('title', 'Jejak Audit Aktivitas - Ketua KADIN')
@section('page_title', 'Jejak Audit Sistem Keuangan')
@section('page_subtitle', 'Catatan kronologis seluruh aktivitas penyusunan, verifikasi, publikasi, dan login pengelola')

@section('content')
<div class="mb-5 flex items-center justify-between">
    <form action="{{ route('portal.audit.index') }}" method="GET">
        <select name="action" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700">
            <option value="all" {{ $action === 'all' ? 'selected' : '' }}>Semua Jenis Aktivitas</option>
            @foreach ($actions as $act)
                <option value="{{ $act }}" {{ $action === $act ? 'selected' : '' }}>{{ $act }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-100 text-slate-600 uppercase font-bold">
                <tr>
                    <th class="px-5 py-3.5">Waktu</th>
                    <th class="px-4 py-3.5">Pengguna</th>
                    <th class="px-4 py-3.5">Aksi</th>
                    <th class="px-4 py-3.5">Deskripsi Aktivitas</th>
                    <th class="px-5 py-3.5">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($logs as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 text-slate-500 whitespace-nowrap">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                        <td class="px-4 py-3 font-bold text-slate-900">
                            {{ optional($log->user)->name ?? 'Sistem' }}
                            @if ($log->user)
                                <div class="text-[11px] font-normal text-slate-400">{{ $log->user->roleLabel() }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3"><span class="font-mono font-bold bg-dhl-yellow text-dhl-dark px-2 py-0.5 rounded">{{ $log->action }}</span></td>
                        <td class="px-4 py-3 text-slate-700">{{ $log->description }}</td>
                        <td class="px-5 py-3 font-mono text-slate-400">{{ $log->ip_address }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-slate-200">{{ $logs->links() }}</div>
</div>
@endsection
