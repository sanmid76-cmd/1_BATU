<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Feedback;
use App\Models\FinancialReport;
use App\Models\Gallery;
use App\Models\News;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $statusCounts = [
            'draft' => FinancialReport::where('status', FinancialReport::STATUS_DRAFT)->count(),
            'pending_admin' => FinancialReport::where('status', FinancialReport::STATUS_PENDING_ADMIN)->count(),
            'verified_admin' => FinancialReport::where('status', FinancialReport::STATUS_VERIFIED_ADMIN)->count(),
            'published' => FinancialReport::where('status', FinancialReport::STATUS_PUBLISHED)->count(),
            'rejected' => FinancialReport::where('status', FinancialReport::STATUS_REJECTED)->count(),
        ];

        $publishedIncome = (float) FinancialReport::published()->sum('total_income');
        $publishedExpense = (float) FinancialReport::published()->sum('total_expense');
        $latestPublished = FinancialReport::published()->orderByDesc('end_date')->first();
        $currentBalance = $latestPublished ? (float) $latestPublished->closing_balance : 0;

        $pendingReportsQuery = FinancialReport::with(['creator', 'verifier'])->orderByDesc('updated_at');
        if ($user->isSuperAdmin()) {
            $actionQueue = (clone $pendingReportsQuery)
                ->whereIn('status', [FinancialReport::STATUS_VERIFIED_ADMIN, FinancialReport::STATUS_PENDING_ADMIN])
                ->get();
        } elseif ($user->isAdmin()) {
            $actionQueue = (clone $pendingReportsQuery)
                ->where('status', FinancialReport::STATUS_PENDING_ADMIN)
                ->get();
        } else {
            $actionQueue = (clone $pendingReportsQuery)
                ->whereIn('status', [FinancialReport::STATUS_DRAFT, FinancialReport::STATUS_REJECTED])
                ->get();
        }

        $recentReports = FinancialReport::with('creator')->orderByDesc('updated_at')->take(6)->get();
        $openFeedbackCount = Feedback::whereIn('status', ['baru', 'diproses'])->count();
        $recentFeedbacks = Feedback::orderByDesc('created_at')->take(4)->get();
        $newsCount = News::count();
        $galleryCount = Gallery::count();
        $userCount = User::count();
        $recentLogs = $user->isSuperAdmin()
            ? AuditLog::with('user')->orderByDesc('created_at')->take(6)->get()
            : collect();

        return view('portal.dashboard', compact(
            'user',
            'statusCounts',
            'publishedIncome',
            'publishedExpense',
            'currentBalance',
            'actionQueue',
            'recentReports',
            'openFeedbackCount',
            'recentFeedbacks',
            'newsCount',
            'galleryCount',
            'userCount',
            'recentLogs'
        ));
    }
}
