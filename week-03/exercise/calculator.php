<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 03 - Exercise B (Calculator Form)
 * Date: 2026-12-19
 */

function escapeHtml($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Format numeric values cleanly without unnecessary trailing zeros.
 */
function formatNumber(float $value): string
{
    if (floor($value) == $value) {
        return number_format($value, 0, '.', '');
    }
    return rtrim(rtrim(number_format($value, 4, '.', ''), '0'), '.');
}

$operations = [
    '+' => '+',
    '-' => '−',
    '*' => '×',
    '/' => '÷',
];

$rawNum1 = '';
$rawNum2 = '';
$operator = '+';
$error = '';
$equation = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawNum1 = trim((string) ($_POST['num1'] ?? ''));
    $rawNum2 = trim((string) ($_POST['num2'] ?? ''));
    $operator = (string) ($_POST['operator'] ?? '+');

    if ($rawNum1 === '' || $rawNum2 === '' || !is_numeric($rawNum1) || !is_numeric($rawNum2)) {
        $error = 'Both inputs must be valid numeric values.';
    } elseif (!array_key_exists($operator, $operations)) {
        $error = 'Please choose a valid operation.';
    } else {
        $num1 = (float) $rawNum1;
        $num2 = (float) $rawNum2;

        if ($operator === '/' && $num2 == 0.0) {
            $error = 'Division by zero is not allowed.';
        } else {
            switch ($operator) {
                case '+':
                    $result = $num1 + $num2;
                    break;
                case '-':
                    $result = $num1 - $num2;
                    break;
                case '*':
                    $result = $num1 * $num2;
                    break;
                default:
                    $result = $num1 / $num2;
                    break;
            }
            $symbol = $operations[$operator];
            $equation = formatNumber($num1) . " {$symbol} " . formatNumber($num2) . ' = ' . formatNumber($result);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator Form</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
            margin: 0;
            padding: 36px 20px;
        }
        .card {
            max-width: 500px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 28px 32px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        h1 { margin-top: 0; color: #0f4c81; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; }
        input[type="text"], select {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
        }
        button {
            background: #0f4c81;
            color: #ffffff;
            border: none;
            padding: 11px 22px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
        }
        button:hover { background: #1d6fa5; }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
            border-radius: 8px;
            padding: 12px 16px;
            margin-top: 18px;
        }
        .alert-result {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            border-radius: 8px;
            padding: 14px 18px;
            margin-top: 18px;
            font-size: 1.25rem;
            font-weight: 700;
            text-align: center;
        }
    </style>
</head>
<body>
    <main class="card">
        <h1>PHP Calculator</h1>
        <form method="post" action="<?= escapeHtml($_SERVER['PHP_SELF'] ?? 'calculator.php') ?>">
            <div class="form-group">
                <label for="num1">Number 1</label>
                <input type="text" id="num1" name="num1" value="<?= escapeHtml($rawNum1) ?>" placeholder="e.g. 15">
            </div>
            <div class="form-group">
                <label for="operator">Operation</label>
                <select id="operator" name="operator">
                    <?php foreach ($operations as $value => $symbol): ?>
                        <option value="<?= escapeHtml($value) ?>" <?= $operator === $value ? 'selected' : '' ?>>
                            <?= escapeHtml($symbol) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="num2">Number 2</label>
                <input type="text" id="num2" name="num2" value="<?= escapeHtml($rawNum2) ?>" placeholder="e.g. 7">
            </div>
            <button type="submit">Calculate</button>
        </form>

        <?php if ($error !== ''): ?>
            <div class="alert-error"><?= escapeHtml($error) ?></div>
        <?php endif; ?>

        <?php if ($equation !== ''): ?>
            <div class="alert-result"><?= escapeHtml($equation) ?></div>
        <?php endif; ?>
    </main>
</body>
</html>
