<?php
declare(strict_types=1);

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function app(string $key, mixed $default = null): mixed
{
    return $GLOBALS['APP'][$key] ?? $default;
}

function url(string $path = ''): string
{
    $base = (string)app('baseUrl', '');
    $path = '/' . ltrim($path, '/');
    return $base . $path;
}

function current_path(): string
{
    $uri = (string)($_SERVER['REQUEST_URI'] ?? '/');
    $path = parse_url($uri, PHP_URL_PATH);
    if (!is_string($path) || $path === '') {
        return '/';
    }
    $base = (string)app('baseUrl', '');
    if ($base !== '' && str_starts_with($path, $base)) {
        $path = substr($path, strlen($base));
        if ($path === '') {
            $path = '/';
        }
    }
    return $path;
}

function is_active_path(string $path): bool
{
    return current_path() === $path;
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

