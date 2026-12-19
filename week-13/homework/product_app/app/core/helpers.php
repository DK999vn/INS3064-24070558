<?php
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function appBasePath(): string
{
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/public/index.php')), '/');
    return $dir === '' ? '' : $dir;
}

function routeUrl(string $route, array $query = []): string
{
    $script = $_SERVER['SCRIPT_NAME'] ?? 'index.php';
    $params = array_merge(['route' => $route], $query);
    return $script . '?' . http_build_query($params);
}

function uploadUrl(?string $filename): string
{
    if (!$filename) {
        return '';
    }
    return appBasePath() . '/uploads/' . rawurlencode(basename($filename));
}
