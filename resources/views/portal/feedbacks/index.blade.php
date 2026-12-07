@extends('layouts.portal')

@section('title', 'Pengelolaan Feedback Publik - KADIN Kota Batu')
@section('page_title', 'Pengelolaan Feedback & Aspirasi Publik')
@section('page_subtitle', 'Tinjau dan tanggapi masukan masyarakat mengenai laporan keuangan KADIN Kota Batu')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <form action="{{ route('portal.feedbacks.index') }}" method="GET" class="flex items-center gap-2">
        <select name="status" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs sm:text-sm font-bold text-slate-700">
            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
            <option value="baru" {{ $status === 'baru' ? 'selected' : '' }}>Laporan Baru</option>
            <option value="diproses" {{ $status === 'diproses' ? 'selected' : '' }}>Sedang Ditelaah</option>
            <option value="dijawab" {{ $status === 'dijawab' ? 'selected' : '' }}>Sudah Ditanggapi</option>
            <option value="arsip" {{ $status === 'arsip' ? 'selected' : '' }}>Diarsipkan</option>
        </select>
    </form>
</div>

<div class="space-y-5">
    @forelse ($feedbacks as $fb)
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <div class="flex items-center gap-2">
                    <span class="font-mono text-xs font-extrabold bg-dhl-yellow text-dhl-dark px-2.5 py-0.5 rounded">{{ $fb->ticket_code }}</span>
                    <span class="text-xs font-bold bg-slate-100 text-slate-700 px-2.5 py-0.5 rounded-full">{{ $fb->category }}</span>
                    @if ($fb->report)
                        <span class="text-xs font-mono text-batu-green font-bold">Terkait: {{ $fb->report->report_code }}</span>
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    @if ($fb->is_public)
                        <span class="text-[11px] font-bold bg-emerald-100 text-emerald-800 px-2.5 py-0.5 rounded-full">Tampil di Halaman Publik</span>
                    @endif
                    <span class="text-xs font-extrabold px-3 py-1 rounded-full bg-slate-900 text-white">{{ $fb->statusLabel() }}</span>
                </div>
            </div>

            <h3 class="text-base font-extrabold text-slate-900">{{ $fb->subject }}</h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Dari: <strong>{{ $fb->sender_name }}</strong> ({{ $fb->sender_email }}{{ $fb->sender_phone ? ' • ' . $fb->sender_phone : '' }})
                {{ $fb->organization ? '• ' . $fb->organization : '' }}
            </p>
            <p class="text-sm text-slate-700 mt-3 bg-slate-50 p-3.5 rounded-xl border border-slate-200">{{ $fb->message }}</p>

            @if (Auth::user()->hasRole(['admin', 'super_admin']))
                <form action="{{ route('portal.feedbacks.reply', $fb) }}" method="POST" class="mt-4 pt-4 border-t border-slate-200 space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggapan Resmi Pengelola</label>
                        <textarea name="admin_reply" rows="2" placeholder="Tulis jawaban atau klarifikasi keuangan..."
                                  class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm">{{ $fb->admin_reply }}</textarea>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-4">
                            <select name="status" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-bold">
                                <option value="baru" {{ $fb->status === 'baru' ? 'selected' : '' }}>Laporan Baru</option>
                                <option value="diproses" {{ $fb->status === 'diproses' ? 'selected' : '' }}>Sedang Ditelaah</option>
                                <option value="dijawab" {{ $fb->status === 'dijawab' ? 'selected' : '' }}>Sudah Ditanggapi</option>
                                <option value="arsip" {{ $fb->status === 'arsip' ? 'selected' : '' }}>Diarsipkan</option>
                            </select>

                            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                                <input type="checkbox" name="is_public" value="1" {{ $fb->is_public ? 'checked' : '' }} class="rounded border-slate-300 text-batu-green">
                                <span>Tampilkan sebagai Tanya-Jawab di Halaman Publik</span>
                            </label>
                        </div>

                        <button type="submit" class="bg-batu-green hover:bg-emerald-800 text-white text-xs font-extrabold px-5 py-2 rounded-lg cursor-pointer">
                            Simpan Tanggapan
                        </button>
                    </div>
                </form>
            @elseif ($fb->admin_reply)
                <div class="mt-3 p-3 rounded-xl bg-emerald-50 border-l-4 border-batu-green text-xs">
                    <strong>Tanggapan Kepala/Ketua:</strong> {{ $fb->admin_reply }}
                </div>
            @endif
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">Belum ada feedback publik.</div>
    @endforelse
</div>
@endsection
