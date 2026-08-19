<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreIncomeStatementRequest;
use App\Models\FinancialPeriod;
use App\Services\IncomeStatementService;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class IncomeStatementController extends Controller
{
    public function __construct(
        protected IncomeStatementService $incomeStatementService
    ) {}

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
        try {
            $result = $this->incomeStatementService->generate($financialPeriod);
            return response()->json($result);
        } catch (ValidationException $e) {
            $errors = $e->errors();
            $firstError = reset($errors)[0] ?? $e->getMessage();

            return response()->json([
                'error'  => 'Gagal generate laporan.',
                'reason' => $firstError,
            ], 422);
        }
    }

    public function store(StoreIncomeStatementRequest $request, FinancialPeriod $financialPeriod)
    {
        try {
            $this->incomeStatementService->store($financialPeriod, $request->validated());
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors());
        }

        return redirect()->route('admin.financial-periods.index')
            ->with('success', 'Laporan Laba Rugi berhasil disimpan.');
    }
}
