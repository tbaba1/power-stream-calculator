<?php

declare(strict_types=1);

namespace PowerStream\Tests;

use PHPUnit\Framework\TestCase;
use PowerStream\SolarSizingCalculator;

class SolarSizingCalculatorTest extends TestCase
{
    private SolarSizingCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new SolarSizingCalculator(
            batteryEfficiency: 0.85,
            inverterEfficiency: 0.90,
            peakSunHours: 5.0,
        );
    }

    public function testTotalDailyLoad(): void
    {
        $loads = [
            ['name' => 'Light', 'watts' => 10.0, 'hours' => 8.0, 'quantity' => 5],
            ['name' => 'TV', 'watts' => 80.0, 'hours' => 6.0, 'quantity' => 1],
        ];

        $result = $this->calculator->totalDailyLoad($loads);
        $this->assertEqualsWithDelta(880.0, $result, 0.01);
    }

    public function testBatteryCapacityAh(): void
    {
        $result = $this->calculator->batteryCapacityAh(4140.0, 24.0);
        $this->assertEqualsWithDelta(405.88, $result, 0.01);
    }

    public function testInverterSizeWatts(): void
    {
        $result = $this->calculator->inverterSizeWatts(750.0);
        $this->assertEqualsWithDelta(1041.67, $result, 0.01);
    }

    public function testSolarPanelWatts(): void
    {
        $result = $this->calculator->solarPanelWatts(4140.0);
        $this->assertEqualsWithDelta(1082.35, $result, 0.01);
    }

    public function testFullSizing(): void
    {
        $loads = [
            ['name' => 'LED Lights', 'watts' => 10.0, 'hours' => 8.0, 'quantity' => 5],
            ['name' => 'TV', 'watts' => 80.0, 'hours' => 6.0, 'quantity' => 1],
            ['name' => 'Refrigerator', 'watts' => 150.0, 'hours' => 24.0, 'quantity' => 1],
            ['name' => 'Phone Charger', 'watts' => 5.0, 'hours' => 4.0, 'quantity' => 3],
        ];

        $result = $this->calculator->fullSizing($loads, 24.0);

        $this->assertArrayHasKey('daily_load_wh', $result);
        $this->assertArrayHasKey('peak_load_w', $result);
        $this->assertArrayHasKey('battery_ah', $result);
        $this->assertArrayHasKey('inverter_w', $result);
        $this->assertArrayHasKey('solar_panel_w', $result);

        $this->assertEqualsWithDelta(4540.0, $result['daily_load_wh'], 0.01);
        $this->assertGreaterThan(0, $result['battery_ah']);
        $this->assertGreaterThan(0, $result['inverter_w']);
        $this->assertGreaterThan(0, $result['solar_panel_w']);
    }
}
