<?php

namespace Tests\Feature;

use App\Domain\CarbonBudget;
use Tests\TestCase;

class CarbonBudgetTest extends TestCase
{
    public function test_status_budget(): void
    {
        $this->assertSame('aman', (new CarbonBudget(100, 10))->getStatus());
        $this->assertSame('waspada', (new CarbonBudget(100, 85))->getStatus());
        $this->assertSame('melebihi', (new CarbonBudget(100, 120))->getStatus());
    }
}