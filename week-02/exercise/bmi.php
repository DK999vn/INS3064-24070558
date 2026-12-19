<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 02 - Exercise A (BMI Calculator)
 * Date: 2026-12-19
 */

/**
 * Calculate BMI rounded to 2 decimal places.
 */
function calculateBmi(float $weightKg, float $heightM): float
{
    if ($heightM <= 0) {
        return 0.0;
    }
    return round($weightKg / ($heightM * $heightM), 2);
}

/**
 * Classify a BMI value using standard WHO categories.
 */
function classifyBmi(float $bmi): string
{
    if ($bmi < 18.5) {
        return 'Underweight';
    } elseif ($bmi < 25.0) {
        return 'Normal weight';
    } elseif ($bmi < 30.0) {
        return 'Overweight';
    } else {
        return 'Obese';
    }
}

/**
 * Map a BMI category to a CSS badge class.
 */
function getBmiClass(string $category): string
{
    return match ($category) {
        'Underweight' => 'cat-underweight',
        'Normal weight' => 'cat-normal',
        'Overweight' => 'cat-overweight',
        default => 'cat-obese',
    };
}

// Primary single calculation
$height = 1.72; // meters
$weight = 66.5; // kilograms
$bmi = calculateBmi($weight, $height);
$category = classifyBmi($bmi);

// Bonus: multiple test cases covering all four categories
$testCases = [
    ['label' => 'Case 1', 'height' => 1.75, 'weight' => 52.0],
    ['label' => 'Case 2', 'height' => 1.72, 'weight' => 66.5],
    ['label' => 'Case 3', 'height' => 1.70, 'weight' => 79.0],
    ['label' => 'Case 4', 'height' => 1.65, 'weight' => 88.0],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
            margin: 0;
            padding: 36px 20px;
        }
        .container {
            max-width: 720px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 28px 32px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        h1, h2 {
            color: #0f4c81;
            margin-top: 0;
        }
        h2 {
            margin-top: 28px;
            font-size: 1.2rem;
        }
        .result-box {
            background: #eff6ff;
            border-left: 5px solid #2563eb;
            border-radius: 8px;
            padding: 16px 20px;
            line-height: 1.7;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 10px 12px;
            text-align: center;
        }
        th {
            background: #0f4c81;
            color: #ffffff;
        }
        tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .cat-underweight { background: #e0f2fe; color: #0369a1; }
        .cat-normal { background: #dcfce7; color: #166534; }
        .cat-overweight { background: #fef3c7; color: #92400e; }
        .cat-obese { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <main class="container">
        <h1>BMI Calculator</h1>
        <section class="result-box">
            <strong>Height:</strong> <?= number_format($height, 2) ?> m<br>
            <strong>Weight:</strong> <?= number_format($weight, 1) ?> kg<br>
            <strong>Calculated BMI:</strong> <?= number_format($bmi, 2) ?><br>
            <strong>Category:</strong>
            <span class="badge <?= getBmiClass($category) ?>"><?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?></span>
        </section>

        <h2>Additional Test Cases</h2>
        <table>
            <thead>
                <tr>
                    <th>Test Case</th>
                    <th>Height (m)</th>
                    <th>Weight (kg)</th>
                    <th>BMI</th>
                    <th>Category</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($testCases as $case): ?>
                    <?php
                    $caseBmi = calculateBmi($case['weight'], $case['height']);
                    $caseCategory = classifyBmi($caseBmi);
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($case['label'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= number_format($case['height'], 2) ?></td>
                        <td><?= number_format($case['weight'], 1) ?></td>
                        <td><strong><?= number_format($caseBmi, 2) ?></strong></td>
                        <td>
                            <span class="badge <?= getBmiClass($caseCategory) ?>">
                                <?= htmlspecialchars($caseCategory, ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
