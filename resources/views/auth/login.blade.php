@extends('layouts.public')

@section('title', 'Login Portal Pengelola Keuangan - KADIN Kota Batu')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
        {{-- Left Info Panel --}}
        <div class="lg:col-span-6 bg-slate-900 text-white rounded-2xl p-8 flex flex-col justify-between relative overflow-hidden shadow-xl border-t-4 border-dhl-yellow">
            <div class="relative z-10">
                <span class="inline-block bg-dhl-yellow text-dhl-dark text-xs font-extrabold px-3 py-1 rounded-full uppercase tracking-wider mb-4">
                    Portal Internal Terbatas
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight mb-3">
                    Sistem Tata Kelola Keuangan KADIN Kota Batu
                </h1>
                <p class="text-sm text-slate-300 leading-relaxed mb-6">
                    Cabang khusus bagi pengelola internal KADIN Kota Batu. Hak akses disesuaikan secara otomatis berdasarkan peran akun saat login:
                </p>

                <div class="space-y-3 text-sm">
                    <div class="bg-slate-800/80 border border-slate-700 rounded-xl p-3.5">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-emerald-400">1. Anggota Keuangan (Member)</span>
                            <span class="text-[11px] bg-batu-green text-white px-2 py-0.5 rounded font-bold">Penyusun</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">Input rincian transaksi pemasukan/pengeluaran, menyusun draft laporan, dan mengajukan verifikasi.</p>
                    </div>
                    <div class="bg-slate-800/80 border border-slate-700 rounded-xl p-3.5">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-dhl-yellow">2. Kepala Keuangan (Admin)</span>
                            <span class="text-[11px] bg-dhl-yellow text-dhl-dark px-2 py-0.5 rounded font-bold">Verifikator</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">Memeriksa &amp; memverifikasi laporan, mengelola berita, galeri dokumentasi, dan menanggapi feedback publik.</p>
                    </div>
                    <div class="bg-slate-800/80 border border-slate-700 rounded-xl p-3.5">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-rose-400">3. Ketua KADIN (Super Admin)</span>
                            <span class="text-[11px] bg-dhl-red text-white px-2 py-0.5 rounded font-bold">Otorisasi Final</span>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">Persetujuan final &amp; publikasi laporan ke publik, manajemen akun pengelola, serta pemantauan jejak audit.</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-4 border-t border-slate-800 text-xs text-slate-400">
                Kembali ke <a href="{{ route('public.home') }}" class="text-dhl-yellow font-bold hover:underline">Dashboard Publik KADIN Kota Batu</a>
            </div>
        </div>

        {{-- Right Login Form --}}
        <div class="lg:col-span-6 bg-white rounded-2xl p-8 shadow-lg border border-slate-200">
            <div class="mb-6">
                <h2 class="text-2xl font-extrabold text-slate-900">Masuk Akun Pengelola</h2>
                <p class="text-sm text-slate-500 mt-1">Masukkan email resmi dan kata sandi pengelola KADIN Kota Batu.</p>
            </div>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700 mb-1.5">Email Pengelola</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                           placeholder="nama@kadinbatu.or.id"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-dhl-red focus:ring-2 focus:ring-dhl-red/20 outline-none">
                    @error('email') <p class="text-xs text-dhl-red mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                    <input type="password" name="password" id="password" required
                           placeholder="••••••••"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-dhl-red focus:ring-2 focus:ring-dhl-red/20 outline-none">
                    @error('password') <p class="text-xs text-dhl-red mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-dhl-red focus:ring-dhl-red">
                        <span>Ingat sesi login saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full bg-dhl-red hover:bg-red-700 text-white font-extrabold py-3 rounded-xl shadow-md transition cursor-pointer">
                    Masuk ke Portal Pengelola
                </button>
            </form>

            {{-- Quick Demo Credential Cards (Click to autofill) --}}
            <div class="mt-8 pt-6 border-t border-slate-200">
                <div class="text-xs font-extrabold uppercase tracking-wider text-slate-500 mb-3">
                    Akun Simulasi 3 Tingkatan Pengelola (Klik untuk isi otomatis)
                </div>
                <div class="grid grid-cols-1 gap-2 text-xs">
                    <button type="button" onclick="fillDemo('ketua@kadinbatu.or.id', 'password123')"
                            class="text-left p-2.5 rounded-lg border border-rose-200 bg-rose-50/70 hover:bg-rose-100 transition flex items-center justify-between cursor-pointer">
                        <div>
                            <span class="font-bold text-slate-900">Ketua KADIN (Super Admin)</span>
                            <div class="text-slate-600">ketua@kadinbatu.or.id • password123</div>
                        </div>
                        <span class="text-[11px] font-bold text-dhl-red">Pilih &rarr;</span>
                    </button>
                    <button type="button" onclick="fillDemo('keuangan.admin@kadinbatu.or.id', 'password123')"
                            class="text-left p-2.5 rounded-lg border border-amber-200 bg-amber-50/70 hover:bg-amber-100 transition flex items-center justify-between cursor-pointer">
                        <div>
                            <span class="font-bold text-slate-900">Kepala Keuangan (Admin)</span>
                            <div class="text-slate-600">keuangan.admin@kadinbatu.or.id • password123</div>
                        </div>
                        <span class="text-[11px] font-bold text-amber-800">Pilih &rarr;</span>
                    </button>
                    <button type="button" onclick="fillDemo('staf.keuangan@kadinbatu.or.id', 'password123')"
                            class="text-left p-2.5 rounded-lg border border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100 transition flex items-center justify-between cursor-pointer">
                        <div>
                            <span class="font-bold text-slate-900">Anggota Keuangan (Member)</span>
                            <div class="text-slate-600">staf.keuangan@kadinbatu.or.id • password123</div>
                        </div>
                        <span class="text-[11px] font-bold text-batu-green">Pilih &rarr;</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function fillDemo(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
}
</script>
@endpush
