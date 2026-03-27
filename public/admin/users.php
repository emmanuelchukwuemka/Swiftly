<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/bootstrap.php';

auth_require('admin');
$me = auth_user();

$users = storage_read_json('users.json');
$users = array_values(array_filter($users, 'is_array'));

$action = (string)($_GET['action'] ?? '');
$id = (string)($_GET['id'] ?? '');

if ($action === 'toggle' && $id !== '') {
    foreach ($users as &$u) {
        if ((string)($u['id'] ?? '') === $id) {
            $active = ($u['active'] ?? true) !== false;
            $u['active'] = !$active;
        }
    }
    unset($u);
    storage_write_json('users.json', $users);
    flash_set('success', 'User updated.');
    redirect('/admin/users.php');
}

if ($action === 'delete' && $id !== '' && (string)($me['id'] ?? '') !== $id) {
    $users = array_values(array_filter($users, fn($u) => (string)($u['id'] ?? '') !== $id));
    storage_write_json('users.json', $users);
    flash_set('success', 'User deleted.');
    redirect('/admin/users.php');
}

$q = trim((string)($_GET['q'] ?? ''));
$role = trim((string)($_GET['role'] ?? ''));

$filtered = array_filter($users, function (array $u) use ($q, $role): bool {
    if ($role !== '' && (string)($u['role'] ?? '') !== $role) {
        return false;
    }
    if ($q !== '') {
        $hay = mb_strtolower((string)($u['name'] ?? '') . ' ' . (string)($u['email'] ?? '') . ' ' . (string)($u['id'] ?? ''));
        return str_contains($hay, mb_strtolower($q));
    }
    return true;
});

$flip = $q !== '' || $role !== '';

render_page('Manage Users', function () use ($filtered, $q, $role, $flip, $me): void {
    ?>
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:12px;flex-wrap:wrap">
      <div>
        <div style="font-weight:900;font-size:16px">Users <span class="count-badge<?= $flip ? ' flip' : '' ?>"><?= h((string)count($filtered)) ?></span></div>
        <div style="margin-top:6px;color:var(--muted);line-height:1.6">Suspend/activate toggles and destructive delete confirmation.</div>
      </div>
      <form method="get" style="display:flex;gap:10px;flex-wrap:wrap">
        <div style="min-width:220px">
          <label style="display:block;font-weight:900;font-size:12px;color:rgba(232,238,252,.86);margin-bottom:6px" for="q">Search</label>
          <input class="input" id="q" name="q" type="text" value="<?= h($q) ?>" placeholder="Name, email">
        </div>
        <div style="min-width:160px">
          <label style="display:block;font-weight:900;font-size:12px;color:rgba(232,238,252,.86);margin-bottom:6px" for="role">Role</label>
          <select class="input" id="role" name="role">
            <option value="">All</option>
            <option value="user"<?= $role === 'user' ? ' selected' : '' ?>>User</option>
            <option value="admin"<?= $role === 'admin' ? ' selected' : '' ?>>Admin</option>
          </select>
        </div>
        <button class="btn btn-primary" type="submit" style="align-self:flex-end">Apply</button>
      </form>
    </div>

    <div class="table" data-anim="fade-up" style="transition-delay:120ms">
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th></th>
          </tr>
        </thead>
        <tbody data-stagger>
          <?php foreach ($filtered as $u): ?>
            <?php
            $active = ($u['active'] ?? true) !== false;
            ?>
            <tr data-stagger-item<?= !$active ? ' style="opacity:.55"' : '' ?>>
              <td style="font-weight:900"><?= h((string)($u['name'] ?? '')) ?></td>
              <td style="color:var(--muted);font-weight:800"><?= h((string)($u['email'] ?? '')) ?></td>
              <td><span class="status review"><?= h((string)($u['role'] ?? 'user')) ?></span></td>
              <td>
                <a href="<?= h(url('/admin/users.php?action=toggle&id=' . urlencode((string)($u['id'] ?? '')))) ?>">
                  <button class="toggle<?= $active ? ' on' : ' off' ?>" type="button" aria-label="Toggle user"></button>
                </a>
              </td>
              <td style="text-align:right">
                <?php if ((string)($me['id'] ?? '') !== (string)($u['id'] ?? '')): ?>
                  <a class="btn btn-ghost" href="#" data-modal-open="#del-<?= h((string)($u['id'] ?? '')) ?>">Delete</a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if ($filtered === []): ?>
            <tr data-stagger-item><td colspan="5" style="color:var(--muted);font-weight:900">No results.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <?php foreach ($filtered as $u): ?>
      <?php if ((string)($me['id'] ?? '') === (string)($u['id'] ?? '')) continue; ?>
      <div class="modal" id="del-<?= h((string)($u['id'] ?? '')) ?>">
        <div class="modal-backdrop" aria-hidden="true"></div>
        <div class="modal-panel" role="dialog" aria-modal="true" aria-label="Delete user">
          <div style="font-weight:900;font-size:16px">Delete user</div>
          <div style="margin-top:10px;color:var(--muted);line-height:1.6">This action cannot be undone.</div>
          <div style="margin-top:14px;display:flex;justify-content:flex-end;gap:10px;flex-wrap:wrap">
            <a class="btn btn-ghost" href="#" data-modal-close>Cancel</a>
            <a class="btn btn-primary" href="<?= h(url('/admin/users.php?action=delete&id=' . urlencode((string)($u['id'] ?? '')))) ?>">Confirm</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    <?php
}, ['layout' => 'admin', 'pageId' => 'admin-users']);

