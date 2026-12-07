@extends('layouts.portal')

@section('title', 'Manajemen Akun Pengelola - Ketua KADIN')
@section('page_title', 'Manajemen Akun 3 Tingkatan Pengelola')
@section('page_subtitle', 'Otoritas khusus Ketua KADIN Kota Batu (Super Admin)')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 h-fit">
        <h3 class="font-extrabold text-slate-900 mb-4">+ Tambah Akun Pengelola</h3>
        <form action="{{ route('portal.users.store') }}" method="POST" class="space-y-3.5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email Login *</label>
                <input type="email" name="email" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Awal *</label>
                <input type="password" name="password" required minlength="6" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Peran / Tingkatan Akses *</label>
                <select name="role" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold">
                    <option value="member">Anggota Keuangan (Member)</option>
                    <option value="admin">Kepala Keuangan (Admin)</option>
                    <option value="super_admin">Ketua KADIN (Super Admin)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Jabatan *</label>
                <input type="text" name="jabatan" required placeholder="Mis. Staf Akuntansi / Bendahara" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">No. Telepon</label>
                <input type="text" name="phone" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full bg-dhl-red hover:bg-red-700 text-white font-extrabold text-sm py-2.5 rounded-xl shadow cursor-pointer">
                Buat Akun Pengelola
            </button>
        </form>
    </div>

    <div class="lg:col-span-8 space-y-4">
        @foreach ($users as $u)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <form action="{{ route('portal.users.update', $u) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="text-xs font-extrabold px-2.5 py-0.5 rounded-full
                                @if($u->isSuperAdmin()) bg-dhl-red text-white
                                @elseif($u->isAdmin()) bg-dhl-yellow text-dhl-dark
                                @else bg-batu-green text-white @endif">
                                {{ $u->roleLabel() }}
                            </span>
                            <span class="ml-2 text-xs text-slate-500 font-mono">{{ $u->email }}</span>
                        </div>
                        <span class="text-xs font-bold {{ $u->is_active ? 'text-batu-green' : 'text-dhl-red' }}">
                            {{ $u->is_active ? '● Akun Aktif' : '○ Nonaktif' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 mb-0.5">Nama</label>
                            <input type="text" name="name" value="{{ $u->name }}" required class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-semibold">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 mb-0.5">Role</label>
                            <select name="role" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-bold">
                                <option value="member" {{ $u->role === 'member' ? 'selected' : '' }}>Anggota Keuangan (Member)</option>
                                <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Kepala Keuangan (Admin)</option>
                                <option value="super_admin" {{ $u->role === 'super_admin' ? 'selected' : '' }}>Ketua KADIN (Super Admin)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 mb-0.5">Jabatan</label>
                            <input type="text" name="jabatan" value="{{ $u->jabatan }}" required class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-center">
                        <div>
                            <input type="text" name="phone" value="{{ $u->phone }}" placeholder="No. HP" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                        </div>
                        <div>
                            <input type="password" name="password" placeholder="Password baru (opsional)" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <label class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" {{ $u->is_active ? 'checked' : '' }} class="rounded border-slate-300">
                                <span>Aktif</span>
                            </label>
                            <button type="submit" class="bg-slate-900 hover:bg-dhl-red text-white text-xs font-bold px-3.5 py-1.5 rounded-lg cursor-pointer">Simpan</button>
                        </div>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
