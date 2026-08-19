<?php

namespace Tests\Unit;

use App\Services\IncomeStatementService;
use PHPUnit\Framework\TestCase;

class IncomeStatementServiceTest extends TestCase
{
    public function test_service_instantiation(): void
    {
        $service = new IncomeStatementService();
        $this->assertInstanceOf(IncomeStatementService::class, $service);
    }

    public function test_service_has_expected_methods(): void
    {
        $service = new IncomeStatementService();
        $this->assertTrue(method_exists($service, 'generate'));
        $this->assertTrue(method_exists($service, 'store'));
    }
}
