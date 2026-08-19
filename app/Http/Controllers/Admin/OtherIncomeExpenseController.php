<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreOtherIncomeExpenseRequest;
use App\Http\Requests\Admin\UpdateOtherIncomeExpenseRequest;
use App\Models\OtherIncomeExpense;
use App\Services\OtherIncomeExpenseService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class OtherIncomeExpenseController extends Controller
{
    public function __construct(
        protected OtherIncomeExpenseService $service
    ) {}

    public function index(Request $request)
    {
        $data = $this->service->getIndexData($request->period_id ? (int) $request->period_id : null);
        return Inertia::render('Admin/OtherIncomeExpenses/Index', $data);
    }

    public function store(StoreOtherIncomeExpenseRequest $request)
    {
        try {
            $this->service->store($request->validated());
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->back()->with('success', 'Entri berhasil ditambahkan.');
    }

    public function update(UpdateOtherIncomeExpenseRequest $request, OtherIncomeExpense $otherIncomeExpense)
    {
        try {
            $this->service->update($otherIncomeExpense, $request->validated());
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->back()->with('success', 'Entri berhasil diperbarui.');
    }

    public function destroy(OtherIncomeExpense $otherIncomeExpense)
    {
        try {
            $this->service->delete($otherIncomeExpense);
        } catch (ValidationException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Entri berhasil dihapus.');
    }
}
