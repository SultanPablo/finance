<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashFlowStatement extends Model
{
    protected $fillable = [
        'period_id',
        'income_statement_id',
        'operating_inflow',
        'operating_outflow',
        'net_operating',
        'investing_inflow',
        'investing_outflow',
        'net_investing',
        'financing_inflow',
        'financing_outflow',
        'net_financing',
        'opening_cash',
        'closing_cash',
    ];

    protected $casts = [
        'operating_inflow'  => 'decimal:2',
        'operating_outflow' => 'decimal:2',
        'net_operating'     => 'decimal:2',
        'investing_inflow'  => 'decimal:2',
        'investing_outflow' => 'decimal:2',
        'net_investing'     => 'decimal:2',
        'financing_inflow'  => 'decimal:2',
        'financing_outflow' => 'decimal:2',
        'net_financing'     => 'decimal:2',
        'opening_cash'      => 'decimal:2',
        'closing_cash'      => 'decimal:2',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(FinancialPeriod::class, 'period_id');
    }

    public function incomeStatement(): BelongsTo
    {
        return $this->belongsTo(IncomeStatement::class, 'income_statement_id');
    }
}
