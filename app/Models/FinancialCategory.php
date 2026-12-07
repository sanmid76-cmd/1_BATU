<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'type',
        'color_hex',
        'description',
    ];

    public function transactions()
    {
        return $this->hasMany(FinancialTransaction::class, 'category_id');
    }
}
