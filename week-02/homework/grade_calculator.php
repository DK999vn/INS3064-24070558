<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Class: INS306404
 * Assignment: INS3064 Week 02 - Homework 02 (Student Grade Calculator)
 * Date: 2026-12-19
 */

// Sample student dataset (includes edge cases: all 100s, all 0s, single 0, identical scores, boundary 90.0)
$students = [
    ['name' => 'Nguyen Minh Anh', 'scores' => [100, 100, 100, 100]], // Edge case: perfect 100s -> A
    ['name' => 'Tran Quoc Bao', 'scores' => [88, 92, 90, 90]],       // Edge case: exact 90.0 -> A
    ['name' => 'Le Thu Ha', 'scores' => [82, 85, 79, 86]],           // Standard B
    ['name' => 'Pham Gia Huy', 'scores' => [75, 75, 75, 75]],        // Edge case: identical scores -> C
    ['name' => 'Hoang Khanh Linh', 'scores' => [80, 0, 84, 76]],     // Edge case: single 0 mixed in -> D
    ['name' => 'Doan Duc Manh', 'scores' => [64, 58, 62, 60]],       // Standard D
    ['name' => 'Vo Thanh Nam', 'scores' => [0, 0, 0, 0]],            // Edge case: all 0s -> F
];

/**
 * Compute the arithmetic average of an indexed scores array using a for loop.
 */
function calculateAverage(array $scores): float
{
    $count = count($scores);
    if ($count === 0) {
        return 0.0;
    }

    $sum = 0;
    for ($i = 0; $i < $count; $i++) {
        $sum += $scores[$i];
    }

    return round($sum / $count, 1);
}

/**
 * Find the highest score using a for loop.
 */
function findHighest(array $scores): int
{
    $highest = $scores[0];
    for ($i = 1; $i < count($scores); $i++) {
        if ($scores[$i] > $highest) {
            $highest = $scores[$i];
        }
    }
    return (int) $highest;
}

/**
 * Find the lowest score using a for loop.
 */
function findLowest(array $scores): int
{
    $lowest = $scores[0];
    for ($i = 1; $i < count($scores); $i++) {
        if ($scores[$i] < $lowest) {
            $lowest = $scores[$i];
        }
    }
    return (int) $lowest;
}

/**
 * Assign a letter grade based on the numeric average.
 */
function assignGrade(float $average): string
{
    if ($average >= 90.0) {
        return 'A';
    } elseif ($average >= 80.0) {
        return 'B';
    } elseif ($average >= 70.0) {
        return 'C';
    } elseif ($average >= 60.0) {
        return 'D';
    } else {
        return 'F';
    }
}

/**
 * Map a letter grade to its CSS color-coding class.
 */
function gradeBadgeClass(string $grade): string
{
    return match ($grade) {
        'A' => 'grade-a',
        'B' => 'grade-b',
        'C' => 'grade-c',
        'D' => 'grade-d',
        default => 'grade-f',
    };
}

// Compute statistics for every student
$results = [];
$classTotalAverage = 0.0;
$gradeCounts = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'F' => 0];

foreach ($students as $student) {
    $average = calculateAverage($student['scores']);
    $highest = findHighest($student['scores']);
    $lowest = findLowest($student['scores']);
    $grade = assignGrade($average);

    $results[] = [
        'name' => $student['name'],
        'scores' => $student['scores'],
        'average' => $average,
        'highest' => $highest,
        'lowest' => $lowest,
        'grade' => $grade,
    ];

    $classTotalAverage += $average;
    $gradeCounts[$grade]++;
}

// Sort results by average descending (tie-break alphabetically by name)
usort($results, function (array $a, array $b): int {
    if ($b['average'] === $a['average']) {
        return strcmp($a['name'], $b['name']);
    }
    return $b['average'] <=> $a['average'];
});

$classAverage = count($results) > 0 ? round($classTotalAverage / count($results), 1) : 0.0;
$topStudent = $results[0] ?? null;
$lowestStudent = $results[count($results) - 1] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Calculator</title>
    <style>
        body {
            font-family: "Segoe UI", system-ui, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            margin: 0;
            padding: 36px 20px;
        }
        .container {
            max-width: 980px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 14px;
            padding: 28px 32px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
        }
        h1 {
            margin: 0 0 6px;
            color: #0f4c81;
        }
        .subtitle {
            margin: 0 0 22px;
            color: #64748b;
        }
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px 18px;
        }
        .stat-label {
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 4px;
        }
        .stat-value {
            font-size: 1.35rem;
            font-weight: 700;
            color: #0f4c81;
        }
        .table-wrap {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 680px;
        }
        th, td {
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 14px;
            text-align: center;
        }
        th {
            background: #0f4c81;
            color: #ffffff;
            font-weight: 600;
        }
        th:nth-child(2), td:nth-child(2) {
            text-align: left;
        }
        tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        tbody tr:hover {
            background: #eff6ff;
        }
        .grade-badge {
            display: inline-block;
            min-width: 34px;
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.9rem;
        }
        .grade-a { background: #dcfce7; color: #166534; }
        .grade-b { background: #dbeafe; color: #1e40af; }
        .grade-c { background: #fef9c3; color: #854d0e; }
        .grade-d { background: #ffedd5; color: #9a3412; }
        .grade-f { background: #fee2e2; color: #991b1b; }
        .dist {
            margin-top: 20px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            font-size: 0.92rem;
            color: #475569;
        }
    </style>
</head>
<body>
    <main class="container">
        <h1>Student Grade Calculator</h1>
        <p class="subtitle">INS3064 &middot; Homework 02 &middot; Results sorted by average score (descending)</p>

        <section class="stats-row">
            <div class="stat-card">
                <div class="stat-label">Total Students</div>
                <div class="stat-value"><?= count($results) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Class Average</div>
                <div class="stat-value"><?= number_format($classAverage, 1) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Highest Average</div>
                <div class="stat-value"><?= $topStudent ? number_format($topStudent['average'], 1) : 'N/A' ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Lowest Average</div>
                <div class="stat-value"><?= $lowestStudent ? number_format($lowestStudent['average'], 1) : 'N/A' ?></div>
            </div>
        </section>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Name</th>
                        <th>Scores</th>
                        <th>Average</th>
                        <th>Highest</th>
                        <th>Lowest</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($results as $index => $row): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><strong><?= htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td><?= htmlspecialchars(implode(', ', $row['scores']), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><strong><?= number_format($row['average'], 1) ?></strong></td>
                            <td><?= $row['highest'] ?></td>
                            <td><?= $row['lowest'] ?></td>
                            <td>
                                <span class="grade-badge <?= gradeBadgeClass($row['grade']) ?>">
                                    <?= htmlspecialchars($row['grade'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="dist">
            <strong>Grade Distribution:</strong>
            <?php foreach ($gradeCounts as $letter => $count): ?>
                <span class="grade-badge <?= gradeBadgeClass($letter) ?>">
                    <?= $letter ?>: <?= $count ?>
                </span>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
