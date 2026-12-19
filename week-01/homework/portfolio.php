<?php
/*
 * Author: Dam Trung Kien
 * Student ID: 24070558
 * Class: INS306404
 * Assignment: INS3064 Week 01 - Homework 01 (Personal Portfolio)
 * Date: 2026-12-19
 */

date_default_timezone_set('Asia/Ho_Chi_Minh');

// Personal information variables
$fullName = 'Dam Trung Kien';
$studentId = '24070558';
$classCode = 'INS306404';
$major = 'Management Information Systems';
$university = 'VNU - International School';
$email = 'damtrungkienbq@gmail.com';
$location = 'Hanoi, Vietnam';
$bio = 'I am an undergraduate student passionate about building clean, practical web applications and exploring modern multimedia design. I enjoy turning real-world requirements into well-structured code using PHP, SQL, HTML, and CSS. Outside of lectures, I spend time sharpening my problem-solving skills and collaborating on team projects.';

// Variable interpolation example
$pageTitle = "{$fullName} | Personal Portfolio";
$greetingLine = "Hello, I'm {$fullName}";

// String concatenation example
$idBadgeText = 'Student ID: ' . $studentId . ' · Class ' . $classCode;
$lastUpdatedText = 'Last updated: ' . date('d M Y, H:i');

// Education history (2+ entries)
$education = [
    [
        'institution' => $university,
        'program' => 'B.Sc. in Management Information Systems',
        'period' => '2024 – Present',
        'details' => 'Focusing on web development, relational databases, systems analysis, and multimedia design.',
    ],
    [
        'institution' => 'High School Diploma',
        'program' => 'Natural Sciences Track',
        'period' => '2021 – 2024',
        'details' => 'Built a strong foundation in mathematics, logical thinking, and computer fundamentals.',
    ],
];

// Technical skills with self-assessed proficiency and bar width
$skills = [
    ['name' => 'HTML5 & Semantic Markup', 'level' => 'Intermediate', 'percent' => 78],
    ['name' => 'CSS3 & Responsive Layout', 'level' => 'Intermediate', 'percent' => 72],
    ['name' => 'PHP Fundamentals', 'level' => 'Intermediate', 'percent' => 68],
    ['name' => 'MySQL & Relational SQL', 'level' => 'Intermediate', 'percent' => 65],
    ['name' => 'Git & GitHub Workflow', 'level' => 'Intermediate', 'percent' => 70],
    ['name' => 'JavaScript & jQuery', 'level' => 'Beginner', 'percent' => 52],
];

// Hobbies and interests (3+ entries)
$hobbies = [
    ['icon' => '💻', 'title' => 'Web Prototyping', 'desc' => 'Experimenting with small layouts and interactive UI components.'],
    ['icon' => '📷', 'title' => 'Photography', 'desc' => 'Capturing everyday cityscapes and practicing visual composition.'],
    ['icon' => '🏸', 'title' => 'Badminton', 'desc' => 'Playing casual matches each week to stay active and focused.'],
    ['icon' => '🎧', 'title' => 'Music & Podcasts', 'desc' => 'Listening to tech discussions and instrumental playlists while coding.'],
];

/**
 * Helper to safely escape text before rendering into HTML.
 */
function escapeHtml($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapeHtml($pageTitle) ?></title>
    <style>
        :root {
            --bg: #f1f5f9;
            --surface: #ffffff;
            --primary: #0f4c81;
            --primary-soft: #e0eef9;
            --accent: #0ea5e9;
            --text: #1e293b;
            --muted: #475569;
            --border: #e2e8f0;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }
        .container {
            max-width: 920px;
            margin: 0 auto;
            padding: 32px 20px 48px;
        }
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, #1d6fa5 100%);
            color: #ffffff;
            border-radius: 16px;
            padding: 36px 32px;
            display: flex;
            align-items: center;
            gap: 28px;
            box-shadow: 0 12px 28px rgba(15, 76, 129, 0.2);
        }
        .avatar {
            width: 112px;
            height: 112px;
            flex-shrink: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.16);
            border: 3px solid rgba(255, 255, 255, 0.65);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .hero h1 {
            margin: 0 0 8px;
            font-size: 2rem;
            line-height: 1.2;
        }
        .id-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.18);
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 12px;
        }
        .hero p {
            margin: 0;
            color: rgba(255, 255, 255, 0.94);
        }
        .meta-row {
            margin-top: 12px;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.85);
        }
        main {
            margin-top: 24px;
            display: grid;
            gap: 20px;
        }
        .card {
            background: var(--surface);
            border-radius: 14px;
            padding: 24px 28px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
        }
        .card h2 {
            margin: 0 0 18px;
            color: var(--primary);
            font-size: 1.3rem;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--primary-soft);
        }
        .timeline-item {
            padding: 12px 0 12px 18px;
            border-left: 3px solid var(--accent);
            margin-bottom: 14px;
        }
        .timeline-item:last-child {
            margin-bottom: 0;
        }
        .timeline-header {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }
        .timeline-title {
            font-weight: 700;
            font-size: 1.05rem;
        }
        .timeline-period {
            color: var(--primary);
            font-weight: 600;
            font-size: 0.9rem;
        }
        .timeline-sub {
            color: var(--muted);
            font-size: 0.95rem;
            margin: 2px 0 4px;
        }
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 16px;
        }
        .skill-box {
            padding: 14px 16px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid var(--border);
        }
        .skill-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            gap: 8px;
        }
        .skill-name {
            font-weight: 600;
            font-size: 0.95rem;
        }
        .level-tag {
            font-size: 0.78rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 999px;
            background: var(--primary-soft);
            color: var(--primary);
        }
        .progress-track {
            height: 8px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 999px;
        }
        .hobbies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 14px;
        }
        .hobby-card {
            padding: 16px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid var(--border);
        }
        .hobby-icon {
            font-size: 1.6rem;
            margin-bottom: 6px;
        }
        .hobby-card h3 {
            margin: 0 0 6px;
            font-size: 1rem;
            color: var(--text);
        }
        .hobby-card p {
            margin: 0;
            font-size: 0.9rem;
            color: var(--muted);
        }
        footer {
            margin-top: 28px;
            text-align: center;
            color: var(--muted);
            font-size: 0.9rem;
            padding-top: 16px;
            border-top: 1px solid var(--border);
        }
        @media (max-width: 640px) {
            .hero {
                flex-direction: column;
                text-align: center;
                padding: 28px 20px;
            }
            .card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="hero">
            <div class="avatar" aria-label="Profile photo placeholder">
                <svg width="64" height="64" viewBox="0 0 64 64" role="img" aria-hidden="true">
                    <circle cx="32" cy="24" r="12" fill="rgba(255,255,255,0.9)" />
                    <path d="M12 56c2-11 10-18 20-18s18 7 20 18" fill="rgba(255,255,255,0.9)" />
                </svg>
            </div>
            <div>
                <h1><?= escapeHtml($greetingLine) ?></h1>
                <div class="id-badge"><?= escapeHtml($idBadgeText) ?></div>
                <p><?= escapeHtml($bio) ?></p>
                <div class="meta-row">
                    <?= escapeHtml($major . ' · ' . $location . ' · ' . $email) ?>
                </div>
            </div>
        </header>

        <main>
            <section class="card">
                <h2>Education</h2>
                <?php foreach ($education as $entry): ?>
                    <article class="timeline-item">
                        <div class="timeline-header">
                            <span class="timeline-title"><?= escapeHtml($entry['institution']) ?></span>
                            <span class="timeline-period"><?= escapeHtml($entry['period']) ?></span>
                        </div>
                        <div class="timeline-sub"><?= escapeHtml($entry['program']) ?></div>
                        <p style="margin: 0; font-size: 0.95rem;"><?= escapeHtml($entry['details']) ?></p>
                    </article>
                <?php endforeach; ?>
            </section>

            <section class="card">
                <h2>Technical Skills</h2>
                <div class="skills-grid">
                    <?php foreach ($skills as $skill): ?>
                        <div class="skill-box">
                            <div class="skill-header">
                                <span class="skill-name"><?= escapeHtml($skill['name']) ?></span>
                                <span class="level-tag"><?= escapeHtml($skill['level']) ?></span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width: <?= (int) $skill['percent'] ?>%;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="card">
                <h2>Hobbies &amp; Interests</h2>
                <div class="hobbies-grid">
                    <?php foreach ($hobbies as $hobby): ?>
                        <div class="hobby-card">
                            <div class="hobby-icon"><?= escapeHtml($hobby['icon']) ?></div>
                            <h3><?= escapeHtml($hobby['title']) ?></h3>
                            <p><?= escapeHtml($hobby['desc']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </main>

        <footer>
            <p style="margin: 0 0 4px;">&copy; <?= escapeHtml(date('Y') . " {$fullName} ({$studentId}) — INS3064 Web Development") ?></p>
            <p style="margin: 0;"><strong><?= escapeHtml($lastUpdatedText) ?></strong></p>
        </footer>
    </div>
</body>
</html>
