@extends('layouts.public')

@section('title', 'Feedback & Aspirasi Publik - KADIN Kota Batu')

@section('content')
<div class="bg-slate-900 text-white py-12 border-b-4 border-dhl-yellow">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-extrabold uppercase tracking-widest text-dhl-yellow">Kanal Pengaduan &amp; Tanya-Jawab</span>
        <h1 class="text-3xl sm:text-4xl font-black mt-1">Feedback Publik Laporan Keuangan</h1>
        <p class="text-sm text-slate-300 mt-2 max-w-2xl">Kirim pertanyaan, koreksi data, atau saran transparansi kepada pengelola keuangan KADIN Kota Batu dan pantau responsnya via kode tiket.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
    {{-- DHL-style Ticket Tracking --}}
    <div class="bg-white rounded-2xl border-l-4 border-dhl-yellow border border-slate-200 shadow-sm p-6">
        <h2 class="text-base font-extrabold text-slate-900 mb-2">Lacak Status Tiket Feedback Anda</h2>
        <form action="{{ route('public.feedback') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="ticket" value="{{ $ticketQuery }}" placeholder="Masukkan Kode Tiket (contoh: FB-KB-2026-0001)"
                   class="flex-1 rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-mono focus:border-dhl-red focus:outline-none">
            <button type="submit" class="bg-dhl-red hover:bg-red-700 text-white font-extrabold text-sm px-6 py-2.5 rounded-xl cursor-pointer">
                Cek Status Tiket
            </button>
        </form>

        @if ($ticketQuery !== '')
            <div class="mt-5 p-4 rounded-xl border {{ $trackedFeedback ? 'bg-emerald-50 border-emerald-200' : 'bg-rose-50 border-rose-200' }}">
                @if ($trackedFeedback)
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <span class="font-mono text-xs font-black bg-dhl-yellow text-dhl-dark px-2.5 py-0.5 rounded">{{ $trackedFeedback->ticket_code }}</span>
                        <span class="text-xs font-extrabold px-3 py-1 rounded-full bg-slate-900 text-white">{{ $trackedFeedback->statusLabel() }}</span>
                    </div>
                    <div class="font-extrabold text-slate-900 text-sm">{{ $trackedFeedback->subject }}</div>
                    <p class="text-xs text-slate-600 mt-1">Pengirim: {{ $trackedFeedback->sender_name }} • Kategori: {{ $trackedFeedback->category }}</p>
                    <p class="text-sm text-slate-700 mt-2 bg-white p-3 rounded-lg border border-emerald-100">{{ $trackedFeedback->message }}</p>
                    @if ($trackedFeedback->admin_reply)
                        <div class="mt-3 p-3 rounded-lg bg-white border-l-4 border-batu-green">
                            <div class="text-xs font-extrabold text-batu-green">Tanggapan Pengelola ({{ optional($trackedFeedback->responder)->name ?? 'Tim Keuangan' }}):</div>
                            <p class="text-sm text-slate-800 mt-1">{{ $trackedFeedback->admin_reply }}</p>
                        </div>
                    @else
                        <p class="text-xs text-amber-800 font-semibold mt-2">Tiket Anda sedang dalam antrean penelaahan tim keuangan KADIN Kota Batu.</p>
                    @endif
                @else
                    <p class="text-sm font-bold text-rose-800">Kode tiket "{{ $ticketQuery }}" tidak ditemukan dalam sistem kami.</p>
                @endif
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Submit Form --}}
        <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
            <h2 class="text-xl font-black text-slate-900 mb-1">Kirim Feedback Baru</h2>
            <p class="text-xs text-slate-500 mb-6">Setiap masukan yang masuk akan mendapatkan kode tiket pelacakan secara otomatis.</p>

            <form action="{{ route('public.feedback.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap *</label>
                        <input type="text" name="sender_name" value="{{ old('sender_name') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email *</label>
                        <input type="email" name="sender_email" value="{{ old('sender_email') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">No. HP / WhatsApp</label>
                        <input type="text" name="sender_phone" value="{{ old('sender_phone') }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Instansi / Usaha / Komunitas</label>
                        <input type="text" name="organization" value="{{ old('organization') }}" placeholder="UMKM / Masyarakat Umum" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Feedback *</label>
                        <select name="category" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                            <option value="Pertanyaan Laporan Keuangan">Pertanyaan Laporan Keuangan</option>
                            <option value="Saran Transparansi">Saran Transparansi</option>
                            <option value="Koreksi Data">Koreksi Data</option>
                            <option value="Apresiasi & Dukungan">Apresiasi &amp; Dukungan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Terkait Laporan (Opsional)</label>
                        <select name="financial_report_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                            <option value="">-- Umum --</option>
                            @foreach ($publishedReports as $rep)
                                <option value="{{ $rep->id }}">{{ $rep->report_code }} ({{ $rep->period_label }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul / Subjek *</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Isi Pesan / Pertanyaan *</label>
                    <textarea name="message" rows="4" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ old('message') }}</textarea>
                </div>

                @if ($errors->any())
                    <div class="bg-rose-50 text-dhl-red text-xs font-semibold p-3 rounded-xl">
                        {{ $errors->first() }}
                    </div>
                @endif

                <button type="submit" class="w-full bg-dhl-red hover:bg-red-700 text-white font-extrabold py-3 rounded-xl shadow cursor-pointer transition">
                    Kirim Feedback ke Pengelola KADIN
                </button>
            </form>
        </div>

        {{-- Published Q&A --}}
        <div class="lg:col-span-6 space-y-4">
            <h2 class="text-xl font-black text-slate-900">Tanya-Jawab Transparansi Terpublikasi</h2>
            <p class="text-xs text-slate-500 mb-2">Aspirasi dan pertanyaan publik yang telah dijawab resmi oleh Kepala Keuangan atau Ketua KADIN Kota Batu.</p>

            @forelse ($publicFeedbacks as $fb)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-extrabold bg-amber-100 text-amber-900 px-2.5 py-0.5 rounded-full">{{ $fb->category }}</span>
                        <span class="font-mono text-[11px] text-slate-400">{{ $fb->ticket_code }}</span>
                    </div>
                    <h3 class="font-extrabold text-slate-900 text-sm">{{ $fb->subject }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Oleh {{ $fb->sender_name }} {{ $fb->organization ? '(' . $fb->organization . ')' : '' }}</p>
                    <p class="text-sm text-slate-700 mt-2">{{ $fb->message }}</p>

                    @if ($fb->admin_reply)
                        <div class="mt-3 p-3.5 rounded-xl bg-emerald-50 border-l-4 border-batu-green text-sm">
                            <div class="text-xs font-extrabold text-batu-green mb-1">
                                Jawaban Resmi • {{ optional($fb->responder)->name ?? 'Pengelola' }} ({{ optional($fb->replied_at)->format('d M Y') }})
                            </div>
                            <p class="text-slate-800">{{ $fb->admin_reply }}</p>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500 text-sm">
                    Belum ada tanya-jawab feedback yang dipublikasikan.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
