<?php

namespace Tests\Unit;

use App\Services\CashFlowStatementService;
use PHPUnit\Framework\TestCase;

class CashFlowStatementServiceTest extends TestCase
{
    public function test_service_instantiation(): void
    {
        $service = new CashFlowStatementService();
        $this->assertInstanceOf(CashFlowStatementService::class, $service);
    }

    public function test_service_has_expected_methods(): void
    {
        $service = new CashFlowStatementService();
        $this->assertTrue(method_exists($service, 'getShowData'));
        $this->assertTrue(method_exists($service, 'store'));
    }
}
