<?php

namespace App\Services;

use App\Models\FinancialPeriod;
use App\Models\OperatingExpense;
use Illuminate\Validation\ValidationException;

class OperatingExpenseService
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
                'expenses'         => collect(),
                'subtotals'        => collect(),
                'total'            => 0,
            ];
        }

        $expenseQuery = OperatingExpense::where('period_id', $period->id);

        $expenses = (clone $expenseQuery)->orderBy('expense_date')->get();

        // Optimized DB-level aggregations
        $subtotals = (clone $expenseQuery)
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $total = (clone $expenseQuery)->sum('amount');

        return [
            'periods'          => $periods,
            'selectedPeriodId' => (int) $selectedPeriodId,
            'period'           => $period,
            'expenses'         => $expenses,
            'subtotals'        => $subtotals,
            'total'            => (float) $total,
        ];
    }

    public function store(array $data): OperatingExpense
    {
        $period = FinancialPeriod::findOrFail($data['period_id']);
        if ($period->isFinal()) {
            throw ValidationException::withMessages([
                'status' => 'Periode sudah final.',
            ]);
        }

        return OperatingExpense::create($data);
    }

    public function update(OperatingExpense $operatingExpense, array $data): OperatingExpense
    {
        if ($operatingExpense->period->isFinal()) {
            throw ValidationException::withMessages([
                'status' => 'Periode sudah final.',
            ]);
        }

        $operatingExpense->update($data);
        return $operatingExpense;
    }

    public function delete(OperatingExpense $operatingExpense): void
    {
        if ($operatingExpense->period->isFinal()) {
            throw ValidationException::withMessages([
                'status' => 'Periode sudah final.',
            ]);
        }

        $operatingExpense->delete();
    }
}
