<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialPeriod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class FinancialPeriodController extends Controller
{
    public function index()
    {
        $periods = FinancialPeriod::with(['incomeStatement', 'cashFlowStatement', 'balanceSheet'])
            ->latest()
            ->get()
            ->map(function ($p) {
                return array_merge($p->toArray(), ['progress' => $p->progress()]);
            });

        return Inertia::render('Admin/FinancialPeriods/Index', [
            'periods' => $periods,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/FinancialPeriods/Form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'period_start' => 'required|date',
            'period_end'   => 'required|date|after:period_start',
        ]);

        $this->validateNoOverlap($request->period_start, $request->period_end);

        FinancialPeriod::create([
            'period_start' => $request->period_start,
            'period_end'   => $request->period_end,
            'status'       => 'draft',
            'created_by'   => auth()->id(),
        ]);

        return redirect()->route('admin.financial-periods.index')
            ->with('success', 'Periode berhasil dibuat.');
    }

    public function edit(FinancialPeriod $financialPeriod)
    {
        abort_if($financialPeriod->isFinal(), 403, 'Periode sudah final dan tidak bisa diedit.');

        return Inertia::render('Admin/FinancialPeriods/Form', [
            'period' => $financialPeriod,
        ]);
    }

    public function update(Request $request, FinancialPeriod $financialPeriod)
    {
        abort_if($financialPeriod->isFinal(), 403, 'Periode sudah final dan tidak bisa diedit.');

        $request->validate([
            'period_start' => 'required|date',
            'period_end'   => 'required|date|after:period_start',
        ]);

        $this->validateNoOverlap($request->period_start, $request->period_end, $financialPeriod->id);

        $financialPeriod->update([
            'period_start' => $request->period_start,
            'period_end'   => $request->period_end,
        ]);

        return redirect()->route('admin.financial-periods.index')
            ->with('success', 'Periode berhasil diperbarui.');
    }

    public function destroy(FinancialPeriod $financialPeriod)
    {
        abort_if($financialPeriod->isFinal(), 403, 'Periode sudah final dan tidak bisa dihapus.');

        $financialPeriod->delete();

        return redirect()->back()->with('success', 'Periode berhasil dihapus.');
    }

    public function finalize(FinancialPeriod $financialPeriod)
    {
        abort_if($financialPeriod->isFinal(), 422, 'Periode sudah final.');

        $progress = $financialPeriod->progress();
        if (!$progress['income_statement'] || !$progress['cash_flow'] || !$progress['balance_sheet']) {
            return redirect()->back()->with('error', 'Semua laporan harus diselesaikan sebelum finalisasi.');
        }

        $financialPeriod->update([
            'status'       => 'final',
            'finalized_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Periode berhasil difinalisasi.');
    }

    private function validateNoOverlap(string $start, string $end, ?int $excludeId = null): void
    {
        $query = FinancialPeriod::where(function ($q) use ($start, $end) {
            $q->whereBetween('period_start', [$start, $end])
              ->orWhereBetween('period_end', [$start, $end])
              ->orWhere(function ($q2) use ($start, $end) {
                  $q2->where('period_start', '<=', $start)
                     ->where('period_end', '>=', $end);
              });
        });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        if ($query->exists()) {
            abort(422, 'Rentang tanggal tumpang tindih dengan periode yang sudah ada.');
        }
    }
}
