<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialPeriod;
use App\Models\BalanceSheet;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BalanceSheetController extends Controller
{
    public function show(FinancialPeriod $financialPeriod)
    {
        abort_if(!$financialPeriod->incomeStatement, 422, 'Laporan Laba Rugi harus dibuat terlebih dahulu.');
        abort_if(!$financialPeriod->cashFlowStatement, 422, 'Laporan Arus Kas harus dibuat terlebih dahulu.');

        $sheet = $financialPeriod->balanceSheet;

        // Auto-fill values
        $autoFill = [
            'cash'              => $financialPeriod->cashFlowStatement->closing_cash,
            'retained_earnings' => $financialPeriod->incomeStatement->net_profit,
        ];

        return Inertia::render('Admin/BalanceSheets/Show', [
            'period'    => $financialPeriod->load('incomeStatement', 'cashFlowStatement'),
            'sheet'     => $sheet,
            'autoFill'  => $autoFill,
        ]);
    }

    public function store(Request $request, FinancialPeriod $financialPeriod)
    {
        abort_if($financialPeriod->isFinal(), 403, 'Periode sudah final.');
        abort_if(!$financialPeriod->incomeStatement, 422, 'Laporan Laba Rugi harus dibuat terlebih dahulu.');
        abort_if(!$financialPeriod->cashFlowStatement, 422, 'Laporan Arus Kas harus dibuat terlebih dahulu.');

        $request->validate([
            'cash'                => 'required|numeric|min:0',
            'accounts_receivable' => 'nullable|numeric|min:0',
            'inventory'           => 'nullable|numeric|min:0',
            'fixed_assets'        => 'nullable|numeric|min:0',
            'total_assets'        => 'required|numeric|min:0',
            'accounts_payable'    => 'nullable|numeric|min:0',
            'short_term_debt'     => 'nullable|numeric|min:0',
            'long_term_debt'      => 'nullable|numeric|min:0',
            'total_liabilities'   => 'required|numeric|min:0',
            'owner_equity'        => 'required|numeric',
            'retained_earnings'   => 'required|numeric',
            'total_equity'        => 'required|numeric',
        ]);

        // Validate balance equation
        $totalAssets      = (float) $request->total_assets;
        $totalLiabilities = (float) $request->total_liabilities;
        $totalEquity      = (float) $request->total_equity;

        if (abs($totalAssets - ($totalLiabilities + $totalEquity)) > 0.01) {
            return back()->withErrors([
                'balance' => 'Neraca tidak seimbang. Selisih: ' . number_format($totalAssets - ($totalLiabilities + $totalEquity), 2),
            ]);
        }

        BalanceSheet::updateOrCreate(
            ['period_id' => $financialPeriod->id],
            array_merge(
                $request->only([
                    'cash', 'accounts_receivable', 'inventory', 'fixed_assets', 'total_assets',
                    'accounts_payable', 'short_term_debt', 'long_term_debt', 'total_liabilities',
                    'owner_equity', 'retained_earnings', 'total_equity',
                ]),
                [
                    'income_statement_id' => $financialPeriod->incomeStatement->id,
                    'cash_flow_id'        => $financialPeriod->cashFlowStatement->id,
                ]
            )
        );

        return redirect()->route('admin.financial-periods.index')
            ->with('success', 'Neraca berhasil disimpan.');
    }
}
