<?php
declare(strict_types=1);

function cases_bootstrap(): void
{
    $cases = storage_read_json('cases.json');
    if ($cases !== []) {
        return;
    }
    $seed = [
        [
            'id' => 'SR-1024',
            'user_id' => 'u_user',
            'title' => 'Contract service dispute',
            'industry' => 'Professional Services',
            'status' => 'Under Review',
            'priority' => 'Normal',
            'created_at' => date(DATE_ATOM, strtotime('-6 days')),
            'updated_at' => date(DATE_ATOM, strtotime('-2 days')),
            'messages' => [
                ['at' => date(DATE_ATOM, strtotime('-2 days')), 'by' => 'staff', 'text' => 'We have received your documents and started review.'],
            ],
            'notes' => '',
            'assigned_to' => 'Admin',
        ],
        [
            'id' => 'SR-1041',
            'user_id' => 'u_user',
            'title' => 'Refund request escalation',
            'industry' => 'Retail',
            'status' => 'In Progress',
            'priority' => 'Urgent',
            'created_at' => date(DATE_ATOM, strtotime('-3 days')),
            'updated_at' => date(DATE_ATOM, strtotime('-1 day')),
            'messages' => [],
            'notes' => '',
            'assigned_to' => 'Admin',
        ],
    ];
    storage_write_json('cases.json', $seed);
}

function cases_all(): array
{
    cases_bootstrap();
    $cases = storage_read_json('cases.json');
    return array_values(array_filter($cases, 'is_array'));
}

function cases_for_user(string $userId): array
{
    return array_values(array_filter(cases_all(), fn(array $c) => (string)($c['user_id'] ?? '') === $userId));
}

function case_find(string $id): ?array
{
    foreach (cases_all() as $c) {
        if ((string)($c['id'] ?? '') === $id) {
            return $c;
        }
    }
    return null;
}

function case_save(array $case): void
{
    cases_bootstrap();
    $all = storage_read_json('cases.json');
    $id = (string)($case['id'] ?? '');
    $out = [];
    $found = false;
    foreach ($all as $c) {
        if (!is_array($c)) {
            continue;
        }
        if ((string)($c['id'] ?? '') === $id) {
            $out[] = $case;
            $found = true;
        } else {
            $out[] = $c;
        }
    }
    if (!$found) {
        $out[] = $case;
    }
    storage_write_json('cases.json', $out);
}

function case_create(string $userId, string $title, string $industry, string $details, string $priority = 'Normal'): array
{
    cases_bootstrap();
    $num = random_int(1100, 9999);
    $id = 'SR-' . $num;
    while (case_find($id) !== null) {
        $num = random_int(1100, 9999);
        $id = 'SR-' . $num;
    }
    $case = [
        'id' => $id,
        'user_id' => $userId,
        'title' => trim($title) !== '' ? trim($title) : 'New case',
        'industry' => trim($industry) !== '' ? trim($industry) : 'General',
        'status' => 'Submitted',
        'priority' => $priority,
        'created_at' => date(DATE_ATOM),
        'updated_at' => date(DATE_ATOM),
        'messages' => [
            ['at' => date(DATE_ATOM), 'by' => 'system', 'text' => 'Case submitted successfully.'],
            ['at' => date(DATE_ATOM), 'by' => 'client', 'text' => $details !== '' ? $details : 'No description provided.'],
        ],
        'notes' => '',
        'assigned_to' => 'Unassigned',
    ];
    case_save($case);
    return $case;
}

