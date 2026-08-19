<?php

namespace App\Services;

use App\Models\CashFlowStatement;
use App\Models\FinancialPeriod;
use App\Models\Transaksi;
use Illuminate\Validation\ValidationException;

class CashFlowStatementService
{
    public function getShowData(FinancialPeriod $financialPeriod): array
    {
        if (!$financialPeriod->incomeStatement) {
            throw ValidationException::withMessages([
                'income_statement' => 'Laporan Laba Rugi harus dibuat terlebih dahulu.',
            ]);
        }

        $statement = $financialPeriod->cashFlowStatement;

        // Auto-calculated opening_cash: closing_cash from the previous period
        $prevPeriod = FinancialPeriod::where('period_end', '<', $financialPeriod->period_start)
            ->orderByDesc('period_end')
            ->first();
        $openingCash = $prevPeriod?->cashFlowStatement?->closing_cash ?? 0;

        // Auto-calculated inflow/outflow
        $operatingInflow = Transaksi::whereBetween('tanggal', [
            $financialPeriod->period_start,
            $financialPeriod->period_end,
        ])->sum('grand_total');

        $operatingOutflow = $financialPeriod->operatingExpenses()->sum('amount')
            + (float) ($financialPeriod->incomeStatement->cogs ?? 0);

        return [
            'period'           => $financialPeriod,
            'statement'        => $statement,
            'openingCash'      => (float) $openingCash,
            'operatingInflow'  => round((float) $operatingInflow, 2),
            'operatingOutflow' => round((float) $operatingOutflow, 2),
        ];
    }

    public function store(FinancialPeriod $financialPeriod, array $data): CashFlowStatement
    {
        if ($financialPeriod->isFinal()) {
            throw ValidationException::withMessages([
                'status' => 'Periode sudah final.',
            ]);
        }

        if (!$financialPeriod->incomeStatement) {
            throw ValidationException::withMessages([
                'income_statement' => 'Laporan Laba Rugi harus dibuat terlebih dahulu.',
            ]);
        }

        return CashFlowStatement::updateOrCreate(
            ['period_id' => $financialPeriod->id],
            array_merge($data, [
                'income_statement_id' => $financialPeriod->incomeStatement->id,
            ])
        );
    }
}
