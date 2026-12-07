<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\FinancialCategory;
use App\Models\FinancialReport;
use App\Models\FinancialTransaction;
use App\Models\Gallery;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function home(Request $request)
    {
        $selectedYear = $request->input('year', 'all');
        $selectedPeriod = $request->input('period_type', 'all');
        $searchQuery = trim((string) $request->input('q', ''));

        $availableYears = FinancialReport::published()
            ->select('fiscal_year')
            ->distinct()
            ->orderByDesc('fiscal_year')
            ->pluck('fiscal_year');

        $reportsQuery = FinancialReport::published()
            ->with(['creator', 'verifier', 'approver'])
            ->orderByDesc('fiscal_year')
            ->orderByDesc('start_date');

        if ($selectedYear !== 'all' && is_numeric($selectedYear)) {
            $reportsQuery->where('fiscal_year', (int) $selectedYear);
        }

        if ($selectedPeriod !== 'all' && in_array($selectedPeriod, ['bulanan', 'triwulan', 'tahunan', 'program'], true)) {
            $reportsQuery->where('period_type', $selectedPeriod);
        }

        if ($searchQuery !== '') {
            $reportsQuery->where(function ($q) use ($searchQuery) {
                $q->where('report_code', 'like', "%{$searchQuery}%")
                    ->orWhere('title', 'like', "%{$searchQuery}%")
                    ->orWhere('period_label', 'like', "%{$searchQuery}%");
            });
        }

        $publishedReports = $reportsQuery->get();

        // Aggregate KPI metrics from filtered published reports
        $totalIncome = (float) $publishedReports->sum('total_income');
        $totalExpense = (float) $publishedReports->sum('total_expense');
        $latestReport = FinancialReport::published()->orderByDesc('end_date')->first();
        $latestBalance = $latestReport ? (float) $latestReport->closing_balance : 0;
        $publishedCount = $publishedReports->count();

        // Chart 1: Income vs Expense per period (chronological)
        $chartReports = $publishedReports->sortBy('start_date')->values();
        $periodChart = [
            'labels' => $chartReports->pluck('period_label')->toArray(),
            'codes' => $chartReports->pluck('report_code')->toArray(),
            'income' => $chartReports->pluck('total_income')->map(fn($v) => (float) $v)->toArray(),
            'expense' => $chartReports->pluck('total_expense')->map(fn($v) => (float) $v)->toArray(),
            'balance' => $chartReports->pluck('closing_balance')->map(fn($v) => (float) $v)->toArray(),
        ];

        // Chart 2: Expense & Income Breakdown by Category
        $reportIds = $publishedReports->pluck('id')->toArray();
        $expenseByCategory = [];
        $incomeByCategory = [];

        if (!empty($reportIds)) {
            $categoryRows = FinancialTransaction::select(
                'financial_categories.name',
                'financial_categories.color_hex',
                'financial_transactions.type',
                DB::raw('SUM(financial_transactions.amount) as total_amount')
            )
                ->join('financial_categories', 'financial_categories.id', '=', 'financial_transactions.category_id')
                ->whereIn('financial_transactions.financial_report_id', $reportIds)
                ->groupBy('financial_categories.id', 'financial_categories.name', 'financial_categories.color_hex', 'financial_transactions.type')
                ->orderByDesc('total_amount')
                ->get();

            foreach ($categoryRows as $row) {
                $item = [
                    'name' => $row->name,
                    'color' => $row->color_hex,
                    'total' => (float) $row->total_amount,
                ];
                if ($row->type === 'expense') {
                    $expenseByCategory[] = $item;
                } else {
                    $incomeByCategory[] = $item;
                }
            }
        }

        $latestNews = News::published()->orderByDesc('published_at')->take(3)->get();
        $galleryHighlights = Gallery::published()->orderByDesc('event_date')->take(4)->get();
        $publicFeedbacks = Feedback::where('is_public', true)->orderByDesc('replied_at')->take(3)->get();

        return view('public.home', compact(
            'availableYears',
            'selectedYear',
            'selectedPeriod',
            'searchQuery',
            'publishedReports',
            'totalIncome',
            'totalExpense',
            'latestBalance',
            'latestReport',
            'publishedCount',
            'periodChart',
            'expenseByCategory',
            'incomeByCategory',
            'latestNews',
            'galleryHighlights',
            'publicFeedbacks'
        ));
    }

    public function reportDetail(string $reportCode)
    {
        $report = FinancialReport::published()
            ->with(['creator', 'verifier', 'approver', 'transactions.category'])
            ->where('report_code', $reportCode)
            ->firstOrFail();

        $incomeTransactions = $report->transactions->where('type', 'income')->sortBy('transaction_date');
        $expenseTransactions = $report->transactions->where('type', 'expense')->sortBy('transaction_date');

        $categorySummary = $report->transactions
            ->groupBy('category_id')
            ->map(function ($items) {
                $first = $items->first();
                return [
                    'name' => $first->category->name,
                    'type' => $first->type,
                    'color' => $first->category->color_hex,
                    'total' => (float) $items->sum('amount'),
                    'count' => $items->count(),
                ];
            })->values();

        return view('public.report-detail', compact('report', 'incomeTransactions', 'expenseTransactions', 'categorySummary'));
    }

    public function news(Request $request)
    {
        $category = $request->input('category', 'all');
        $search = trim((string) $request->input('q', ''));

        $categories = News::published()->select('category')->distinct()->pluck('category');

        $query = News::published()->with('author')->orderByDesc('published_at');
        if ($category !== 'all') {
            $query->where('category', $category);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $newsItems = $query->paginate(6)->withQueryString();

        return view('public.news', compact('newsItems', 'categories', 'category', 'search'));
    }

    public function newsDetail(string $slug)
    {
        $article = News::published()->with('author')->where('slug', $slug)->firstOrFail();
        $relatedNews = News::published()
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('public.news-detail', compact('article', 'relatedNews'));
    }

    public function about()
    {
        $publishedCount = FinancialReport::published()->count();
        $totalDisbursed = (float) FinancialReport::published()->sum('total_expense');
        $mediaHighlights = News::published()
            ->whereNotNull('source_name')
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('public.about', compact('publishedCount', 'totalDisbursed', 'mediaHighlights'));
    }

    public function gallery(Request $request)
    {
        $category = $request->input('category', 'all');
        $categories = Gallery::published()->select('category')->distinct()->pluck('category');

        $query = Gallery::published()->orderByDesc('event_date');
        if ($category !== 'all') {
            $query->where('category', $category);
        }

        $galleries = $query->get();

        return view('public.gallery', compact('galleries', 'categories', 'category'));
    }

    public function feedback(Request $request)
    {
        $ticketQuery = trim((string) $request->input('ticket', ''));
        $trackedFeedback = null;
        if ($ticketQuery !== '') {
            $trackedFeedback = Feedback::with(['report', 'responder'])
                ->where('ticket_code', $ticketQuery)
                ->first();
        }

        $publishedReports = FinancialReport::published()
            ->orderByDesc('fiscal_year')
            ->orderByDesc('start_date')
            ->get();

        $publicFeedbacks = Feedback::with(['report', 'responder'])
            ->where('is_public', true)
            ->orderByDesc('replied_at')
            ->get();

        return view('public.feedback', compact('ticketQuery', 'trackedFeedback', 'publishedReports', 'publicFeedbacks'));
    }

    public function storeFeedback(Request $request)
    {
        $validated = $request->validate([
            'sender_name' => 'required|string|max:120',
            'sender_email' => 'required|email|max:120',
            'sender_phone' => 'nullable|string|max:30',
            'organization' => 'nullable|string|max:120',
            'category' => 'required|string|max:80',
            'financial_report_id' => 'nullable|exists:financial_reports,id',
            'subject' => 'required|string|max:180',
            'message' => 'required|string|min:10|max:2000',
        ], [
            'sender_name.required' => 'Nama pengirim wajib diisi.',
            'sender_email.required' => 'Alamat email wajib diisi.',
            'sender_email.email' => 'Format email tidak valid.',
            'subject.required' => 'Judul/subjek feedback wajib diisi.',
            'message.required' => 'Isi pesan feedback wajib diisi.',
            'message.min' => 'Pesan minimal 10 karakter agar dapat ditindaklanjuti.',
        ]);

        $nextNumber = (Feedback::max('id') ?? 0) + 1;
        $ticketCode = sprintf('FB-KB-%s-%04d', date('Y'), $nextNumber);

        Feedback::create(array_merge($validated, [
            'ticket_code' => $ticketCode,
            'status' => 'baru',
            'is_public' => false,
        ]));

        return redirect()
            ->route('public.feedback', ['ticket' => $ticketCode])
            ->with('success', "Feedback Anda berhasil dikirim! Simpan Kode Tiket pelacakan Anda: {$ticketCode}");
    }
}
