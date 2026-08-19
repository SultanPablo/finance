<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreBalanceSheetRequest;
use App\Models\FinancialPeriod;
use App\Services\BalanceSheetService;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class BalanceSheetController extends Controller
{
    public function __construct(
        protected BalanceSheetService $balanceSheetService
    ) {}

    public function show(FinancialPeriod $financialPeriod)
    {
        try {
            $data = $this->balanceSheetService->getShowData($financialPeriod);
            return Inertia::render('Admin/BalanceSheets/Show', $data);
        } catch (ValidationException $e) {
            $errors = $e->errors();
            $message = reset($errors)[0] ?? $e->getMessage();
            abort(422, $message);
        }
    }

    public function store(StoreBalanceSheetRequest $request, FinancialPeriod $financialPeriod)
    {
        try {
            $this->balanceSheetService->store($financialPeriod, $request->validated());
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return redirect()->route('admin.financial-periods.index')
            ->with('success', 'Neraca berhasil disimpan.');
    }
}
