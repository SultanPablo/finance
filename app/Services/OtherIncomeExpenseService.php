<?php

namespace App\Services;

use App\Models\FinancialPeriod;
use App\Models\OtherIncomeExpense;
use Illuminate\Validation\ValidationException;

class OtherIncomeExpenseService
{
    public function getIndexData(?int $periodId): array
    {
        $periods = FinancialPeriod::select('id', 'period_start', 'period_end', 'status')
            ->orderByDesc('period_start')
            ->get();

        $selectedPeriodId = $periodId ?? ($periods->first()?->id);
        $period = $selectedPeriodId ? FinancialPeriod::find($selectedPeriodId) : null;

        if (!$period) {
            return [
                'periods'          => $periods,
                'selectedPeriodId' => (int) $selectedPeriodId,
                'period'           => null,
                'incomes'          => collect(),
                'expenses'         => collect(),
                'totalIncome'      => 0,
                'totalExpense'     => 0,
            ];
        }

        $query = OtherIncomeExpense::where('period_id', $period->id);

        $entries = (clone $query)->orderBy('entry_date')->get();

        // Optimized DB-level aggregations
        $totalIncome = (clone $query)->where('type', 'income')->sum('amount');
        $totalExpense = (clone $query)->where('type', 'expense')->sum('amount');

        return [
            'periods'          => $periods,
            'selectedPeriodId' => (int) $selectedPeriodId,
            'period'           => $period,
            'incomes'          => $entries->where('type', 'income')->values(),
            'expenses'         => $entries->where('type', 'expense')->values(),
            'totalIncome'      => (float) $totalIncome,
            'totalExpense'     => (float) $totalExpense,
        ];
    }

    public function store(array $data): OtherIncomeExpense
    {
        $period = FinancialPeriod::findOrFail($data['period_id']);
        if ($period->isFinal()) {
            throw ValidationException::withMessages([
                'status' => 'Periode sudah final.',
            ]);
        }

        return OtherIncomeExpense::create($data);
    }

    public function update(OtherIncomeExpense $otherIncomeExpense, array $data): OtherIncomeExpense
    {
        if ($otherIncomeExpense->period->isFinal()) {
            throw ValidationException::withMessages([
                'status' => 'Periode sudah final.',
            ]);
        }

        $otherIncomeExpense->update($data);
        return $otherIncomeExpense;
    }

    public function delete(OtherIncomeExpense $otherIncomeExpense): void
    {
        if ($otherIncomeExpense->period->isFinal()) {
            throw ValidationException::withMessages([
                'status' => 'Periode sudah final.',
            ]);
        }

        $otherIncomeExpense->delete();
    }
}
