<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialPeriod;
use App\Models\OperatingExpense;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OperatingExpenseController extends Controller
{
    public function index(Request $request)
    {
        $periods = FinancialPeriod::orderByDesc('period_start')->get();
        $selectedPeriodId = $request->period_id ?? ($periods->first()?->id);
        $period = $selectedPeriodId ? FinancialPeriod::find($selectedPeriodId) : null;

        $expenses = $period
            ? OperatingExpense::where('period_id', $period->id)->orderBy('expense_date')->get()
            : collect();

        $subtotals = $expenses->groupBy('category')->map(fn($g) => $g->sum('amount'));
        $total = $expenses->sum('amount');

        return Inertia::render('Admin/OperatingExpenses/Index', [
            'periods'          => $periods,
            'selectedPeriodId' => (int) $selectedPeriodId,
            'period'           => $period,
            'expenses'         => $expenses,
            'subtotals'        => $subtotals,
            'total'            => $total,
        ]);
    }

    public function store(Request $request)
    {
        $period = FinancialPeriod::findOrFail($request->period_id);
        abort_if($period->isFinal(), 403, 'Periode sudah final.');

        $request->validate([
            'period_id'    => 'required|exists:financial_periods,id',
            'description'  => 'required|string|max:255',
            'category'     => 'required|string|max:100',
            'amount'       => 'required|numeric|min:0',
            'expense_date' => 'required|date',
        ]);

        OperatingExpense::create($request->only(['period_id', 'description', 'category', 'amount', 'expense_date']));

        return redirect()->back()->with('success', 'Biaya berhasil ditambahkan.');
    }

    public function update(Request $request, OperatingExpense $operatingExpense)
    {
        abort_if($operatingExpense->period->isFinal(), 403, 'Periode sudah final.');

        $request->validate([
            'description'  => 'required|string|max:255',
            'category'     => 'required|string|max:100',
            'amount'       => 'required|numeric|min:0',
            'expense_date' => 'required|date',
        ]);

        $operatingExpense->update($request->only(['description', 'category', 'amount', 'expense_date']));

        return redirect()->back()->with('success', 'Biaya berhasil diperbarui.');
    }

    public function destroy(OperatingExpense $operatingExpense)
    {
        abort_if($operatingExpense->period->isFinal(), 403, 'Periode sudah final.');

        $operatingExpense->delete();

        return redirect()->back()->with('success', 'Biaya berhasil dihapus.');
    }
}
