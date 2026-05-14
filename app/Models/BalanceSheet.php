<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BalanceSheet extends Model
{
    protected $fillable = [
        'period_id',
        'income_statement_id',
        'cash_flow_id',
        'cash',
        'accounts_receivable',
        'inventory',
        'fixed_assets',
        'total_assets',
        'accounts_payable',
        'short_term_debt',
        'long_term_debt',
        'total_liabilities',
        'owner_equity',
        'retained_earnings',
        'total_equity',
    ];

    protected $casts = [
        'cash'                => 'decimal:2',
        'accounts_receivable' => 'decimal:2',
        'inventory'           => 'decimal:2',
        'fixed_assets'        => 'decimal:2',
        'total_assets'        => 'decimal:2',
        'accounts_payable'    => 'decimal:2',
        'short_term_debt'     => 'decimal:2',
        'long_term_debt'      => 'decimal:2',
        'total_liabilities'   => 'decimal:2',
        'owner_equity'        => 'decimal:2',
        'retained_earnings'   => 'decimal:2',
        'total_equity'        => 'decimal:2',
    ];

    public function period(): BelongsTo
    {
        return $this->belongsTo(FinancialPeriod::class, 'period_id');
    }

    public function incomeStatement(): BelongsTo
    {
        return $this->belongsTo(IncomeStatement::class, 'income_statement_id');
    }

    public function cashFlowStatement(): BelongsTo
    {
        return $this->belongsTo(CashFlowStatement::class, 'cash_flow_id');
    }
}
