<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialPeriod;
use App\Models\OtherIncomeExpense;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OtherIncomeExpenseController extends Controller
{
    public function index(Request $request)
    {
        $periods = FinancialPeriod::orderByDesc('period_start')->get();
        $selectedPeriodId = $request->period_id ?? ($periods->first()?->id);
        $period = $selectedPeriodId ? FinancialPeriod::find($selectedPeriodId) : null;

        $entries = $period
            ? OtherIncomeExpense::where('period_id', $period->id)->orderBy('entry_date')->get()
            : collect();

        return Inertia::render('Admin/OtherIncomeExpenses/Index', [
            'periods'          => $periods,
            'selectedPeriodId' => (int) $selectedPeriodId,
            'period'           => $period,
            'incomes'          => $entries->where('type', 'income')->values(),
            'expenses'         => $entries->where('type', 'expense')->values(),
            'totalIncome'      => $entries->where('type', 'income')->sum('amount'),
            'totalExpense'     => $entries->where('type', 'expense')->sum('amount'),
        ]);
    }

    public function store(Request $request)
    {
        $period = FinancialPeriod::findOrFail($request->period_id);
        abort_if($period->isFinal(), 403, 'Periode sudah final.');

        $request->validate([
            'period_id'   => 'required|exists:financial_periods,id',
            'description' => 'required|string|max:255',
            'type'        => 'required|in:income,expense',
            'amount'      => 'required|numeric|min:0',
            'entry_date'  => 'required|date',
        ]);

        OtherIncomeExpense::create($request->only(['period_id', 'description', 'type', 'amount', 'entry_date']));

        return redirect()->back()->with('success', 'Entri berhasil ditambahkan.');
    }

    public function update(Request $request, OtherIncomeExpense $otherIncomeExpense)
    {
        abort_if($otherIncomeExpense->period->isFinal(), 403, 'Periode sudah final.');

        $request->validate([
            'description' => 'required|string|max:255',
            'type'        => 'required|in:income,expense',
            'amount'      => 'required|numeric|min:0',
            'entry_date'  => 'required|date',
        ]);

        $otherIncomeExpense->update($request->only(['description', 'type', 'amount', 'entry_date']));

        return redirect()->back()->with('success', 'Entri berhasil diperbarui.');
    }

    public function destroy(OtherIncomeExpense $otherIncomeExpense)
    {
        abort_if($otherIncomeExpense->period->isFinal(), 403, 'Periode sudah final.');

        $otherIncomeExpense->delete();

        return redirect()->back()->with('success', 'Entri berhasil dihapus.');
    }
}
