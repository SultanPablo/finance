<?php

namespace App\Services;

use App\Models\DetailTransaksi;
use App\Models\FinancialPeriod;
use App\Models\IncomeStatement;
use App\Models\Transaksi;
use Illuminate\Validation\ValidationException;

class IncomeStatementService
{
    public function generate(FinancialPeriod $financialPeriod): array
    {
        if ($financialPeriod->isFinal()) {
            throw ValidationException::withMessages([
                'status' => 'Periode sudah berstatus Final. Data tidak bisa digenerate.',
            ]);
        }

        $transaksiQuery = Transaksi::where('status', 'selesai')
            ->whereBetween('tanggal', [$financialPeriod->period_start, $financialPeriod->period_end]);

        $transaksiCount = (clone $transaksiQuery)->count();

        if ($transaksiCount === 0) {
            throw ValidationException::withMessages([
                'transaksi' => "Tidak ada transaksi berstatus 'selesai' yang ditemukan dalam periode "
                    . date('d/m/Y', strtotime($financialPeriod->period_start))
                    . ' s/d '
                    . date('d/m/Y', strtotime($financialPeriod->period_end)) . '.',
            ]);
        }

        $grossRevenue  = (clone $transaksiQuery)->sum('grand_total');
        $salesDiscount = (clone $transaksiQuery)->sum('total_diskon');
        $netRevenue    = $grossRevenue - $salesDiscount;

        $cogs = DetailTransaksi::whereHas('transaksi', function ($q) use ($financialPeriod) {
            $q->where('status', 'selesai')
              ->whereBetween('tanggal', [$financialPeriod->period_start, $financialPeriod->period_end]);
        })->join('produks', 'detail_transaksis.produk_id', '=', 'produks.id')
          ->selectRaw('SUM(produks.hpp * detail_transaksis.jumlah) as total')
          ->value('total') ?? 0;

        $warnings = [];
        if ($cogs == 0 && $transaksiCount > 0) {
            $warnings[] = 'HPP (COGS) adalah Rp 0 karena kolom hpp pada produk belum diisi. Harap lengkapi data produk untuk hasil yang akurat.';
        }

        $grossProfit       = $netRevenue - $cogs;
        $operatingExpenses = $financialPeriod->operatingExpenses()->sum('amount');
        $operatingProfit   = $grossProfit - $operatingExpenses;
        $otherIncome       = $financialPeriod->otherIncomeExpenses()->where('type', 'income')->sum('amount');
        $otherExpenses     = $financialPeriod->otherIncomeExpenses()->where('type', 'expense')->sum('amount');
        $netProfit         = $operatingProfit + $otherIncome - $otherExpenses;

        $data = [
            'gross_revenue'      => round((float) $grossRevenue, 2),
            'sales_discount'     => round((float) $salesDiscount, 2),
            'net_revenue'        => round((float) $netRevenue, 2),
            'cogs'               => round((float) $cogs, 2),
            'gross_profit'       => round((float) $grossProfit, 2),
            'operating_expenses' => round((float) $operatingExpenses, 2),
            'operating_profit'   => round((float) $operatingProfit, 2),
            'other_income'       => round((float) $otherIncome, 2),
            'other_expenses'     => round((float) $otherExpenses, 2),
            'net_profit'         => round((float) $netProfit, 2),
        ];

        $summary = [
            'transaksi_count'   => $transaksiCount,
            'periode'           => date('d/m/Y', strtotime($financialPeriod->period_start)) . ' — ' . date('d/m/Y', strtotime($financialPeriod->period_end)),
            'biaya_operasional' => $financialPeriod->operatingExpenses()->count(),
            'pendapatan_lain'   => $financialPeriod->otherIncomeExpenses()->where('type', 'income')->count(),
            'biaya_lain'        => $financialPeriod->otherIncomeExpenses()->where('type', 'expense')->count(),
        ];

        return [
            'preview'  => $data,
            'summary'  => $summary,
            'warnings' => $warnings,
        ];
    }

    public function store(FinancialPeriod $financialPeriod, array $data): IncomeStatement
    {
        if ($financialPeriod->isFinal()) {
            throw ValidationException::withMessages([
                'status' => 'Periode sudah final.',
            ]);
        }

        return IncomeStatement::updateOrCreate(
            ['period_id' => $financialPeriod->id],
            $data
        );
    }
}
