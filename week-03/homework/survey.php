<?php
session_start();
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Assignment: INS3064 Week 03 - Homework 03 (Page 2: Survey Form)
 * Date: 2026-12-19
 */

require_once __DIR__ . '/helpers.php';

// Route guard: require completed registration before accessing the survey
if (empty($_SESSION['registration'])) {
    header('Location: register.php');
    exit;
}

$languages = languageOptions();
$levels = experienceOptions();
$interestsList = interestOptions();
$errors = [];

$existingSurvey = $_SESSION['survey'] ?? [];
$language = $existingSurvey['language'] ?? 'PHP';
$experience = $existingSurvey['experience'] ?? 'Beginner';
$selectedInterests = $existingSurvey['interests'] ?? [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $language = (string) ($_POST['language'] ?? '');
    $experience = (string) ($_POST['experience'] ?? '');
    $rawInterests = $_POST['interests'] ?? [];
    $selectedInterests = is_array($rawInterests) ? array_values(array_intersect($rawInterests, $interestsList)) : [];

    if (!in_array($language, $languages, true)) {
        $errors['language'] = 'Please choose a valid programming language.';
    }

    if (!in_array($experience, $levels, true)) {
        $errors['experience'] = 'Please select your experience level.';
    }

    if (empty($selectedInterests)) {
        $errors['interests'] = 'Please select at least one area of interest.';
    }

    if (empty($errors)) {
        // Save survey preferences into the session alongside registration data
        $_SESSION['survey'] = [
            'language' => $language,
            'experience' => $experience,
            'interests' => $selectedInterests,
        ];
        header('Location: summary.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 2: Developer Survey</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <div class="steps">
            <div class="step done">1. Registration</div>
            <div class="step active">2. Survey</div>
            <div class="step">3. Summary</div>
        </div>

        <h1>Developer Survey</h1>
        <p class="subtitle">Hi <?= e($_SESSION['registration']['full_name']) ?>, tell us a little about your learning interests.</p>

        <form method="post" action="survey.php" novalidate>
            <div class="form-group">
                <label class="field-label" for="language">Favorite Programming Language</label>
                <select id="language" name="language" class="<?= isset($errors['language']) ? 'is-invalid' : '' ?>">
                    <?php foreach ($languages as $lang): ?>
                        <option value="<?= e($lang) ?>" <?= $language === $lang ? 'selected' : '' ?>>
                            <?= e($lang) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['language'])): ?>
                    <span class="error-text"><?= e($errors['language']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <span class="field-label">Experience Level</span>
                <div class="inline-options">
                    <?php foreach ($levels as $level): ?>
                        <label class="option-item">
                            <input type="radio" name="experience" value="<?= e($level) ?>"
                                   <?= $experience === $level ? 'checked' : '' ?>>
                            <?= e($level) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['experience'])): ?>
                    <span class="error-text"><?= e($errors['experience']) ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <span class="field-label">Interests (select at least one)</span>
                <div class="checkbox-grid">
                    <?php foreach ($interestsList as $interest): ?>
                        <label class="option-item">
                            <input type="checkbox" name="interests[]" value="<?= e($interest) ?>"
                                   <?= in_array($interest, $selectedInterests, true) ? 'checked' : '' ?>>
                            <?= e($interest) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php if (isset($errors['interests'])): ?>
                    <span class="error-text"><?= e($errors['interests']) ?></span>
                <?php endif; ?>
            </div>

            <div class="btn-row">
                <a href="register.php" class="btn btn-secondary">&larr; Back</a>
                <button type="submit" class="btn">View Summary &rarr;</button>
            </div>
        </form>
    </main>
</body>
</html>
