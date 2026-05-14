<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancialPeriod extends Model
{
    protected $fillable = [
        'period_start',
        'period_end',
        'status',
        'created_by',
        'finalized_at',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end'   => 'date',
        'finalized_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function operatingExpenses(): HasMany
    {
        return $this->hasMany(OperatingExpense::class, 'period_id');
    }

    public function otherIncomeExpenses(): HasMany
    {
        return $this->hasMany(OtherIncomeExpense::class, 'period_id');
    }

    public function incomeStatement(): HasOne
    {
        return $this->hasOne(IncomeStatement::class, 'period_id');
    }

    public function cashFlowStatement(): HasOne
    {
        return $this->hasOne(CashFlowStatement::class, 'period_id');
    }

    public function balanceSheet(): HasOne
    {
        return $this->hasOne(BalanceSheet::class, 'period_id');
    }

    public function isFinal(): bool
    {
        return $this->status === 'final';
    }

    public function progress(): array
    {
        return [
            'expenses'         => $this->operatingExpenses()->exists() || $this->otherIncomeExpenses()->exists(),
            'income_statement' => $this->incomeStatement()->exists(),
            'cash_flow'        => $this->cashFlowStatement()->exists(),
            'balance_sheet'    => $this->balanceSheet()->exists(),
        ];
    }
}
