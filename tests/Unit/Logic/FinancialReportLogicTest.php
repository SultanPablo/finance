<?php

namespace Tests\Unit\Logic;

use App\Models\FinancialPeriod;
use PHPUnit\Framework\TestCase;

class FinancialReportLogicTest extends TestCase
{
    public function test_period_final_status_helper(): void
    {
        $period = new FinancialPeriod(['status' => 'final']);
        $this->assertTrue($period->isFinal());

        $draftPeriod = new FinancialPeriod(['status' => 'draft']);
        $this->assertFalse($draftPeriod->isFinal());
    }

    public function test_financial_period_has_expected_relations_defined(): void
    {
        $period = new FinancialPeriod();

        $this->assertTrue(method_exists($period, 'incomeStatement'));
        $this->assertTrue(method_exists($period, 'cashFlowStatement'));
        $this->assertTrue(method_exists($period, 'balanceSheet'));
        $this->assertTrue(method_exists($period, 'operatingExpenses'));
        $this->assertTrue(method_exists($period, 'otherIncomeExpenses'));
    }
}
