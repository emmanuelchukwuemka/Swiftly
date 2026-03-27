<?php
declare(strict_types=1);

function auth_bootstrap(): void
{
    storage_ensure_dir();
    $users = storage_read_json('users.json');
    if ($users !== []) {
        return;
    }
    $seed = [
        [
            'id' => 'u_admin',
            'role' => 'admin',
            'name' => 'Admin',
            'email' => 'admin@swiftlyresolve.test',
            'password_hash' => password_hash('Admin123!', PASSWORD_DEFAULT),
            'active' => true,
            'created_at' => date(DATE_ATOM),
        ],
        [
            'id' => 'u_user',
            'role' => 'user',
            'name' => 'Demo User',
            'email' => 'user@swiftlyresolve.test',
            'password_hash' => password_hash('User123!', PASSWORD_DEFAULT),
            'active' => true,
            'created_at' => date(DATE_ATOM),
        ],
    ];
    storage_write_json('users.json', $seed);
}

function auth_user(): ?array
{
    $id = $_SESSION['auth_user_id'] ?? null;
    if (!is_string($id) || $id === '') {
        return null;
    }
    $users = storage_read_json('users.json');
    foreach ($users as $user) {
        if (is_array($user) && ($user['id'] ?? null) === $id) {
            return $user;
        }
    }
    return null;
}

function auth_require(?string $role = null): void
{
    $user = auth_user();
    if ($user === null) {
        flash_set('error', 'Please log in to continue.');
        redirect('/login.php');
    }
    if (($user['active'] ?? true) === false) {
        auth_logout();
        flash_set('error', 'Your account is suspended.');
        redirect('/login.php');
    }
    if ($role !== null && ($user['role'] ?? null) !== $role) {
        flash_set('error', 'Access denied.');
        redirect('/');
    }
}

function auth_login(string $email, string $password): bool
{
    $email = trim(mb_strtolower($email));
    $users = storage_read_json('users.json');
    foreach ($users as $user) {
        if (!is_array($user)) {
            continue;
        }
        if (trim(mb_strtolower((string)($user['email'] ?? ''))) !== $email) {
            continue;
        }
        if (($user['active'] ?? true) === false) {
            return false;
        }
        $hash = (string)($user['password_hash'] ?? '');
        if ($hash !== '' && password_verify($password, $hash)) {
            $_SESSION['auth_user_id'] = (string)$user['id'];
            $_SESSION['auth_first_login'] ??= true;
            return true;
        }
        return false;
    }
    return false;
}

function auth_logout(): void
{
    unset($_SESSION['auth_user_id']);
}

function auth_register(string $name, string $email, string $password): array
{
    $name = trim($name);
    $email = trim(mb_strtolower($email));
    $users = storage_read_json('users.json');
    foreach ($users as $user) {
        if (!is_array($user)) {
            continue;
        }
        if (trim(mb_strtolower((string)($user['email'] ?? ''))) === $email) {
            return ['ok' => false, 'error' => 'Email is already registered.'];
        }
    }
    $id = 'u_' . bin2hex(random_bytes(6));
    $users[] = [
        'id' => $id,
        'role' => 'user',
        'name' => $name !== '' ? $name : 'User',
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'active' => true,
        'created_at' => date(DATE_ATOM),
    ];
    storage_write_json('users.json', $users);
    $_SESSION['auth_user_id'] = $id;
    $_SESSION['auth_first_login'] = true;
    return ['ok' => true, 'id' => $id];
}
