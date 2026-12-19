<?php
session_start();
error_reporting(E_ALL);
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Class: INS306404
 * Assignment: INS3064 Week 09 - Homework 09 (Robust PHP Calculator)
 * Date: 2026-12-19
 */

// Custom exception classes for specific calculator error categories
class InvalidInputException extends Exception {}
class InvalidOperatorException extends Exception {}
class DivisionByZeroException extends Exception {}

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Append a structured error record to calculator_errors.log.
 */
function logCalculatorError(string $exceptionType, string $message, string $rawA, string $op, string $rawB): void
{
    $logPath = __DIR__ . '/calculator_errors.log';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
    $input = str_replace(["\r", "\n"], ' ', "{$rawA} {$op} {$rawB}");
    $line = sprintf(
        "[%s] %s: %s | Input: \"%s\" | IP: %s%s",
        date('Y-m-d H:i:s'),
        $exceptionType,
        str_replace(["\r", "\n"], ' ', $message),
        $input,
        $ip,
        PHP_EOL
    );
    file_put_contents($logPath, $line, FILE_APPEND | LOCK_EX);
}

/**
 * Perform arithmetic calculation with strict validation and custom exceptions.
 */
function computeCalculation(string $rawA, string $operator, string $rawB): array
{
    $allowedOperators = ['+', '-', '*', '/', '%', '**'];

    if ($rawA === '' || $rawB === '' || !is_numeric($rawA) || !is_numeric($rawB)) {
        throw new InvalidInputException('Both inputs must be valid numbers. Please enter numeric values such as 10 or 3.5.');
    }

    if (!in_array($operator, $allowedOperators, true)) {
        throw new InvalidOperatorException('Unsupported operator selected. Allowed operators: +, -, *, /, %, **.');
    }

    $a = (float) $rawA;
    $b = (float) $rawB;

    if (($operator === '/' || $operator === '%') && $b == 0.0) {
        $opWord = $operator === '/' ? 'Division' : 'Modulo';
        throw new DivisionByZeroException("{$opWord} by zero is not allowed. Please enter a non-zero second number.");
    }

    switch ($operator) {
        case '+':
            $result = $a + $b;
            break;
        case '-':
            $result = $a - $b;
            break;
        case '*':
            $result = $a * $b;
            break;
        case '/':
            $result = $a / $b;
            break;
        case '%':
            $result = fmod($a, $b);
            break;
        default:
            $result = $a ** $b;
            break;
    }

    if (is_infinite($result) || is_nan($result)) {
        throw new OverflowException('The result exceeds PHP numeric limits (overflow). Please use smaller numbers.');
    }

    $formattedResult = ($operator === '/')
        ? number_format($result, 4, '.', '')
        : (floor($result) == $result ? number_format($result, 0, '.', '') : rtrim(rtrim(number_format($result, 4, '.', ''), '0'), '.'));

    $expression = "{$rawA} {$operator} {$rawB} = {$formattedResult}";

    return [
        'expression' => $expression,
        'result' => $formattedResult,
        'timestamp' => date('Y-m-d H:i:s'),
    ];
}

// Initialize session history
if (!isset($_SESSION['calc_history']) || !is_array($_SESSION['calc_history'])) {
    $_SESSION['calc_history'] = [];
}

$allowedOperators = [
    '+' => '+ (Add)',
    '-' => '- (Subtract)',
    '*' => '* (Multiply)',
    '/' => '/ (Divide)',
    '%' => '% (Modulo)',
    '**' => '** (Power)',
];

$rawNum1 = '';
$rawNum2 = '';
$operator = '+';
$statusType = '';
$statusMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['clear_history'])) {
        $_SESSION['calc_history'] = [];
        $statusType = 'warning';
        $statusMessage = 'Calculation history has been cleared.';
    } else {
        $rawNum1 = trim((string) filter_input(INPUT_POST, 'num1', FILTER_UNSAFE_RAW));
        $rawNum2 = trim((string) filter_input(INPUT_POST, 'num2', FILTER_UNSAFE_RAW));
        $operator = trim((string) filter_input(INPUT_POST, 'operator', FILTER_UNSAFE_RAW));

        try {
            $entry = computeCalculation($rawNum1, $operator, $rawNum2);
            array_unshift($_SESSION['calc_history'], $entry);
            $statusType = 'success';
            $statusMessage = $entry['expression'];
        } catch (InvalidInputException $ex) {
            logCalculatorError('InvalidInputException', $ex->getMessage(), $rawNum1, $operator, $rawNum2);
            $statusType = 'error';
            $statusMessage = $ex->getMessage();
        } catch (InvalidOperatorException $ex) {
            logCalculatorError('InvalidOperatorException', $ex->getMessage(), $rawNum1, $operator, $rawNum2);
            $statusType = 'error';
            $statusMessage = $ex->getMessage();
        } catch (DivisionByZeroException $ex) {
            logCalculatorError('DivisionByZeroException', $ex->getMessage(), $rawNum1, $operator, $rawNum2);
            $statusType = 'error';
            $statusMessage = $ex->getMessage();
        } catch (OverflowException $ex) {
            logCalculatorError('OverflowException', $ex->getMessage(), $rawNum1, $operator, $rawNum2);
            $statusType = 'error';
            $statusMessage = $ex->getMessage();
        } catch (Throwable $ex) {
            logCalculatorError(get_class($ex), $ex->getMessage(), $rawNum1, $operator, $rawNum2);
            $statusType = 'error';
            $statusMessage = 'Something went wrong while computing the result. Please check your inputs and try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Robust PHP Calculator</title>
    <style>
        body {
            font-family: "Segoe UI", system-ui, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            margin: 0;
            padding: 36px 20px;
        }
        .container {
            max-width: 720px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 14px;
            padding: 28px 32px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
        }
        h1 { margin: 0 0 6px; color: #0f4c81; }
        .subtitle { margin: 0 0 22px; color: #64748b; }
        .calc-grid {
            display: grid;
            grid-template-columns: 1fr 160px 1fr;
            gap: 12px;
            margin-bottom: 16px;
        }
        label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 0.92rem; }
        input[type="text"], select {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
        }
        .btn-row { display: flex; gap: 12px; flex-wrap: wrap; }
        button {
            border: none;
            padding: 11px 20px;
            border-radius: 8px;
            font-size: 0.98rem;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-primary { background: #0f4c81; color: #ffffff; }
        .btn-primary:hover { background: #1d6fa5; }
        .btn-secondary { background: #64748b; color: #ffffff; }
        .btn-secondary:hover { background: #475569; }
        .alert {
            margin-top: 18px;
            padding: 14px 18px;
            border-radius: 8px;
            border: 1px solid transparent;
            font-weight: 600;
        }
        .alert-success { background: #dcfce7; color: #166534; border-color: #86efac; font-size: 1.15rem; }
        .alert-error { background: #fee2e2; color: #991b1b; border-color: #fca5a5; }
        .alert-warning { background: #fef3c7; color: #92400e; border-color: #fcd34d; }
        h2 { margin: 28px 0 12px; color: #0f4c81; font-size: 1.2rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 10px 12px; text-align: left; }
        th { background: #0f4c81; color: #ffffff; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        @media (max-width: 600px) {
            .calc-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>Robust PHP Calculator</h1>
        <p class="subtitle">INS3064 &middot; Homework 09 &middot; Custom exceptions, file logging &amp; session history</p>

        <form method="post" action="calculator.php">
            <div class="calc-grid">
                <div>
                    <label for="num1">First Number</label>
                    <input type="text" id="num1" name="num1" value="<?= e($rawNum1) ?>" placeholder="e.g. 10">
                </div>
                <div>
                    <label for="operator">Operator</label>
                    <select id="operator" name="operator">
                        <?php foreach ($allowedOperators as $op => $label): ?>
                            <option value="<?= e($op) ?>" <?= $operator === $op ? 'selected' : '' ?>>
                                <?= e($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="num2">Second Number</label>
                    <input type="text" id="num2" name="num2" value="<?= e($rawNum2) ?>" placeholder="e.g. 3">
                </div>
            </div>
            <div class="btn-row">
                <button type="submit" name="calculate" value="1" class="btn-primary">Calculate</button>
                <button type="submit" name="clear_history" value="1" class="btn-secondary">Clear History</button>
            </div>
        </form>

        <?php if ($statusMessage !== ''): ?>
            <div class="alert alert-<?= e($statusType) ?>">
                <?= e($statusMessage) ?>
            </div>
        <?php endif; ?>

        <h2>Calculation History</h2>
        <?php if (empty($_SESSION['calc_history'])): ?>
            <p style="color: #64748b;">No calculations recorded in this session yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Expression</th>
                        <th>Result</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['calc_history'] as $item): ?>
                        <tr>
                            <td><?= e($item['expression']) ?></td>
                            <td><strong><?= e($item['result']) ?></strong></td>
                            <td><?= e($item['timestamp']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>
