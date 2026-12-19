<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 02 - Exercise C (Prime Numbers)
 * Date: 2026-12-19
 */

/**
 * Check whether an integer is a prime number.
 */
function isPrime(int $n): bool
{
    if ($n < 2) {
        return false;
    }
    $limit = (int) floor(sqrt($n));
    for ($divisor = 2; $divisor <= $limit; $divisor++) {
        if ($n % $divisor === 0) {
            return false;
        }
    }
    return true;
}

// Collect all prime numbers from 1 to 100
$primes = [];
for ($num = 1; $num <= 100; $num++) {
    if (isPrime($num)) {
        $primes[] = $num;
    }
}

// Identify twin primes (prime pairs differing by 2)
$twinPrimes = [];
foreach ($primes as $prime) {
    if (isPrime($prime - 2) || isPrime($prime + 2)) {
        $twinPrimes[$prime] = true;
    }
}

$totalPrimes = count($primes);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prime Numbers (1 to 100)</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
            margin: 0;
            padding: 36px 20px;
        }
        .card {
            max-width: 620px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 28px 32px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        h1 {
            margin-top: 0;
            color: #0f4c81;
        }
        .summary {
            margin-bottom: 18px;
            font-size: 1rem;
            color: #475569;
        }
        .prime-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
        }
        .prime-cell {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e3a8a;
            border-radius: 8px;
            padding: 14px 8px;
            text-align: center;
            font-weight: 700;
            font-size: 1.1rem;
        }
        .prime-cell.twin {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #b91c1c;
        }
        .note {
            margin-top: 18px;
            font-size: 0.9rem;
            color: #475569;
        }
        .twin-dot {
            display: inline-block;
            width: 12px;
            height: 12px;
            background: #fee2e2;
            border: 1px solid #fca5a5;
            border-radius: 3px;
            vertical-align: middle;
            margin-right: 4px;
        }
    </style>
</head>
<body>
    <main class="card">
        <h1>Prime Numbers (1–100)</h1>
        <p class="summary">Total prime numbers found: <strong><?= $totalPrimes ?></strong></p>

        <section class="prime-grid">
            <?php foreach ($primes as $prime): ?>
                <?php $isTwin = isset($twinPrimes[$prime]); ?>
                <div class="prime-cell<?= $isTwin ? ' twin' : '' ?>"
                     title="<?= $isTwin ? 'Twin prime' : 'Prime number' ?>">
                    <?= $prime ?>
                </div>
            <?php endforeach; ?>
        </section>

        <p class="note">
            <span class="twin-dot"></span>Highlighted in red: twin primes (pairs of primes differing by 2, such as 3 &amp; 5 or 11 &amp; 13).
        </p>
    </main>
</body>
</html>
