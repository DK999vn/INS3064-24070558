<?php

require_once __DIR__ . '/../interfaces/Renderable.php';

abstract class BaseView implements Renderable
{
    protected function escape($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }

    protected function renderLayout(string $title, string $content): string
    {
        $safeTitle = $this->escape($title);
        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$safeTitle} — MVC Mini Store</title>
    <style>
        body { font-family: "Segoe UI", sans-serif; background: #f1f5f9; color: #1e293b; margin: 0; }
        header { background: #0f4c81; color: #fff; padding: 14px 24px; }
        header a { color: #fff; text-decoration: none; font-weight: 700; margin-right: 16px; }
        main { max-width: 960px; margin: 28px auto; padding: 0 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; }
        .card { background: #fff; border-radius: 10px; padding: 18px 20px; box-shadow: 0 6px 18px rgba(15,23,42,.06); }
        .price { color: #0f4c81; font-size: 1.2rem; font-weight: 700; }
        .btn { display: inline-block; margin-top: 10px; background: #0f4c81; color: #fff; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; font-weight: 600; }
        footer { text-align: center; color: #64748b; padding: 22px; font-size: 0.88rem; }
    </style>
</head>
<body>
    <header>
        <a href="index.php?action=list">MVC Mini Store</a>
        <a href="../session11_exercise.php" style="font-weight:500;">Model Tests</a>
    </header>
    <main>
        {$content}
    </main>
    <footer>INS3064 &middot; Week 11 MVC Mini Project &middot; Dam Trung Kien (24070558)</footer>
</body>
</html>
HTML;
    }
}
