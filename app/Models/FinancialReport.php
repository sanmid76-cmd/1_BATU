<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialReport extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING_ADMIN = 'pending_admin';
    public const STATUS_VERIFIED_ADMIN = 'verified_admin';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'report_code',
        'title',
        'period_type',
        'fiscal_year',
        'period_label',
        'start_date',
        'end_date',
        'opening_balance',
        'total_income',
        'total_expense',
        'closing_balance',
        'summary',
        'attachment_path',
        'status',
        'revision_note',
        'created_by',
        'verified_by',
        'verified_at',
        'approved_by',
        'approved_at',
        'published_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'opening_balance' => 'decimal:2',
        'total_income' => 'decimal:2',
        'total_expense' => 'decimal:2',
        'closing_balance' => 'decimal:2',
        'verified_at' => 'datetime',
        'approved_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function transactions()
    {
        return $this->hasMany(FinancialTransaction::class, 'financial_report_id');
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class, 'financial_report_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function recalculateTotals(): void
    {
        $income = (float) $this->transactions()->where('type', 'income')->sum('amount');
        $expense = (float) $this->transactions()->where('type', 'expense')->sum('amount');

        $this->total_income = $income;
        $this->total_expense = $expense;
        $this->closing_balance = (float) $this->opening_balance + $income - $expense;
        $this->save();
    }

    public function statusLabel(): string
    {
        $labels = [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_PENDING_ADMIN => 'Menunggu Verifikasi Kepala Keuangan',
            self::STATUS_VERIFIED_ADMIN => 'Terverifikasi (Menunggu Ketua KADIN)',
            self::STATUS_PUBLISHED => 'Disetujui & Dipublikasikan',
            self::STATUS_REJECTED => 'Perlu Revisi',
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function statusBadgeClass(): string
    {
        $classes = [
            self::STATUS_DRAFT => 'bg-slate-100 text-slate-700 border-slate-300',
            self::STATUS_PENDING_ADMIN => 'bg-amber-100 text-amber-800 border-amber-300',
            self::STATUS_VERIFIED_ADMIN => 'bg-sky-100 text-sky-800 border-sky-300',
            self::STATUS_PUBLISHED => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            self::STATUS_REJECTED => 'bg-rose-100 text-rose-800 border-rose-300',
        ];

        return $classes[$this->status] ?? 'bg-slate-100 text-slate-700';
    }
}
