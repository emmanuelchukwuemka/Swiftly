<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/bootstrap.php';

auth_require('admin');

$action = (string)($_GET['action'] ?? '');

$cases = cases_all();

if ($action === 'export') {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="cases.csv"');
    $out = fopen('php://output', 'wb');
    fputcsv($out, ['id', 'user_id', 'title', 'industry', 'status', 'priority', 'updated_at']);
    foreach ($cases as $c) {
        fputcsv($out, [
            (string)($c['id'] ?? ''),
            (string)($c['user_id'] ?? ''),
            (string)($c['title'] ?? ''),
            (string)($c['industry'] ?? ''),
            (string)($c['status'] ?? ''),
            (string)($c['priority'] ?? ''),
            (string)($c['updated_at'] ?? ''),
        ]);
    }
    fclose($out);
    exit;
}

$q = trim((string)($_GET['q'] ?? ''));
$status = trim((string)($_GET['status'] ?? ''));
$priority = trim((string)($_GET['priority'] ?? ''));

$filtered = array_filter($cases, function (array $c) use ($q, $status, $priority): bool {
    if ($status !== '' && (string)($c['status'] ?? '') !== $status) {
        return false;
    }
    if ($priority !== '' && (string)($c['priority'] ?? '') !== $priority) {
        return false;
    }
    if ($q !== '') {
        $hay = mb_strtolower((string)($c['id'] ?? '') . ' ' . (string)($c['title'] ?? '') . ' ' . (string)($c['industry'] ?? '') . ' ' . (string)($c['user_id'] ?? ''));
        return str_contains($hay, mb_strtolower($q));
    }
    return true;
});

$statuses = array_values(array_unique(array_map(fn($c) => (string)($c['status'] ?? ''), $cases)));
sort($statuses);

render_page('Manage Cases', function () use ($filtered, $q, $status, $priority, $statuses): void {
    $chips = [];
    if ($status !== '') $chips[] = ['label' => 'Status: ' . $status, 'remove' => ['status' => '']];
    if ($priority !== '') $chips[] = ['label' => 'Priority: ' . $priority, 'remove' => ['priority' => '']];
    if ($q !== '') $chips[] = ['label' => 'Search: ' . $q, 'remove' => ['q' => '']];
    ?>
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:12px;flex-wrap:wrap">
      <div>
        <div style="font-weight:900;font-size:16px">Manage cases</div>
        <div style="margin-top:6px;color:var(--muted);line-height:1.6">Bulk select, filter tags, and status transitions.</div>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button class="btn btn-ghost" type="button" data-filter-toggle>Filters</button>
        <a class="btn btn-primary btn-shimmer" href="<?= h(url('/admin/cases.php?action=export')) ?>">Export</a>
      </div>
    </div>

    <div class="filter-panel" data-filter-panel>
      <form method="get" style="display:flex;gap:10px;flex-wrap:wrap">
        <div style="flex:1;min-width:220px">
          <label style="display:block;font-weight:900;font-size:12px;color:rgba(232,238,252,.86);margin-bottom:6px" for="q">Search</label>
          <input class="input" id="q" name="q" type="text" value="<?= h($q) ?>" placeholder="Case ID, title, client">
        </div>
        <div style="min-width:200px">
          <label style="display:block;font-weight:900;font-size:12px;color:rgba(232,238,252,.86);margin-bottom:6px" for="status">Status</label>
          <select class="input" id="status" name="status">
            <option value="">All</option>
            <?php foreach ($statuses as $s): ?>
              <option value="<?= h($s) ?>"<?= $status === $s ? ' selected' : '' ?>><?= h($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div style="min-width:200px">
          <label style="display:block;font-weight:900;font-size:12px;color:rgba(232,238,252,.86);margin-bottom:6px" for="priority">Priority</label>
          <select class="input" id="priority" name="priority">
            <option value="">All</option>
            <option value="Normal"<?= $priority === 'Normal' ? ' selected' : '' ?>>Normal</option>
            <option value="Urgent"<?= $priority === 'Urgent' ? ' selected' : '' ?>>Urgent</option>
          </select>
        </div>
        <button class="btn btn-primary" type="submit" style="align-self:flex-end">Apply</button>
      </form>
    </div>

    <?php if ($chips !== []): ?>
      <div class="chipbar">
        <?php foreach ($chips as $chip): ?>
          <?php
          $params = $_GET;
          foreach ($chip['remove'] as $k => $v) {
              if ($v === '') {
                  unset($params[$k]);
              } else {
                  $params[$k] = $v;
              }
          }
          $href = url('/admin/cases.php?' . http_build_query($params));
          ?>
          <span class="chip"><?= h($chip['label']) ?>
            <a href="<?= h($href) ?>"><button class="x" type="button" data-chip-remove aria-label="Remove">✕</button></a>
          </span>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="bulk-toolbar" data-bulk-toolbar>
      <div style="font-weight:900">Bulk actions</div>
      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <button class="mini-btn" type="button">Assign</button>
        <button class="mini-btn" type="button">Mark urgent</button>
        <button class="mini-btn danger" type="button">Delete</button>
      </div>
    </div>

    <div class="table" data-anim="fade-up" style="transition-delay:120ms">
      <table>
        <thead>
          <tr>
            <th style="width:40px"><input class="cb" type="checkbox" data-master aria-label="Select all"></th>
            <th>Case</th>
            <th>Title</th>
            <th>Status</th>
            <th>Priority</th>
            <th></th>
          </tr>
        </thead>
        <tbody data-stagger>
          <?php foreach ($filtered as $c): ?>
            <?php
            $prio = (string)($c['priority'] ?? 'Normal');
            $st = (string)($c['status'] ?? 'Submitted');
            $cls = 'status';
            if ($st === 'Under Review') $cls .= ' review pulse';
            elseif ($st === 'In Progress') $cls .= ' progress pulse';
            elseif ($st === 'Resolved') $cls .= ' resolved';
            else $cls .= ' review';
            ?>
            <tr data-row data-stagger-item<?= $prio === 'Urgent' ? ' class="urgent-row"' : '' ?>>
              <td><input class="cb" type="checkbox" data-row-cb aria-label="Select case"></td>
              <td style="font-weight:900;color:var(--gold-2)"><?= h((string)($c['id'] ?? '')) ?></td>
              <td><?= h((string)($c['title'] ?? '')) ?></td>
              <td>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                  <span class="<?= h($cls) ?>" data-status-badge><?= h($st) ?></span>
                  <select class="input" data-status-select style="max-width:160px;padding:8px 10px;border-radius:14px">
                    <?php foreach (['Submitted', 'Under Review', 'In Progress', 'Resolved'] as $opt): ?>
                      <option value="<?= h($opt) ?>"<?= $opt === $st ? ' selected' : '' ?>><?= h($opt) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </td>
              <td><span class="status<?= $prio === 'Urgent' ? ' urgent pulse' : '' ?>"><?= h($prio) ?></span></td>
              <td><a class="btn btn-ghost" href="<?= h(url('/admin/case-detail.php?id=' . urlencode((string)($c['id'] ?? '')))) ?>">Open</a></td>
            </tr>
          <?php endforeach; ?>
          <?php if ($filtered === []): ?>
            <tr data-stagger-item>
              <td colspan="6" style="color:var(--muted);font-weight:900">No results.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
    <?php
}, ['layout' => 'admin', 'pageId' => 'admin-cases']);

