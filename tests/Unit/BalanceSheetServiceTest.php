<?php

namespace Tests\Unit;

use App\Services\BalanceSheetService;
use PHPUnit\Framework\TestCase;

class BalanceSheetServiceTest extends TestCase
{
    public function test_service_instantiation(): void
    {
        $service = new BalanceSheetService();
        $this->assertInstanceOf(BalanceSheetService::class, $service);
    }

    public function test_service_has_expected_methods(): void
    {
        $service = new BalanceSheetService();
        $this->assertTrue(method_exists($service, 'getShowData'));
        $this->assertTrue(method_exists($service, 'store'));
    }
}
