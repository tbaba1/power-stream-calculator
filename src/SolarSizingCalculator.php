<?php

declare(strict_types=1);

namespace PowerStream;

class SolarSizingCalculator
{
    private float $batteryEfficiency;
    private float $inverterEfficiency;
    private float $peakSunHours;

    public function __construct(
        float $batteryEfficiency = 0.85,
        float $inverterEfficiency = 0.90,
        float $peakSunHours = 5.0,
    ) {
        $this->batteryEfficiency = $batteryEfficiency;
        $this->inverterEfficiency = $inverterEfficiency;
        $this->peakSunHours = $peakSunHours;
    }

    /**
     * @param array<array{name: string, watts: float, hours: float, quantity: int}> $loads
     */
    public function totalDailyLoad(array $loads): float
    {
        $total = 0.0;
        foreach ($loads as $load) {
            $total += $load['watts'] * $load['hours'] * $load['quantity'];
        }
        return $total;
    }

    public function batteryCapacityAh(float $dailyLoadWh, float $systemVoltage, float $depthOfDischarge = 0.50, int $autonomyDays = 1): float
    {
        return ($dailyLoadWh * $autonomyDays) / ($systemVoltage * $depthOfDischarge * $this->batteryEfficiency);
    }

    public function inverterSizeWatts(float $peakLoadWatts, float $safetyMargin = 1.25): float
    {
        return $peakLoadWatts * $safetyMargin / $this->inverterEfficiency;
    }

    public function solarPanelWatts(float $dailyLoadWh): float
    {
        return $dailyLoadWh / ($this->peakSunHours * $this->inverterEfficiency * $this->batteryEfficiency);
    }

    /**
     * @param array<array{name: string, watts: float, hours: float, quantity: int}> $loads
     * @return array{daily_load_wh: float, peak_load_w: float, battery_ah: float, inverter_w: float, solar_panel_w: float}
     */
    public function fullSizing(array $loads, float $systemVoltage = 24.0): array
    {
        $dailyLoadWh = $this->totalDailyLoad($loads);
        $peakLoadW = array_reduce($loads, fn (float $carry, array $l) => max($carry, $l['watts'] * $l['quantity']), 0.0);

        return [
            'daily_load_wh' => round($dailyLoadWh, 2),
            'peak_load_w' => round($peakLoadW, 2),
            'battery_ah' => round($this->batteryCapacityAh($dailyLoadWh, $systemVoltage), 2),
            'inverter_w' => round($this->inverterSizeWatts($peakLoadW), 2),
            'solar_panel_w' => round($this->solarPanelWatts($dailyLoadWh), 2),
        ];
    }
}
