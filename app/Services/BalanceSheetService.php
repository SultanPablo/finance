<?php

namespace App\Services;

use App\Models\BalanceSheet;
use App\Models\FinancialPeriod;
use Illuminate\Validation\ValidationException;

class BalanceSheetService
{
    public function getShowData(FinancialPeriod $financialPeriod): array
    {
        if (!$financialPeriod->incomeStatement) {
            throw ValidationException::withMessages([
                'income_statement' => 'Laporan Laba Rugi harus dibuat terlebih dahulu.',
            ]);
        }

        if (!$financialPeriod->cashFlowStatement) {
            throw ValidationException::withMessages([
                'cash_flow' => 'Laporan Arus Kas harus dibuat terlebih dahulu.',
            ]);
        }

        $sheet = $financialPeriod->balanceSheet;

        $autoFill = [
            'cash'              => $financialPeriod->cashFlowStatement->closing_cash,
            'retained_earnings' => $financialPeriod->incomeStatement->net_profit,
        ];

        return [
            'period'   => $financialPeriod->load('incomeStatement', 'cashFlowStatement'),
            'sheet'    => $sheet,
            'autoFill' => $autoFill,
        ];
    }

    public function store(FinancialPeriod $financialPeriod, array $data): BalanceSheet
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

        if (!$financialPeriod->cashFlowStatement) {
            throw ValidationException::withMessages([
                'cash_flow' => 'Laporan Arus Kas harus dibuat terlebih dahulu.',
            ]);
        }

        $totalAssets      = (float) ($data['total_assets'] ?? 0);
        $totalLiabilities = (float) ($data['total_liabilities'] ?? 0);
        $totalEquity      = (float) ($data['total_equity'] ?? 0);

        if (abs($totalAssets - ($totalLiabilities + $totalEquity)) > 0.01) {
            throw ValidationException::withMessages([
                'balance' => 'Neraca tidak seimbang. Selisih: ' . number_format($totalAssets - ($totalLiabilities + $totalEquity), 2),
            ]);
        }

        return BalanceSheet::updateOrCreate(
            ['period_id' => $financialPeriod->id],
            array_merge($data, [
                'income_statement_id' => $financialPeriod->incomeStatement->id,
                'cash_flow_id'        => $financialPeriod->cashFlowStatement->id,
            ])
        );
    }
}
