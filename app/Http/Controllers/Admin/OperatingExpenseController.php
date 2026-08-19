<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreOperatingExpenseRequest;
use App\Http\Requests\Admin\UpdateOperatingExpenseRequest;
use App\Models\OperatingExpense;
use App\Services\OperatingExpenseService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class OperatingExpenseController extends Controller
{
    public function __construct(
        protected OperatingExpenseService $expenseService
    ) {}

    public function index(Request $request)
    {
        $data = $this->expenseService->getIndexData($request->period_id ? (int) $request->period_id : null);
        return Inertia::render('Admin/OperatingExpenses/Index', $data);
    }

    public function store(StoreOperatingExpenseRequest $request)
    {
        try {
            $this->expenseService->store($request->validated());
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->back()->with('success', 'Biaya berhasil ditambahkan.');
    }

    public function update(UpdateOperatingExpenseRequest $request, OperatingExpense $operatingExpense)
    {
        try {
            $this->expenseService->update($operatingExpense, $request->validated());
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->back()->with('success', 'Biaya berhasil diperbarui.');
    }

    public function destroy(OperatingExpense $operatingExpense)
    {
        try {
            $this->expenseService->delete($operatingExpense);
        } catch (ValidationException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Biaya berhasil dihapus.');
    }
}
