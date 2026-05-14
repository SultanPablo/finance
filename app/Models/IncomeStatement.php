<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncomeStatement extends Model
{
    protected $fillable = [
        'period_id',
        'gross_revenue',
        'sales_discount',
        'net_revenue',
        'cogs',
        'gross_profit',
        'operating_expenses',
        'operating_profit',
        'other_income',
        'other_expenses',
        'net_profit',
    ];

    protected $casts = [
        'gross_revenue'      => 'decimal:2',
        'sales_discount'     => 'decimal:2',
        'net_revenue'        => 'decimal:2',
        'cogs'               => 'decimal:2',
        'gross_profit'       => 'decimal:2',
        'operating_expenses' => 'decimal:2',
        'operating_profit'   => 'decimal:2',
        'other_income'       => 'decimal:2',
        'other_expenses'     => 'decimal:2',
        'net_profit'         => 'decimal:2',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(FinancialPeriod::class, 'period_id');
    }
}
