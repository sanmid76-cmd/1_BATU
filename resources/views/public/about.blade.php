@extends('layouts.public')

@section('title', 'Tentang & Kontak KADIN Kota Batu - Transparansi Keuangan')

@section('content')
{{-- Hero Profil Terhubung dengan kadinbatukabkota.org --}}
<div class="bg-slate-900 text-white py-14 border-b-4 border-dhl-yellow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center gap-2 mb-3">
            <span class="text-xs font-extrabold uppercase tracking-widest bg-dhl-yellow text-dhl-dark px-3 py-1 rounded-full">Profil Kelembagaan</span>
            <a href="https://kadinbatukabkota.org" target="_blank" rel="noopener noreferrer"
               class="text-xs font-bold bg-white/10 hover:bg-white/20 border border-white/20 text-white px-3 py-1 rounded-full transition">
                Terhubung dengan Website Utama: kadinbatukabkota.org &nearr;
            </a>
        </div>
        <h1 class="text-3xl sm:text-4xl font-black mt-1">Mitra Utama dalam Mendorong Pertumbuhan Ekonomi</h1>
        <p class="text-sm sm:text-base text-slate-300 mt-3 max-w-3xl leading-relaxed">
            Kamar Dagang dan Industri (KADIN) Batu Kota merupakan ujung tombak kolaborasi nasional yang mendorong transformasi ekonomi melalui inovasi, digitalisasi, serta sinergi strategis antara dunia usaha dan pemerintah menuju tata kelola yang transparan.
        </p>

        <div class="flex flex-wrap items-center gap-3 mt-6">
            <a href="https://kadinbatukabkota.org" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 bg-dhl-yellow hover:bg-amber-300 text-dhl-dark font-extrabold text-xs sm:text-sm px-5 py-2.5 rounded-xl shadow transition">
                Kunjungi Website Utama KADIN Batu Kota &nearr;
            </a>
            <a href="https://kadinbatukabkota.org" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 bg-batu-green hover:bg-emerald-800 text-white font-bold text-xs sm:text-sm px-5 py-2.5 rounded-xl shadow transition">
                Portal Keanggotaan KADIN &nearr;
            </a>
            <a href="https://www.instagram.com/kadinbatu/" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/25 text-white font-bold text-xs sm:text-sm px-5 py-2.5 rounded-xl transition">
                Instagram @kadinbatu &nearr;
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">

    {{-- Fokus & Program Utama (Sesuai Informasi Resmi KADIN Kota Batu) --}}
    <section>
        <div class="mb-6">
            <span class="text-xs font-extrabold uppercase tracking-widest text-batu-green">Fokus &amp; Program Utama</span>
            <h2 class="text-2xl font-black text-slate-900 mt-1">Pilar Penggerak Ekonomi KADIN Kota Batu</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm border-t-4 border-t-batu-green">
                <div class="w-11 h-11 rounded-xl bg-emerald-50 text-batu-green flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <h3 class="text-lg font-extrabold text-slate-900">Pendampingan UMKM &amp; Ekonomi Kreatif</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    Pembinaan produk lokal melalui <strong>Rumah Kurasi UMKM</strong> (standarisasi mutu, branding, kemasan, dan legalitas), serta dorongan perluasan pasar dan digitalisasi pelaku usaha Kota Batu.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm border-t-4 border-t-dhl-yellow">
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                </div>
                <h3 class="text-lg font-extrabold text-slate-900">Pariwisata &amp; Vokasi SDM</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    Pengembangan kapasitas tenaga kerja dan <strong>Rumah Vokasi</strong> untuk mencetak SDM berkompeten yang mendukung sektor unggulan pariwisata, agrowisata, dan perhotelan di Kota Batu.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm border-t-4 border-t-dhl-red">
                <div class="w-11 h-11 rounded-xl bg-rose-50 text-dhl-red flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="text-lg font-extrabold text-slate-900">Advokasi &amp; Forum Bisnis</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    Penyampaian aspirasi dunia usaha kepada Pemerintah Kota Batu, penyelenggaraan pelatihan, seminar, serta fasilitasi kemitraan perbankan (seperti Bank Indonesia) dan investasi berkelanjutan.
                </p>
            </div>
        </div>
    </section>

    {{-- Kontak, Lokasi & Media Sosial Resmi KADIN Kota Batu --}}
    <section id="kontak-kadin" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="bg-dhl-yellow px-6 sm:px-8 py-4 border-b border-amber-400 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-lg sm:text-xl font-black text-dhl-dark">Kontak, Lokasi &amp; Media Sosial Resmi KADIN Kota Batu</h2>
                <p class="text-xs font-semibold text-slate-800">Informasi terpadu dari Sekretariat KADIN Kota Batu dan website resmi kadinbatukabkota.org</p>
            </div>
            <span class="bg-dhl-red text-white text-xs font-extrabold px-3 py-1 rounded-full">Resmi &amp; Terverifikasi</span>
        </div>

        <div class="p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-7 space-y-5 text-sm">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-batu-green flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <div class="text-xs font-extrabold uppercase text-slate-500">Alamat Sekretariat &amp; Kantor</div>
                        <p class="font-bold text-slate-900 mt-0.5">Jl. Kartini No. 10, Kelurahan Sisir, Kecamatan Batu, Kota Batu, Jawa Timur 65311</p>
                        <p class="text-xs text-slate-600 mt-1">Alamat Kantor (Situs <span class="font-semibold">kadinbatukabkota.org</span>): Jl. Panglima Sudirman No. 1, Kel. Sisir, Kec. Batu, Kota Batu, Jawa Timur 65314</p>
                    </div>
                </div>

                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <div class="text-xs font-extrabold uppercase text-slate-500">Telepon Sekretariat</div>
                        <a href="tel:0341593039" class="font-extrabold text-slate-900 hover:text-dhl-red text-base">(0341) 593039</a>
                    </div>
                </div>

                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-rose-50 text-dhl-red flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <div class="text-xs font-extrabold uppercase text-slate-500">Email Resmi</div>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-0.5">
                            <a href="mailto:kadinbatu@yahoo.com" class="font-bold text-slate-900 hover:text-dhl-red underline">kadinbatu@yahoo.com</a>
                            <a href="mailto:admin@kadinbatukabkota.org" class="font-bold text-slate-900 hover:text-dhl-red underline">admin@kadinbatukabkota.org</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 bg-slate-50 rounded-xl p-5 border border-slate-200 space-y-3">
                <div class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Situs &amp; Kanal Media Sosial Terhubung</div>

                <a href="https://kadinbatukabkota.org" target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-between p-3 rounded-xl bg-white border border-slate-200 hover:border-dhl-red transition">
                    <div>
                        <div class="text-sm font-extrabold text-slate-900">Website Utama KADIN Batu Kota</div>
                        <div class="text-xs text-slate-500">kadinbatukabkota.org • Beranda, Acara &amp; Keanggotaan</div>
                    </div>
                    <span class="text-xs font-bold text-dhl-red">Buka &nearr;</span>
                </a>

                <a href="https://www.instagram.com/kadinbatu/" target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-between p-3 rounded-xl bg-white border border-slate-200 hover:border-rose-500 transition">
                    <div>
                        <div class="text-sm font-extrabold text-slate-900">Instagram Resmi KADIN Kota Batu</div>
                        <div class="text-xs text-slate-500">@kadinbatu • Dokumentasi &amp; Kabar Terkini</div>
                    </div>
                    <span class="text-xs font-bold text-rose-600">Follow &nearr;</span>
                </a>

                <a href="https://kadinbatukabkota.org" target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-between p-3 rounded-xl bg-white border border-slate-200 hover:border-batu-green transition">
                    <div>
                        <div class="text-sm font-extrabold text-slate-900">Portal Keanggotaan KADIN PC Batu</div>
                        <div class="text-xs text-slate-500">Registrasi KTA &amp; Jaringan Pelaku Usaha</div>
                    </div>
                    <span class="text-xs font-bold text-batu-green">Akses &nearr;</span>
                </a>

                <a href="{{ route('public.feedback') }}"
                   class="flex items-center justify-between p-3 rounded-xl bg-emerald-50 border border-emerald-200 hover:bg-emerald-100 transition">
                    <div>
                        <div class="text-sm font-extrabold text-emerald-950">Kanal Feedback Laporan Keuangan</div>
                        <div class="text-xs text-emerald-800">Tanya jawab anggaran &amp; lacak tiket publik</div>
                    </div>
                    <span class="text-xs font-bold text-batu-green">Kirim &rarr;</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Visi & Misi Transparansi Keuangan --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
        <div class="bg-white rounded-2xl p-8 border border-slate-200 shadow-sm">
            <h2 class="text-2xl font-black text-slate-900 mb-4">Komitmen Transparansi Keuangan</h2>
            <p class="text-sm text-slate-600 leading-relaxed mb-4">
                Portal Transparansi Keuangan ini merupakan cabang khusus dari ekosistem digital KADIN Kota Batu untuk menyajikan akuntabilitas pengelolaan dana organisasi. Setiap pemasukan dari iuran anggota, kemitraan Pemerintah Kota Batu, maupun sponsor forum bisnis dicatat dan diaudit secara berjenjang.
            </p>
            <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                <div>
                    <div class="text-2xl font-black text-batu-green">{{ $publishedCount }}</div>
                    <div class="text-xs font-bold text-slate-500">Laporan Resmi Terpublikasi</div>
                </div>
                <div>
                    <div class="text-2xl font-black text-dhl-red">Rp {{ number_format($totalDisbursed / 1000000, 1, ',', '.') }} Jt</div>
                    <div class="text-xs font-bold text-slate-500">Dana Program Tersalurkan</div>
                </div>
            </div>
        </div>

        <div class="bg-emerald-950 text-white rounded-2xl p-8 shadow-lg border-l-4 border-dhl-yellow">
            <h3 class="text-xl font-extrabold text-dhl-yellow mb-4">Misi Tata Kelola Keuangan</h3>
            <ul class="space-y-3 text-sm text-slate-200">
                <li class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-dhl-yellow text-dhl-dark font-black text-xs flex items-center justify-center shrink-0 mt-0.5">1</span>
                    <span>Menyajikan laporan arus kas pemasukan dan pengeluaran yang mudah dibaca oleh masyarakat dan pelaku usaha Kota Batu.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-dhl-yellow text-dhl-dark font-black text-xs flex items-center justify-center shrink-0 mt-0.5">2</span>
                    <span>Menerapkan kendali internal berjenjang 3 lapis sebelum sebuah laporan dinyatakan sah untuk dipublikasikan.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="w-5 h-5 rounded-full bg-dhl-yellow text-dhl-dark font-black text-xs flex items-center justify-center shrink-0 mt-0.5">3</span>
                    <span>Membuka kanal feedback publik bertiket agar setiap pertanyaan anggaran dijawab secara resmi dan terdokumentasi.</span>
                </li>
            </ul>
        </div>
    </div>

    {{-- Liputan Media Positif KADIN Kota Batu --}}
    @if ($mediaHighlights->isNotEmpty())
        <section>
            <div class="flex flex-wrap items-end justify-between gap-2 mb-6">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-dhl-red">Rekam Jejak di Media</span>
                    <h2 class="text-2xl font-black text-slate-900 mt-1">Berita Mengenai Aktivitas KADIN Kota Batu</h2>
                </div>
                <a href="{{ route('public.news') }}" class="text-sm font-bold text-dhl-red hover:underline">Lihat Semua Berita &rarr;</a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($mediaHighlights as $mh)
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition flex flex-col">
                        <div class="flex items-center justify-between text-xs mb-2">
                            <span class="bg-amber-100 text-amber-900 font-bold px-2.5 py-0.5 rounded-full">{{ $mh->source_name }}</span>
                            <span class="text-slate-400">{{ optional($mh->published_at)->format('d M Y') }}</span>
                        </div>
                        <h3 class="font-extrabold text-slate-900 text-base leading-snug mb-2">{{ $mh->title }}</h3>
                        <p class="text-xs text-slate-600 flex-1 leading-relaxed">{{ Str::limit($mh->excerpt, 130) }}</p>
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold">
                            <a href="{{ route('public.news.detail', $mh->slug) }}" class="text-dhl-red hover:underline">Baca Ringkasan &rarr;</a>
                            @if ($mh->source_url)
                                <a href="{{ $mh->source_url }}" target="_blank" rel="noopener noreferrer" class="text-slate-500 hover:text-slate-900">Sumber &nearr;</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 3-Tier Financial Governance Structure --}}
    <div>
        <div class="text-center max-w-2xl mx-auto mb-8">
            <span class="text-xs font-extrabold uppercase tracking-widest text-batu-green">Struktur Pengelola Internal</span>
            <h2 class="text-2xl font-black text-slate-900 mt-1">Alur Verifikasi &amp; Otorisasi 3 Tingkatan</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm border-t-4 border-t-batu-green">
                <span class="text-xs font-extrabold bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">Tingkat 1 • Member</span>
                <h3 class="text-lg font-extrabold text-slate-900 mt-3">Anggota Keuangan</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">Bertanggung jawab menyusun draft laporan periodik, menginput bukti transaksi pemasukan dan pengeluaran, serta mengajukan verifikasi.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm border-t-4 border-t-dhl-yellow">
                <span class="text-xs font-extrabold bg-amber-100 text-amber-900 px-3 py-1 rounded-full">Tingkat 2 • Admin</span>
                <h3 class="text-lg font-extrabold text-slate-900 mt-3">Kepala Keuangan</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">Memeriksa kesesuaian bukti transaksi, memverifikasi atau mengembalikan revisi laporan, serta mengelola berita, galeri, dan tanggapan feedback.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm border-t-4 border-t-dhl-red">
                <span class="text-xs font-extrabold bg-rose-100 text-rose-800 px-3 py-1 rounded-full">Tingkat 3 • Super Admin</span>
                <h3 class="text-lg font-extrabold text-slate-900 mt-3">Ketua KADIN Kota Batu</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">Memegang otoritas persetujuan final &amp; publikasi laporan ke Dashboard Publik, manajemen akun pengelola, dan pemantauan audit log.</p>
            </div>
        </div>
    </div>
</div>
@endsection
