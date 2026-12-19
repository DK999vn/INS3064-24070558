<?php
session_start();
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 03 - Homework 03 (Page 3: Summary Page)
 * Date: 2026-12-19
 */

require_once __DIR__ . '/helpers.php';

// Handle Start Over (supports both GET link and POST button)
if (isset($_GET['action']) && $_GET['action'] === 'reset' || isset($_POST['start_over'])) {
    session_unset();
    session_destroy();
    header('Location: register.php');
    exit;
}

// Route guard: require both registration and survey session data
if (empty($_SESSION['registration']) || empty($_SESSION['survey'])) {
    header('Location: register.php');
    exit;
}

$registration = $_SESSION['registration'];
$survey = $_SESSION['survey'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 3: Submission Summary</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <div class="steps">
            <div class="step done">1. Registration</div>
            <div class="step done">2. Survey</div>
            <div class="step active">3. Summary</div>
        </div>

        <div class="alert-success">
            <h1 style="margin: 0 0 6px; color: #166534;">Thank you, <?= e($registration['full_name']) ?>!</h1>
            <p style="margin: 0;">Your registration and survey responses have been saved in this session.</p>
        </div>

        <section class="summary-section">
            <h2>Registration Details</h2>
            <div class="summary-row">
                <span class="summary-key">Full Name</span>
                <span class="summary-value"><?= e($registration['full_name']) ?></span>
            </div>
            <div class="summary-row">
                <span class="summary-key">Email</span>
                <span class="summary-value"><?= e($registration['email']) ?></span>
            </div>
            <div class="summary-row">
                <span class="summary-key">Age</span>
                <span class="summary-value"><?= (int) $registration['age'] ?></span>
            </div>
            <div class="summary-row">
                <span class="summary-key">Gender</span>
                <span class="summary-value"><?= e($registration['gender']) ?></span>
            </div>
            <div class="summary-row">
                <span class="summary-key">Password</span>
                <span class="summary-value">Stored securely (hashed)</span>
            </div>
        </section>

        <section class="summary-section">
            <h2>Survey Responses</h2>
            <div class="summary-row">
                <span class="summary-key">Favorite Language</span>
                <span class="summary-value"><?= e($survey['language']) ?></span>
            </div>
            <div class="summary-row">
                <span class="summary-key">Experience Level</span>
                <span class="summary-value"><?= e($survey['experience']) ?></span>
            </div>
            <div class="summary-row">
                <span class="summary-key">Interests</span>
                <span class="summary-value">
                    <?php foreach ($survey['interests'] as $interest): ?>
                        <span class="tag"><?= e($interest) ?></span>
                    <?php endforeach; ?>
                </span>
            </div>
        </section>

        <div class="btn-row">
            <a href="survey.php" class="btn btn-secondary">&larr; Edit Survey</a>
            <form method="post" action="summary.php" style="margin: 0;">
                <button type="submit" name="start_over" value="1" class="btn">Start Over</button>
            </form>
        </div>
    </main>
</body>
</html>
