<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Portal\AuditLogController;
use App\Http\Controllers\Portal\DashboardController;
use App\Http\Controllers\Portal\FeedbackController as PortalFeedbackController;
use App\Http\Controllers\Portal\FinancialReportController;
use App\Http\Controllers\Portal\GalleryController;
use App\Http\Controllers\Portal\NewsController;
use App\Http\Controllers\Portal\ReportExportController;
use App\Http\Controllers\Portal\UserController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Cabang 1: Tampilan Depan Publik (Terbuka untuk Masyarakat)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('public.home');
Route::get('/laporan/{reportCode}', [PublicController::class, 'reportDetail'])->name('public.report.detail');
Route::get('/berita', [PublicController::class, 'news'])->name('public.news');
Route::get('/berita/{slug}', [PublicController::class, 'newsDetail'])->name('public.news.detail');
Route::get('/tentang-kadin', [PublicController::class, 'about'])->name('public.about');
Route::get('/galeri', [PublicController::class, 'gallery'])->name('public.gallery');
Route::get('/feedback', [PublicController::class, 'feedback'])->name('public.feedback');
Route::post('/feedback', [PublicController::class, 'storeFeedback'])->name('public.feedback.store');

/*
|--------------------------------------------------------------------------
| Autentikasi Portal Pengelola
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Cabang 2: Portal Internal Pengelola KADIN Kota Batu
| (Member: Anggota Keuangan, Admin: Kepala Keuangan, Super Admin: Ketua KADIN)
|--------------------------------------------------------------------------
*/
Route::prefix('portal')
    ->name('portal.')
    ->middleware(['auth', 'role:member,admin,super_admin'])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Laporan Keuangan & Transaksi (Member, Admin, Super Admin)
        Route::get('/laporan', [FinancialReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/buat', [FinancialReportController::class, 'create'])->name('reports.create');
        Route::post('/laporan', [FinancialReportController::class, 'store'])->name('reports.store');
        Route::get('/laporan/{report}', [FinancialReportController::class, 'show'])->name('reports.show');

        // Unduh/Cetak Laporan (khusus pengelola: member, admin, super_admin)
        Route::get('/laporan/{report}/unduh/pdf', [ReportExportController::class, 'pdf'])->name('reports.download.pdf');
        Route::get('/laporan/{report}/unduh/word', [ReportExportController::class, 'word'])->name('reports.download.word');
        Route::get('/laporan/{report}/edit', [FinancialReportController::class, 'edit'])->name('reports.edit');
        Route::put('/laporan/{report}', [FinancialReportController::class, 'update'])->name('reports.update');
        Route::delete('/laporan/{report}', [FinancialReportController::class, 'destroy'])->name('reports.destroy');

        Route::post('/laporan/{report}/transaksi', [FinancialReportController::class, 'storeTransaction'])->name('reports.transactions.store');
        Route::delete('/laporan/{report}/transaksi/{transaction}', [FinancialReportController::class, 'destroyTransaction'])->name('reports.transactions.destroy');

        // Alur Pengajuan -> Verifikasi Kepala Keuangan -> Persetujuan & Publikasi Ketua KADIN
        Route::post('/laporan/{report}/submit', [FinancialReportController::class, 'submit'])->name('reports.submit');
        Route::post('/laporan/{report}/verify', [FinancialReportController::class, 'verify'])
            ->middleware('role:admin,super_admin')
            ->name('reports.verify');
        Route::post('/laporan/{report}/approve', [FinancialReportController::class, 'approve'])
            ->middleware('role:super_admin')
            ->name('reports.approve');

        // Feedback Publik (Semua bisa lihat; Admin & Super Admin bisa balas/publish)
        Route::get('/feedback', [PortalFeedbackController::class, 'index'])->name('feedbacks.index');
        Route::post('/feedback/{feedback}/reply', [PortalFeedbackController::class, 'reply'])
            ->middleware('role:admin,super_admin')
            ->name('feedbacks.reply');
        Route::delete('/feedback/{feedback}', [PortalFeedbackController::class, 'destroy'])
            ->middleware('role:admin,super_admin')
            ->name('feedbacks.destroy');

        // Berita & Galeri (Kepala Keuangan / Admin & Ketua KADIN / Super Admin)
        Route::middleware('role:admin,super_admin')->group(function () {
            Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
            Route::get('/berita/buat', [NewsController::class, 'create'])->name('news.create');
            Route::post('/berita', [NewsController::class, 'store'])->name('news.store');
            Route::get('/berita/{news}/edit', [NewsController::class, 'edit'])->name('news.edit');
            Route::put('/berita/{news}', [NewsController::class, 'update'])->name('news.update');
            Route::delete('/berita/{news}', [NewsController::class, 'destroy'])->name('news.destroy');

            Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');
            Route::post('/galeri', [GalleryController::class, 'store'])->name('galleries.store');
            Route::delete('/galeri/{gallery}', [GalleryController::class, 'destroy'])->name('galleries.destroy');
        });

        // Manajemen Akun Pengguna & Jejak Audit (Khusus Ketua KADIN / Super Admin)
        Route::middleware('role:super_admin')->group(function () {
            Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
            Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
            Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
            Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit.index');
        });
    });
