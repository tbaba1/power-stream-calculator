<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use PowerStream\SolarSizingCalculator;

$calculator = new SolarSizingCalculator();

$loads = [
    ['name' => 'LED Lights', 'watts' => 10.0, 'hours' => 8.0, 'quantity' => 5],
    ['name' => 'TV', 'watts' => 80.0, 'hours' => 6.0, 'quantity' => 1],
    ['name' => 'Refrigerator', 'watts' => 150.0, 'hours' => 24.0, 'quantity' => 1],
    ['name' => 'Phone Charger', 'watts' => 5.0, 'hours' => 4.0, 'quantity' => 3],
];

$result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedLoads = [];
    if (isset($_POST['load_name'])) {
        for ($i = 0; $i < count($_POST['load_name']); $i++) {
            if (!empty($_POST['load_name'][$i])) {
                $postedLoads[] = [
                    'name' => (string) $_POST['load_name'][$i],
                    'watts' => (float) ($_POST['load_watts'][$i] ?? 0),
                    'hours' => (float) ($_POST['load_hours'][$i] ?? 0),
                    'quantity' => (int) ($_POST['load_qty'][$i] ?? 1),
                ];
            }
        }
    }
    if (!empty($postedLoads)) {
        $loads = $postedLoads;
    }
    $systemVoltage = (float) ($_POST['system_voltage'] ?? 24);
    $result = $calculator->fullSizing($loads, $systemVoltage);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Power Stream Calculator</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, sans-serif; background: #0f172a; color: #e2e8f0; min-height: 100vh; }
        .container { max-width: 800px; margin: 0 auto; padding: 2rem; }
        h1 { font-size: 1.75rem; margin-bottom: 1.5rem; color: #38bdf8; }
        h2 { font-size: 1.25rem; margin-bottom: 1rem; color: #94a3b8; }
        form { background: #1e293b; padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; }
        .load-row { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 0.5rem; margin-bottom: 0.5rem; }
        .load-row label { font-size: 0.75rem; color: #64748b; }
        input { background: #0f172a; border: 1px solid #334155; color: #e2e8f0; padding: 0.5rem; border-radius: 6px; font-size: 0.9rem; }
        input:focus { outline: none; border-color: #38bdf8; }
        .actions { margin-top: 1rem; display: flex; gap: 0.75rem; align-items: center; }
        button { background: #2563eb; color: white; border: none; padding: 0.6rem 1.5rem; border-radius: 8px; cursor: pointer; font-size: 0.9rem; }
        button:hover { background: #1d4ed8; }
        select { background: #0f172a; border: 1px solid #334155; color: #e2e8f0; padding: 0.5rem; border-radius: 6px; }
        .results { background: #1e293b; padding: 1.5rem; border-radius: 12px; }
        .result-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .result-card { background: #0f172a; padding: 1rem; border-radius: 8px; border-left: 3px solid #38bdf8; }
        .result-card .value { font-size: 1.5rem; font-weight: 700; color: #38bdf8; }
        .result-card .label { font-size: 0.85rem; color: #94a3b8; margin-top: 0.25rem; }
    </style>
</head>
<body>
    <div class="container">
        <h1>&#9889; Power Stream Calculator</h1>
        <form method="POST">
            <h2>Load Schedule</h2>
            <div class="load-row">
                <label>Appliance</label><label>Watts</label><label>Hours/Day</label><label>Qty</label>
            </div>
            <?php foreach ($loads as $load): ?>
            <div class="load-row">
                <input type="text" name="load_name[]" value="<?= htmlspecialchars($load['name']) ?>">
                <input type="number" step="0.1" name="load_watts[]" value="<?= $load['watts'] ?>">
                <input type="number" step="0.1" name="load_hours[]" value="<?= $load['hours'] ?>">
                <input type="number" name="load_qty[]" value="<?= $load['quantity'] ?>">
            </div>
            <?php endforeach; ?>
            <div class="actions">
                <label style="color:#94a3b8">System Voltage:</label>
                <select name="system_voltage">
                    <option value="12">12V</option>
                    <option value="24" selected>24V</option>
                    <option value="48">48V</option>
                </select>
                <button type="submit">Calculate Sizing</button>
            </div>
        </form>

        <?php if ($result): ?>
        <div class="results">
            <h2>System Sizing Results</h2>
            <div class="result-grid">
                <div class="result-card">
                    <div class="value"><?= number_format($result['daily_load_wh'], 1) ?> Wh</div>
                    <div class="label">Daily Energy Consumption</div>
                </div>
                <div class="result-card">
                    <div class="value"><?= number_format($result['peak_load_w'], 0) ?> W</div>
                    <div class="label">Peak Load</div>
                </div>
                <div class="result-card">
                    <div class="value"><?= number_format($result['battery_ah'], 1) ?> Ah</div>
                    <div class="label">Battery Capacity Required</div>
                </div>
                <div class="result-card">
                    <div class="value"><?= number_format($result['inverter_w'], 0) ?> W</div>
                    <div class="label">Inverter Size</div>
                </div>
                <div class="result-card">
                    <div class="value"><?= number_format($result['solar_panel_w'], 0) ?> W</div>
                    <div class="label">Solar Panel Capacity</div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
