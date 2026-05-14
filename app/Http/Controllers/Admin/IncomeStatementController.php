<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaksi;
use App\Models\FinancialPeriod;
use App\Models\IncomeStatement;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Inertia\Inertia;

class IncomeStatementController extends Controller
{
    public function show(FinancialPeriod $financialPeriod)
    {
        $statement = $financialPeriod->incomeStatement;

        return Inertia::render('Admin/IncomeStatements/Show', [
            'period'    => $financialPeriod,
            'statement' => $statement,
        ]);
    }

    public function generate(FinancialPeriod $financialPeriod)
    {
        // Pre-flight check 1: periode sudah final
        if ($financialPeriod->isFinal()) {
            return response()->json([
                'error'  => 'Periode sudah berstatus Final.',
                'reason' => 'Data tidak bisa digenerate karena periode ini sudah dikunci (final). Hanya periode Draft yang bisa digenerate.',
            ], 422);
        }

        // Pre-flight check 2: cek apakah ada transaksi dalam periode
        $transaksiCount = Transaksi::where('status', 'selesai')
            ->whereBetween('tanggal', [$financialPeriod->period_start, $financialPeriod->period_end])
            ->count();

        if ($transaksiCount === 0) {
            return response()->json([
                'error'  => 'Tidak ada transaksi ditemukan.',
                'reason' => "Tidak ada transaksi berstatus 'selesai' yang ditemukan dalam periode "
                    . date('d/m/Y', strtotime($financialPeriod->period_start))
                    . ' s/d '
                    . date('d/m/Y', strtotime($financialPeriod->period_end))
                    . '. Pastikan ada transaksi POS yang sudah diselesaikan dalam rentang tanggal ini.',
            ], 422);
        }

        // gross_revenue = SUM of transaksi.grand_total in this period
        $grossRevenue = Transaksi::where('status', 'selesai')
            ->whereBetween('tanggal', [
                $financialPeriod->period_start,
                $financialPeriod->period_end,
            ])->sum('grand_total');

        // sales_discount = SUM of discounts applied in transaksi
        $salesDiscount = Transaksi::where('status', 'selesai')
            ->whereBetween('tanggal', [
                $financialPeriod->period_start,
                $financialPeriod->period_end,
            ])->sum('total_diskon');

        $netRevenue = $grossRevenue - $salesDiscount;

        // cogs = SUM of (harga_beli * qty) for all detail_transaksi in this period
        $cogs = DetailTransaksi::whereHas('transaksi', function ($q) use ($financialPeriod) {
            $q->where('status', 'selesai')
              ->whereBetween('tanggal', [$financialPeriod->period_start, $financialPeriod->period_end]);
        })->join('produks', 'detail_transaksis.produk_id', '=', 'produks.id')
          ->selectRaw('SUM(produks.hpp * detail_transaksis.jumlah) as total')
          ->value('total') ?? 0;

        // Warn jika harga_beli tidak terisi (HPP = 0 padahal ada transaksi)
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
            'gross_revenue'      => round($grossRevenue, 2),
            'sales_discount'     => round($salesDiscount, 2),
            'net_revenue'        => round($netRevenue, 2),
            'cogs'               => round($cogs, 2),
            'gross_profit'       => round($grossProfit, 2),
            'operating_expenses' => round($operatingExpenses, 2),
            'operating_profit'   => round($operatingProfit, 2),
            'other_income'       => round($otherIncome, 2),
            'other_expenses'     => round($otherExpenses, 2),
            'net_profit'         => round($netProfit, 2),
        ];

        $summary = [
            'transaksi_count'   => $transaksiCount,
            'periode'           => date('d/m/Y', strtotime($financialPeriod->period_start)) . ' — ' . date('d/m/Y', strtotime($financialPeriod->period_end)),
            'biaya_operasional' => $financialPeriod->operatingExpenses()->count(),
            'pendapatan_lain'   => $financialPeriod->otherIncomeExpenses()->where('type', 'income')->count(),
            'biaya_lain'        => $financialPeriod->otherIncomeExpenses()->where('type', 'expense')->count(),
        ];

        return response()->json([
            'preview'  => $data,
            'summary'  => $summary,
            'warnings' => $warnings,
        ]);
    }

    public function store(Request $request, FinancialPeriod $financialPeriod)
    {
        abort_if($financialPeriod->isFinal(), 403, 'Periode sudah final.');

        $request->validate([
            'gross_revenue'      => 'required|numeric',
            'sales_discount'     => 'required|numeric',
            'net_revenue'        => 'required|numeric',
            'cogs'               => 'required|numeric',
            'gross_profit'       => 'required|numeric',
            'operating_expenses' => 'required|numeric',
            'operating_profit'   => 'required|numeric',
            'other_income'       => 'required|numeric',
            'other_expenses'     => 'required|numeric',
            'net_profit'         => 'required|numeric',
        ]);

        IncomeStatement::updateOrCreate(
            ['period_id' => $financialPeriod->id],
            $request->only([
                'gross_revenue', 'sales_discount', 'net_revenue',
                'cogs', 'gross_profit', 'operating_expenses',
                'operating_profit', 'other_income', 'other_expenses', 'net_profit',
            ])
        );

        return redirect()->route('admin.financial-periods.index')
            ->with('success', 'Laporan Laba Rugi berhasil disimpan.');
    }
}
