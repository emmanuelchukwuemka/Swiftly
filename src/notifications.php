<?php
declare(strict_types=1);

function notifications_bootstrap(): void
{
    $items = storage_read_json('notifications.json');
    if ($items !== []) {
        return;
    }
    $seed = [
        [
            'id' => 'n_' . bin2hex(random_bytes(4)),
            'user_id' => 'u_user',
            'text' => 'Status updated: Under Review for Case SR-1024.',
            'created_at' => date(DATE_ATOM, strtotime('-1 day')),
            'read' => false,
        ],
        [
            'id' => 'n_' . bin2hex(random_bytes(4)),
            'user_id' => 'u_user',
            'text' => 'New message from staff on Case SR-1024.',
            'created_at' => date(DATE_ATOM, strtotime('-12 hours')),
            'read' => false,
        ],
        [
            'id' => 'n_' . bin2hex(random_bytes(4)),
            'user_id' => 'u_admin',
            'text' => 'Urgent case flagged: SR-1041.',
            'created_at' => date(DATE_ATOM, strtotime('-6 hours')),
            'read' => false,
        ],
    ];
    storage_write_json('notifications.json', $seed);
}

function notifications_all(): array
{
    notifications_bootstrap();
    $items = storage_read_json('notifications.json');
    return array_values(array_filter($items, 'is_array'));
}

function notifications_for_user(string $userId): array
{
    $items = array_values(array_filter(notifications_all(), fn(array $n) => (string)($n['user_id'] ?? '') === $userId));
    usort($items, fn(array $a, array $b) => strcmp((string)($b['created_at'] ?? ''), (string)($a['created_at'] ?? '')));
    return $items;
}

function notifications_unread_count(string $userId): int
{
    return count(array_filter(notifications_for_user($userId), fn(array $n) => ($n['read'] ?? false) !== true));
}

function notifications_save_all(array $items): void
{
    storage_write_json('notifications.json', $items);
}

function notifications_mark_read(string $userId, string $id): void
{
    $items = notifications_all();
    foreach ($items as &$n) {
        if ((string)($n['user_id'] ?? '') === $userId && (string)($n['id'] ?? '') === $id) {
            $n['read'] = true;
        }
    }
    unset($n);
    notifications_save_all($items);
}

function notifications_mark_all_read(string $userId): void
{
    $items = notifications_all();
    foreach ($items as &$n) {
        if ((string)($n['user_id'] ?? '') === $userId) {
            $n['read'] = true;
        }
    }
    unset($n);
    notifications_save_all($items);
}

function notifications_delete(string $userId, string $id): void
{
    $items = array_values(array_filter(notifications_all(), function (array $n) use ($userId, $id): bool {
        if ((string)($n['user_id'] ?? '') !== $userId) {
            return true;
        }
        return (string)($n['id'] ?? '') !== $id;
    }));
    notifications_save_all($items);
}

