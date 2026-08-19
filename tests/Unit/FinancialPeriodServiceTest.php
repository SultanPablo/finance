<?php

namespace Tests\Unit;

use App\Models\FinancialPeriod;
use App\Services\FinancialPeriodService;
use Mockery;
use PHPUnit\Framework\TestCase;

class FinancialPeriodServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_service_instantiation(): void
    {
        $service = new FinancialPeriodService();
        $this->assertInstanceOf(FinancialPeriodService::class, $service);
    }

    public function test_overlap_validation_method_exists(): void
    {
        $service = new FinancialPeriodService();
        $this->assertTrue(method_exists($service, 'validateNoOverlap'));
        $this->assertTrue(method_exists($service, 'createPeriod'));
        $this->assertTrue(method_exists($service, 'updatePeriod'));
        $this->assertTrue(method_exists($service, 'deletePeriod'));
        $this->assertTrue(method_exists($service, 'finalizePeriod'));
    }
}
