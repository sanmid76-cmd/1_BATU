<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedbacks';

    protected $fillable = [
        'ticket_code',
        'sender_name',
        'sender_email',
        'sender_phone',
        'organization',
        'category',
        'financial_report_id',
        'subject',
        'message',
        'status',
        'admin_reply',
        'is_public',
        'replied_by',
        'replied_at',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'replied_at' => 'datetime',
    ];

    public function report()
    {
        return $this->belongsTo(FinancialReport::class, 'financial_report_id');
    }

    public function responder()
    {
        return $this->belongsTo(User::class, 'replied_by');
    }

    public function statusLabel(): string
    {
        $labels = [
            'baru' => 'Laporan Baru',
            'diproses' => 'Sedang Ditelaah',
            'dijawab' => 'Sudah Ditanggapi',
            'arsip' => 'Diarsipkan',
        ];

        return $labels[$this->status] ?? $this->status;
    }
}
