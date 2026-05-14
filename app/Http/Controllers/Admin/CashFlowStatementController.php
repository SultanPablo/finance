<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialPeriod;
use App\Models\CashFlowStatement;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CashFlowStatementController extends Controller
{
    public function show(FinancialPeriod $financialPeriod)
    {
        abort_if(!$financialPeriod->incomeStatement, 422, 'Laporan Laba Rugi harus dibuat terlebih dahulu.');

        $statement = $financialPeriod->cashFlowStatement;

        // Auto-calculated opening_cash: closing_cash from the previous period
        $prevPeriod = FinancialPeriod::where('period_end', '<', $financialPeriod->period_start)
            ->orderByDesc('period_end')
            ->first();
        $openingCash = $prevPeriod?->cashFlowStatement?->closing_cash ?? 0;

        // Auto-calculated inflow/outflow
        $operatingInflow = \App\Models\Transaksi::whereBetween('tanggal', [
            $financialPeriod->period_start,
            $financialPeriod->period_end,
        ])->sum('grand_total');

        $operatingOutflow = $financialPeriod->operatingExpenses()->sum('amount')
            + (float) ($financialPeriod->incomeStatement->cogs ?? 0);

        return Inertia::render('Admin/CashFlowStatements/Show', [
            'period'           => $financialPeriod,
            'statement'        => $statement,
            'openingCash'      => (float) $openingCash,
            'operatingInflow'  => round((float) $operatingInflow, 2),
            'operatingOutflow' => round((float) $operatingOutflow, 2),
        ]);
    }

    public function store(Request $request, FinancialPeriod $financialPeriod)
    {
        abort_if($financialPeriod->isFinal(), 403, 'Periode sudah final.');
        abort_if(!$financialPeriod->incomeStatement, 422, 'Laporan Laba Rugi harus dibuat terlebih dahulu.');

        $request->validate([
            'operating_inflow'  => 'required|numeric|min:0',
            'operating_outflow' => 'required|numeric|min:0',
            'net_operating'     => 'required|numeric',
            'investing_inflow'  => 'nullable|numeric|min:0',
            'investing_outflow' => 'nullable|numeric|min:0',
            'net_investing'     => 'required|numeric',
            'financing_inflow'  => 'nullable|numeric|min:0',
            'financing_outflow' => 'nullable|numeric|min:0',
            'net_financing'     => 'required|numeric',
            'opening_cash'      => 'required|numeric|min:0',
            'closing_cash'      => 'required|numeric',
        ]);

        CashFlowStatement::updateOrCreate(
            ['period_id' => $financialPeriod->id],
            array_merge(
                $request->only([
                    'operating_inflow', 'operating_outflow', 'net_operating',
                    'investing_inflow', 'investing_outflow', 'net_investing',
                    'financing_inflow', 'financing_outflow', 'net_financing',
                    'opening_cash', 'closing_cash',
                ]),
                ['income_statement_id' => $financialPeriod->incomeStatement->id]
            )
        );

        return redirect()->route('admin.financial-periods.index')
            ->with('success', 'Laporan Arus Kas berhasil disimpan.');
    }
}
