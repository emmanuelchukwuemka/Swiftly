<?php
declare(strict_types=1);

function storage_path(string $relative): string
{
    $dir = (string)app('storageDir');
    return rtrim($dir, "\\/") . DIRECTORY_SEPARATOR . ltrim($relative, "\\/");
}

function storage_ensure_dir(): void
{
    $dir = (string)app('storageDir');
    if ($dir === '') {
        return;
    }
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

function storage_read_json(string $relative, array $default = []): array
{
    storage_ensure_dir();
    $path = storage_path($relative);
    if (!file_exists($path)) {
        return $default;
    }
    $raw = file_get_contents($path);
    if (!is_string($raw) || trim($raw) === '') {
        return $default;
    }
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : $default;
}

function storage_write_json(string $relative, array $data): void
{
    storage_ensure_dir();
    $path = storage_path($relative);
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if (!is_string($json)) {
        throw new RuntimeException('Failed to encode JSON.');
    }
    file_put_contents($path, $json);
}

