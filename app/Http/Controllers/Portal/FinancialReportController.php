<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\FinancialCategory;
use App\Models\FinancialReport;
use App\Models\FinancialTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinancialReportController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'all');
        $year = $request->input('year', 'all');

        $query = FinancialReport::with(['creator', 'verifier', 'approver'])
            ->orderByDesc('fiscal_year')
            ->orderByDesc('start_date');

        if ($status !== 'all') {
            $query->where('status', $status);
        }
        if ($year !== 'all' && is_numeric($year)) {
            $query->where('fiscal_year', (int) $year);
        }

        $reports = $query->get();
        $years = FinancialReport::select('fiscal_year')->distinct()->orderByDesc('fiscal_year')->pluck('fiscal_year');

        return view('portal.reports.index', compact('reports', 'years', 'status', 'year'));
    }

    public function create()
    {
        return view('portal.reports.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'report_code' => 'required|string|max:50|unique:financial_reports,report_code',
            'title' => 'required|string|max:200',
            'period_type' => 'required|in:bulanan,triwulan,tahunan,program',
            'fiscal_year' => 'required|integer|min:2020|max:2035',
            'period_label' => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'opening_balance' => 'required|numeric|min:0',
            'summary' => 'nullable|string|max:2000',
        ]);

        $report = FinancialReport::create(array_merge($validated, [
            'total_income' => 0,
            'total_expense' => 0,
            'closing_balance' => $validated['opening_balance'],
            'status' => FinancialReport::STATUS_DRAFT,
            'created_by' => Auth::id(),
        ]));

        AuditLog::record(
            Auth::id(),
            'CREATE_REPORT',
            'FinancialReport',
            $report->id,
            "Membuat draft laporan keuangan {$report->report_code} ({$report->title}).",
            $request->ip()
        );

        return redirect()->route('portal.reports.show', $report)
            ->with('success', "Laporan {$report->report_code} berhasil dibuat. Silakan tambahkan rincian transaksi pemasukan/pengeluaran.");
    }

    public function show(FinancialReport $report)
    {
        $report->load(['creator', 'verifier', 'approver', 'transactions.category', 'transactions.creator']);
        $categories = FinancialCategory::orderBy('type')->orderBy('code')->get();

        return view('portal.reports.show', compact('report', 'categories'));
    }

    public function edit(FinancialReport $report)
    {
        $user = Auth::user();
        if ($report->status === FinancialReport::STATUS_PUBLISHED && !$user->isSuperAdmin()) {
            return redirect()->route('portal.reports.show', $report)
                ->with('error', 'Laporan yang sudah dipublikasikan hanya dapat diubah oleh Ketua KADIN (Super Admin).');
        }

        if ($user->isMember() && !in_array($report->status, [FinancialReport::STATUS_DRAFT, FinancialReport::STATUS_REJECTED], true)) {
            return redirect()->route('portal.reports.show', $report)
                ->with('error', 'Anggota Keuangan hanya dapat mengedit laporan berstatus Draft atau Perlu Revisi.');
        }

        return view('portal.reports.edit', compact('report'));
    }

    public function update(Request $request, FinancialReport $report)
    {
        $user = Auth::user();
        if ($report->status === FinancialReport::STATUS_PUBLISHED && !$user->isSuperAdmin()) {
            abort(403, 'Laporan yang sudah dipublikasikan tidak dapat diubah.');
        }

        if ($user->isMember() && !in_array($report->status, [FinancialReport::STATUS_DRAFT, FinancialReport::STATUS_REJECTED], true)) {
            abort(403, 'Anda tidak dapat mengedit laporan yang sedang dalam tahap verifikasi/publikasi.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'period_type' => 'required|in:bulanan,triwulan,tahunan,program',
            'fiscal_year' => 'required|integer|min:2020|max:2035',
            'period_label' => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'opening_balance' => 'required|numeric|min:0',
            'summary' => 'nullable|string|max:2000',
        ]);

        $report->update($validated);
        $report->recalculateTotals();

        AuditLog::record(
            Auth::id(),
            'UPDATE_REPORT',
            'FinancialReport',
            $report->id,
            "Memperbarui informasi laporan {$report->report_code}.",
            $request->ip()
        );

        return redirect()->route('portal.reports.show', $report)
            ->with('success', 'Data laporan keuangan berhasil diperbarui.');
    }

    public function destroy(Request $request, FinancialReport $report)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin() && !in_array($report->status, [FinancialReport::STATUS_DRAFT, FinancialReport::STATUS_REJECTED], true)) {
            return back()->with('error', 'Hanya laporan berstatus Draft/Revisi (atau akses Ketua KADIN) yang dapat dihapus.');
        }

        $code = $report->report_code;
        $report->delete();

        AuditLog::record(
            Auth::id(),
            'DELETE_REPORT',
            'FinancialReport',
            null,
            "Menghapus laporan keuangan {$code}.",
            $request->ip()
        );

        return redirect()->route('portal.reports.index')
            ->with('success', "Laporan {$code} berhasil dihapus.");
    }

    public function storeTransaction(Request $request, FinancialReport $report)
    {
        $user = Auth::user();
        if ($report->status === FinancialReport::STATUS_PUBLISHED && !$user->isSuperAdmin()) {
            return back()->with('error', 'Tidak dapat menambah transaksi pada laporan yang sudah dipublikasikan.');
        }

        if ($user->isMember() && !in_array($report->status, [FinancialReport::STATUS_DRAFT, FinancialReport::STATUS_REJECTED], true)) {
            return back()->with('error', 'Anggota Keuangan hanya dapat menginput transaksi saat laporan berstatus Draft atau Perlu Revisi.');
        }

        $validated = $request->validate([
            'category_id' => 'required|exists:financial_categories,id',
            'transaction_code' => 'required|string|max:50',
            'transaction_date' => 'required|date',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'source_or_recipient' => 'required|string|max:180',
            'evidence_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        $category = FinancialCategory::findOrFail($validated['category_id']);

        FinancialTransaction::create(array_merge($validated, [
            'financial_report_id' => $report->id,
            'type' => $category->type,
            'created_by' => Auth::id(),
        ]));

        $report->recalculateTotals();

        AuditLog::record(
            Auth::id(),
            'ADD_TRANSACTION',
            'FinancialReport',
            $report->id,
            "Menambahkan transaksi {$validated['transaction_code']} sebesar Rp " . number_format($validated['amount'], 0, ',', '.') . " ke laporan {$report->report_code}.",
            $request->ip()
        );

        return back()->with('success', 'Rincian transaksi berhasil ditambahkan dan total saldo laporan diperbarui otomatis.');
    }

    public function destroyTransaction(Request $request, FinancialReport $report, FinancialTransaction $transaction)
    {
        if ($transaction->financial_report_id !== $report->id) {
            abort(404);
        }

        $user = Auth::user();
        if ($report->status === FinancialReport::STATUS_PUBLISHED && !$user->isSuperAdmin()) {
            return back()->with('error', 'Tidak dapat menghapus transaksi pada laporan terpublikasi.');
        }

        if ($user->isMember() && !in_array($report->status, [FinancialReport::STATUS_DRAFT, FinancialReport::STATUS_REJECTED], true)) {
            return back()->with('error', 'Transaksi hanya dapat dihapus saat laporan berstatus Draft atau Perlu Revisi.');
        }

        $txCode = $transaction->transaction_code;
        $transaction->delete();
        $report->recalculateTotals();

        AuditLog::record(
            Auth::id(),
            'DELETE_TRANSACTION',
            'FinancialReport',
            $report->id,
            "Menghapus transaksi {$txCode} dari laporan {$report->report_code}.",
            $request->ip()
        );

        return back()->with('success', "Transaksi {$txCode} berhasil dihapus.");
    }

    // Step 1: Member/Admin submits Draft or Rejected report to Kepala Keuangan (Admin)
    public function submit(Request $request, FinancialReport $report)
    {
        if (!in_array($report->status, [FinancialReport::STATUS_DRAFT, FinancialReport::STATUS_REJECTED], true)) {
            return back()->with('error', 'Hanya laporan Draft atau Perlu Revisi yang dapat diajukan ke Kepala Keuangan.');
        }

        if ($report->transactions()->count() === 0) {
            return back()->with('error', 'Tambahkan minimal 1 transaksi pemasukan/pengeluaran sebelum mengajukan laporan.');
        }

        $report->update([
            'status' => FinancialReport::STATUS_PENDING_ADMIN,
            'revision_note' => null,
        ]);

        AuditLog::record(
            Auth::id(),
            'SUBMIT_REPORT',
            'FinancialReport',
            $report->id,
            "Mengajukan laporan {$report->report_code} untuk diverifikasi Kepala Bidang Keuangan.",
            $request->ip()
        );

        return back()->with('success', "Laporan {$report->report_code} berhasil diajukan ke Kepala Keuangan.");
    }

    // Step 2: Kepala Keuangan (Admin) or Ketua KADIN (Super Admin) verifies or requests revision
    public function verify(Request $request, FinancialReport $report)
    {
        $user = Auth::user();
        if (!$user->hasRole(['admin', 'super_admin'])) {
            abort(403, 'Hanya Kepala Keuangan atau Ketua KADIN yang dapat memverifikasi laporan.');
        }

        $action = $request->input('decision');
        if ($action === 'reject') {
            $request->validate(['revision_note' => 'required|string|min:5|max:1000']);
            $report->update([
                'status' => FinancialReport::STATUS_REJECTED,
                'revision_note' => $request->input('revision_note'),
            ]);

            AuditLog::record(
                $user->id,
                'REQUEST_REVISION',
                'FinancialReport',
                $report->id,
                "Mengembalikan laporan {$report->report_code} untuk revisi: " . $request->input('revision_note'),
                $request->ip()
            );

            return back()->with('success', "Laporan {$report->report_code} dikembalikan ke Anggota Keuangan dengan catatan revisi.");
        }

        $report->update([
            'status' => FinancialReport::STATUS_VERIFIED_ADMIN,
            'verified_by' => $user->id,
            'verified_at' => now(),
            'revision_note' => null,
        ]);

        AuditLog::record(
            $user->id,
            'VERIFY_REPORT',
            'FinancialReport',
            $report->id,
            "Memverifikasi laporan {$report->report_code} dan meneruskan untuk persetujuan final Ketua KADIN.",
            $request->ip()
        );

        return back()->with('success', "Laporan {$report->report_code} terverifikasi dan diteruskan ke Ketua KADIN untuk persetujuan publikasi.");
    }

    // Step 3: Ketua KADIN (Super Admin ONLY) approves & publishes to Public Dashboard
    public function approve(Request $request, FinancialReport $report)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin()) {
            abort(403, 'Persetujuan final dan publikasi laporan ke masyarakat hanya dapat dilakukan oleh Ketua KADIN Kota Batu (Super Admin).');
        }

        $decision = $request->input('decision');

        if ($decision === 'reject') {
            $request->validate(['revision_note' => 'required|string|min:5|max:1000']);
            $report->update([
                'status' => FinancialReport::STATUS_REJECTED,
                'revision_note' => $request->input('revision_note'),
                'published_at' => null,
            ]);

            AuditLog::record(
                $user->id,
                'REJECT_FINAL',
                'FinancialReport',
                $report->id,
                "Ketua KADIN mengembalikan laporan {$report->report_code} untuk revisi: " . $request->input('revision_note'),
                $request->ip()
            );

            return back()->with('success', "Laporan {$report->report_code} dikembalikan untuk revisi.");
        }

        if ($decision === 'unpublish') {
            $report->update([
                'status' => FinancialReport::STATUS_VERIFIED_ADMIN,
                'published_at' => null,
            ]);

            AuditLog::record(
                $user->id,
                'UNPUBLISH_REPORT',
                'FinancialReport',
                $report->id,
                "Menarik publikasi laporan {$report->report_code} dari halaman publik.",
                $request->ip()
            );

            return back()->with('success', "Publikasi laporan {$report->report_code} berhasil ditarik dari halaman publik.");
        }

        $report->update([
            'status' => FinancialReport::STATUS_PUBLISHED,
            'verified_by' => $report->verified_by ?? $user->id,
            'verified_at' => $report->verified_at ?? now(),
            'approved_by' => $user->id,
            'approved_at' => now(),
            'published_at' => now(),
            'revision_note' => null,
        ]);

        AuditLog::record(
            $user->id,
            'PUBLISH_REPORT',
            'FinancialReport',
            $report->id,
            "Menyetujui & mempublikasikan laporan {$report->report_code} ke Dashboard Publik KADIN Kota Batu.",
            $request->ip()
        );

        return back()->with('success', "Laporan {$report->report_code} resmi disetujui dan dipublikasikan ke Dashboard Publik!");
    }
}
