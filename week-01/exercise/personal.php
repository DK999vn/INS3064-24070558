<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 01 - Exercise B (Personal Info Page)
 * Date: 2026-12-19
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Store personal details in PHP variables
$name = 'Dam Trung Kien';
$age = 20;
$hobbies = [
    'Web development',
    'Photography and video editing',
    'Playing badminton',
    'Reading technology blogs',
];

// Capture current date and time using date()
$currentDate = date('l, d F Y');
$currentTime = date('H:i:s');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Info</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
            margin: 0;
            padding: 40px 20px;
        }
        .card {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 28px 32px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        h1 {
            margin-top: 0;
            color: #1d4ed8;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
        }
        .info-row {
            margin: 10px 0;
            font-size: 1.05rem;
        }
        .label {
            font-weight: 600;
            color: #475569;
        }
        ul {
            margin: 10px 0 20px;
            padding-left: 22px;
        }
        li {
            margin: 6px 0;
        }
        .timestamp {
            margin-top: 20px;
            padding: 12px 16px;
            background: #eff6ff;
            border-left: 4px solid #2563eb;
            border-radius: 6px;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>
    <main class="card">
        <h1>Personal Information</h1>
        <section>
            <p class="info-row">
                <span class="label">Full Name:</span>
                <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>
            </p>
            <p class="info-row">
                <span class="label">Age:</span>
                <?php echo (int) $age; ?> years old
            </p>
            <p class="info-row"><span class="label">Hobbies:</span></p>
            <ul>
                <?php foreach ($hobbies as $hobby): ?>
                    <li><?php echo htmlspecialchars($hobby, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
            </ul>
        </section>
        <div class="timestamp">
            <strong>Current Date:</strong> <?php echo htmlspecialchars($currentDate, ENT_QUOTES, 'UTF-8'); ?><br>
            <strong>Current Time:</strong> <?php echo htmlspecialchars($currentTime, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    </main>
</body>
</html>
