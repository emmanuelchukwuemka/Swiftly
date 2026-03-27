<?php
declare(strict_types=1);

function flash_init(): void
{
    if (!isset($_SESSION)) {
        return;
    }
    $_SESSION['flash'] ??= [];
}

function flash_set(string $type, string $message): void
{
    flash_init();
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function flash_all(): array
{
    flash_init();
    $items = $_SESSION['flash'];
    $_SESSION['flash'] = [];
    return is_array($items) ? $items : [];
}

