<?php

namespace Tests\Unit\Calculations;

use App\Services\PosService;
use PHPUnit\Framework\TestCase;

class FinancialCalculationTest extends TestCase
{
    public function test_net_revenue_calculation(): void
    {
        $grossRevenue = 1500000;
        $salesDiscount = 150000;
        $netRevenue = $grossRevenue - $salesDiscount;

        $this->assertEquals(1350000, $netRevenue);
    }

    public function test_gross_profit_calculation(): void
    {
        $netRevenue = 1350000;
        $cogs = 800000;
        $grossProfit = $netRevenue - $cogs;

        $this->assertEquals(550000, $grossProfit);
    }

    public function test_operating_profit_calculation(): void
    {
        $grossProfit = 550000;
        $operatingExpenses = 200000;
        $operatingProfit = $grossProfit - $operatingExpenses;

        $this->assertEquals(350000, $operatingProfit);
    }

    public function test_net_profit_calculation(): void
    {
        $operatingProfit = 350000;
        $otherIncome = 50000;
        $otherExpenses = 20000;
        $netProfit = $operatingProfit + $otherIncome - $otherExpenses;

        $this->assertEquals(380000, $netProfit);
    }

    public function test_balance_sheet_balance_equation(): void
    {
        $totalAssets = 10000000;
        $totalLiabilities = 4000000;
        $totalEquity = 6000000;

        $diff = abs($totalAssets - ($totalLiabilities + $totalEquity));
        $this->assertLessThanOrEqual(0.01, $diff);
    }

    public function test_cart_item_percent_discount_calculation(): void
    {
        $posService = new PosService();
        
        // Harga 50,000 * 2 item = 100,000. Diskon 10% = 10,000.
        $discount = $posService->calculateItemDiscount(50000, 2, 'percent', 10);
        $this->assertEquals(10000, $discount);
    }

    public function test_cart_item_fixed_discount_calculation(): void
    {
        $posService = new PosService();

        // Harga 50,000 * 2 item. Diskon potongan Rp 5,000/item = 10,000 total.
        $discount = $posService->calculateItemDiscount(50000, 2, 'fixed', 5000);
        $this->assertEquals(10000, $discount);
    }
}
