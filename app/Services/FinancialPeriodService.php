<?php

namespace App\Services;

use App\Models\FinancialPeriod;
use Illuminate\Validation\ValidationException;

class FinancialPeriodService
{
    public function getAllPeriods()
    {
        return FinancialPeriod::with(['incomeStatement', 'cashFlowStatement', 'balanceSheet'])
            ->latest()
            ->get()
            ->map(function ($p) {
                return array_merge($p->toArray(), ['progress' => $p->progress()]);
            });
    }

    public function createPeriod(array $data, int $userId): FinancialPeriod
    {
        $this->validateNoOverlap($data['period_start'], $data['period_end']);

        return FinancialPeriod::create([
            'period_start' => $data['period_start'],
            'period_end'   => $data['period_end'],
            'status'       => 'draft',
            'created_by'   => $userId,
        ]);
    }

    public function updatePeriod(FinancialPeriod $financialPeriod, array $data): FinancialPeriod
    {
        if ($financialPeriod->isFinal()) {
            throw ValidationException::withMessages([
                'status' => 'Periode sudah final dan tidak bisa diedit.',
            ]);
        }

        $this->validateNoOverlap($data['period_start'], $data['period_end'], $financialPeriod->id);

        $financialPeriod->update([
            'period_start' => $data['period_start'],
            'period_end'   => $data['period_end'],
        ]);

        return $financialPeriod;
    }

    public function deletePeriod(FinancialPeriod $financialPeriod): void
    {
        if ($financialPeriod->isFinal()) {
            throw ValidationException::withMessages([
                'status' => 'Periode sudah final dan tidak bisa dihapus.',
            ]);
        }

        $financialPeriod->delete();
    }

    public function finalizePeriod(FinancialPeriod $financialPeriod): FinancialPeriod
    {
        if ($financialPeriod->isFinal()) {
            throw ValidationException::withMessages([
                'status' => 'Periode sudah final.',
            ]);
        }

        $progress = $financialPeriod->progress();
        if (!$progress['income_statement'] || !$progress['cash_flow'] || !$progress['balance_sheet']) {
            throw ValidationException::withMessages([
                'progress' => 'Semua laporan harus diselesaikan sebelum finalisasi.',
            ]);
        }

        $financialPeriod->update([
            'status'       => 'final',
            'finalized_at' => now(),
        ]);

        return $financialPeriod;
    }

    public function validateNoOverlap(string $start, string $end, ?int $excludeId = null): void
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
            throw ValidationException::withMessages([
                'period_start' => 'Rentang tanggal tumpang tindih dengan periode yang sudah ada.',
            ]);
        }
    }
}
