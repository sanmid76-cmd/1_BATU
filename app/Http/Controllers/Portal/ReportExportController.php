<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\FinancialReport;
use App\Models\User;
use App\Services\FinancialReportPdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportExportController extends Controller
{
    /**
     * Pengunduhan berkas laporan (PDF/Word) KHUSUS pengelola portal internal:
     * Anggota Keuangan (member), Kepala Keuangan (admin), Ketua KADIN
     * (super_admin). Route hanya terdaftar di grup portal (auth + role),
     * dan pemeriksaan ini adalah lapis keamanan kedua di controller —
     * publik / pengguna non-pengelola selalu ditolak (403).
     */
    private function ensureManager(): void
    {
        $user = Auth::user();

        abort_unless(
            $user && $user->is_active && $user->hasRole([User::ROLE_MEMBER, User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN]),
            403,
            'Pengunduhan laporan keuangan hanya diperbolehkan untuk pengelola KADIN (Anggota Keuangan, Kepala Keuangan, dan Ketua KADIN).'
        );
    }

    public function pdf(Request $request, FinancialReport $report, FinancialReportPdf $pdf)
    {
        $this->ensureManager();
        [$incomeByCategory, $expenseByCategory] = $this->prepare($report);

        AuditLog::record(
            Auth::id(),
            'DOWNLOAD_REPORT_PDF',
            'FinancialReport',
            $report->id,
            "Mengunduh laporan keuangan {$report->report_code} dalam format PDF untuk dicetak.",
            $request->ip()
        );

        $filename = 'Laporan-'.$report->report_code.'.pdf';
        $content = $pdf->generate($report, $incomeByCategory, $expenseByCategory);

        return response($content, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    public function word(Request $request, FinancialReport $report)
    {
        $this->ensureManager();

        [$incomeByCategory, $expenseByCategory] = $this->prepare($report);

        AuditLog::record(
            Auth::id(),
            'DOWNLOAD_REPORT_WORD',
            'FinancialReport',
            $report->id,
            "Mengunduh laporan keuangan {$report->report_code} dalam format Word untuk dicetak.",
            $request->ip()
        );

        $filename = 'Laporan-'.$report->report_code.'.doc';

        return response()
            ->view('portal.reports.word', compact('report', 'incomeByCategory', 'expenseByCategory'))
            ->header('Content-Type', 'application/msword')
            ->header('Content-Disposition', 'attachment; filename="'.$filename.'"');
    }

    /**
     * @return array{0: array<string, float>, 1: array<string, float>}
     */
    private function prepare(FinancialReport $report): array
    {
        $report->load(['creator', 'verifier', 'approver', 'transactions.category']);

        $summarize = function (string $type) use ($report): array {
            $rows = [];
            foreach ($report->transactions->where('type', $type) as $tx) {
                $name = optional($tx->category)->name ?? 'Tanpa Kategori';
                $rows[$name] = ($rows[$name] ?? 0) + (float) $tx->amount;
            }
            arsort($rows);

            return $rows;
        };

        return [$summarize('income'), $summarize('expense')];
    }
}
