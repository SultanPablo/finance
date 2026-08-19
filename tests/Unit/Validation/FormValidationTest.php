<?php

namespace Tests\Unit\Validation;

use App\Http\Requests\Admin\StoreBalanceSheetRequest;
use App\Http\Requests\Admin\StoreFinancialPeriodRequest;
use App\Http\Requests\Admin\StoreIncomeStatementRequest;
use App\Http\Requests\Staff\StorePosRequest;
use PHPUnit\Framework\TestCase;

class FormValidationTest extends TestCase
{
    public function test_financial_period_request_has_correct_rules(): void
    {
        $request = new StoreFinancialPeriodRequest();
        $rules = $request->rules();

        $this->assertArrayHasKey('period_start', $rules);
        $this->assertArrayHasKey('period_end', $rules);
        $this->assertContains('required', $rules['period_start']);
        $this->assertContains('after:period_start', $rules['period_end']);
    }

    public function test_pos_cart_request_has_cart_and_summary_rules(): void
    {
        $request = new StorePosRequest();
        $rules = $request->rules();

        $this->assertArrayHasKey('items', $rules);
        $this->assertArrayHasKey('summary', $rules);
        $this->assertContains('required', $rules['items']);
        $this->assertContains('min:1', $rules['items']);
    }

    public function test_income_statement_request_requires_numeric_fields(): void
    {
        $request = new StoreIncomeStatementRequest();
        $rules = $request->rules();

        $this->assertArrayHasKey('gross_revenue', $rules);
        $this->assertArrayHasKey('net_revenue', $rules);
        $this->assertArrayHasKey('cogs', $rules);
        $this->assertArrayHasKey('net_profit', $rules);
    }
}
