<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 02 - Exercise B (Multiplication Table)
 * Date: 2026-12-19
 */

$max = 9;

/**
 * Determine whether an integer is a perfect square.
 */
function isPerfectSquare(int $number): bool
{
    $root = (int) round(sqrt($number));
    return ($root * $root) === $number;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multiplication Table (2 to 9)</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
            margin: 0;
            padding: 32px 16px;
        }
        .wrapper {
            max-width: 1120px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 24px 28px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
            overflow-x: auto;
        }
        h1 {
            margin-top: 0;
            color: #0f4c81;
        }
        .legend {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 16px;
            font-size: 0.9rem;
        }
        .legend span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .swatch {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            border: 1px solid #94a3b8;
            display: inline-block;
        }
        .swatch-ten { background: #fef3c7; }
        .swatch-square { background: #dcfce7; }
        .swatch-both { background: #e0e7ff; }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
        }
        th, td {
            border: 1px solid #cbd5e1;
            padding: 10px 8px;
            text-align: center;
            font-size: 0.92rem;
            white-space: nowrap;
        }
        thead th {
            background: #0f4c81;
            color: #ffffff;
        }
        tbody tr:nth-child(even) td {
            background: #f8fafc;
        }
        td.mult-ten {
            background: #fef3c7 !important;
            color: #92400e;
            font-weight: 600;
        }
        td.perfect-square {
            background: #dcfce7 !important;
            color: #166534;
            font-weight: 600;
        }
        td.both-special {
            background: #e0e7ff !important;
            color: #3730a3;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <main class="wrapper">
        <h1>Multiplication Table (2 to <?= $max ?>)</h1>
        <div class="legend">
            <span><i class="swatch swatch-ten"></i> Multiple of 10</span>
            <span><i class="swatch swatch-square"></i> Perfect square</span>
            <span><i class="swatch swatch-both"></i> Both</span>
        </div>
        <table>
            <thead>
                <tr>
                    <?php for ($col = 2; $col <= $max; $col++): ?>
                        <th>&times; <?= $col ?></th>
                    <?php endfor; ?>
                </tr>
            </thead>
            <tbody>
                <?php for ($row = 1; $row <= 10; $row++): ?>
                    <tr>
                        <?php for ($col = 2; $col <= $max; $col++): ?>
                            <?php
                            $product = $col * $row;
                            $isTen = ($product % 10 === 0);
                            $isSquare = isPerfectSquare($product);
                            $cellClass = '';
                            if ($isTen && $isSquare) {
                                $cellClass = 'both-special';
                            } elseif ($isTen) {
                                $cellClass = 'mult-ten';
                            } elseif ($isSquare) {
                                $cellClass = 'perfect-square';
                            }
                            ?>
                            <td class="<?= $cellClass ?>">
                                <?= $col . ' &times; ' . $row . ' = ' . $product ?>
                            </td>
                        <?php endfor; ?>
                    </tr>
                <?php endfor; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
