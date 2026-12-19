<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 01 - Exercise C (Time-based Greeting)
 * Date: 2026-12-19
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Retrieve the current hour in 24-hour format without leading zeros (0-23)
$hour = (int) date('G');
$formattedTime = date('H:i');

// Choose greeting message and theme colors based on the time of day
if ($hour >= 5 && $hour <= 11) {
    $greeting = "Good Morning! ☀️";
    $period = 'Morning (05:00 - 11:59)';
    $bgColor = '#fef08a';
    $cardColor = '#fffdf0';
    $textColor = '#422006';
    $accentColor = '#ca8a04';
} elseif ($hour >= 12 && $hour <= 17) {
    $greeting = "Good Afternoon! 🌤️";
    $period = 'Afternoon (12:00 - 17:59)';
    $bgColor = '#fdba74';
    $cardColor = '#fff7ed';
    $textColor = '#431407';
    $accentColor = '#ea580c';
} elseif ($hour >= 18 && $hour <= 21) {
    $greeting = "Good Evening! 🌅";
    $period = 'Evening (18:00 - 21:59)';
    $bgColor = '#a855f7';
    $cardColor = '#faf5ff';
    $textColor = '#3b0764';
    $accentColor = '#7e22ce';
} else {
    $greeting = "Good Night! 🌙";
    $period = 'Night (22:00 - 04:59)';
    $bgColor = '#1e293b';
    $cardColor = '#0f172a';
    $textColor = '#f1f5f9';
    $accentColor = '#38bdf8';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time-Based Greeting</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, sans-serif;
            background-color: <?php echo $bgColor; ?>;
            color: <?php echo $textColor; ?>;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
        }
        .greeting-card {
            background-color: <?php echo $cardColor; ?>;
            max-width: 480px;
            width: 100%;
            padding: 36px 32px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
            border-top: 6px solid <?php echo $accentColor; ?>;
        }
        h1 {
            font-size: 2.2rem;
            margin: 0 0 12px;
        }
        .meta {
            margin: 8px 0;
            font-size: 1.05rem;
            opacity: 0.9;
        }
        .hour-badge {
            display: inline-block;
            margin-top: 16px;
            padding: 8px 16px;
            border-radius: 999px;
            background-color: <?php echo $accentColor; ?>;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>
    <main class="greeting-card">
        <h1><?php echo htmlspecialchars($greeting, ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="meta">Current server time: <strong><?php echo htmlspecialchars($formattedTime, ENT_QUOTES, 'UTF-8'); ?></strong></p>
        <p class="meta">Active period: <?php echo htmlspecialchars($period, ENT_QUOTES, 'UTF-8'); ?></p>
        <div class="hour-badge">Hour (24h format): <?php echo $hour; ?></div>
    </main>
</body>
</html>
