<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCashFlowStatementRequest;
use App\Models\FinancialPeriod;
use App\Services\CashFlowStatementService;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class CashFlowStatementController extends Controller
{
    public function __construct(
        protected CashFlowStatementService $cashFlowStatementService
    ) {}

    public function show(FinancialPeriod $financialPeriod)
    {
        try {
            $data = $this->cashFlowStatementService->getShowData($financialPeriod);
            return Inertia::render('Admin/CashFlowStatements/Show', $data);
        } catch (ValidationException $e) {
            $errors = $e->errors();
            $message = reset($errors)[0] ?? $e->getMessage();
            abort(422, $message);
        }
    }

    public function store(StoreCashFlowStatementRequest $request, FinancialPeriod $financialPeriod)
    {
        try {
            $this->cashFlowStatementService->store($financialPeriod, $request->validated());
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->route('admin.financial-periods.index')
            ->with('success', 'Laporan Arus Kas berhasil disimpan.');
    }
}
