<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFinancialPeriodRequest;
use App\Http\Requests\Admin\UpdateFinancialPeriodRequest;
use App\Models\FinancialPeriod;
use App\Services\FinancialPeriodService;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class FinancialPeriodController extends Controller
{
    public function __construct(
        protected FinancialPeriodService $periodService
    ) {}

    public function index()
    {
        $periods = $this->periodService->getAllPeriods();

        return Inertia::render('Admin/FinancialPeriods/Index', [
            'periods' => $periods,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/FinancialPeriods/Form');
    }

    public function store(StoreFinancialPeriodRequest $request)
    {
        try {
            $this->periodService->createPeriod($request->validated(), auth()->id());
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors());
        }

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

    public function update(UpdateFinancialPeriodRequest $request, FinancialPeriod $financialPeriod)
    {
        try {
            $this->periodService->updatePeriod($financialPeriod, $request->validated());
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors());
        }

        return redirect()->route('admin.financial-periods.index')
            ->with('success', 'Periode berhasil diperbarui.');
    }

    public function destroy(FinancialPeriod $financialPeriod)
    {
        try {
            $this->periodService->deletePeriod($financialPeriod);
        } catch (ValidationException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Periode berhasil dihapus.');
    }

    public function finalize(FinancialPeriod $financialPeriod)
    {
        try {
            $this->periodService->finalizePeriod($financialPeriod);
        } catch (ValidationException $e) {
            $errors = $e->errors();
            $message = reset($errors)[0] ?? $e->getMessage();
            return redirect()->back()->with('error', $message);
        }

        return redirect()->back()->with('success', 'Periode berhasil difinalisasi.');
    }
}
