<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/bootstrap.php';

auth_require('user');
$user = auth_user();
$all = cases_for_user((string)($user['id'] ?? ''));

$q = trim((string)($_GET['q'] ?? ''));
$status = trim((string)($_GET['status'] ?? ''));
$sort = (string)($_GET['sort'] ?? 'updated_at');
$dir = (string)($_GET['dir'] ?? 'desc');
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 6;

$filtered = array_filter($all, function (array $c) use ($q, $status): bool {
    if ($status !== '' && (string)($c['status'] ?? '') !== $status) {
        return false;
    }
    if ($q !== '') {
        $hay = mb_strtolower((string)($c['id'] ?? '') . ' ' . (string)($c['title'] ?? '') . ' ' . (string)($c['industry'] ?? ''));
        return str_contains($hay, mb_strtolower($q));
    }
    return true;
});

usort($filtered, function (array $a, array $b) use ($sort, $dir): int {
    $va = (string)($a[$sort] ?? '');
    $vb = (string)($b[$sort] ?? '');
    $cmp = strcmp($va, $vb);
    return $dir === 'asc' ? $cmp : -$cmp;
});

$total = count($filtered);
$pages = max(1, (int)ceil($total / $perPage));
$page = min($page, $pages);
$slice = array_slice($filtered, ($page - 1) * $perPage, $perPage);

$statuses = array_values(array_unique(array_map(fn($c) => (string)($c['status'] ?? ''), $all)));
sort($statuses);

render_page('My Cases', function () use ($slice, $q, $status, $statuses, $sort, $dir, $page, $pages): void {
    $toggleDir = $dir === 'asc' ? 'desc' : 'asc';
    $arrow = $dir === 'asc' ? '↑' : '↓';
    ?>
    <div style="display:flex;align-items:flex-end;justify-content:space-between;gap:12px;flex-wrap:wrap">
      <div>
        <div style="font-weight:900;font-size:16px">Your cases</div>
        <div style="margin-top:6px;color:var(--muted);line-height:1.6">Filter, search, and track status changes with motion feedback.</div>
      </div>
      <a class="btn btn-primary" href="<?= h(url('/user/submit-case.php')) ?>">Submit a case</a>
    </div>

    <form method="get" style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap" data-auto-filter="#cases-body">
      <div style="flex:1;min-width:220px">
        <label style="display:block;font-weight:900;font-size:12px;color:rgba(232,238,252,.86);margin-bottom:6px" for="q">Search</label>
        <input class="input" id="q" name="q" type="text" value="<?= h($q) ?>" placeholder="Case ID, title, industry">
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
      <input type="hidden" name="sort" value="<?= h($sort) ?>">
      <input type="hidden" name="dir" value="<?= h($dir) ?>">
      <input type="hidden" name="page" value="<?= h((string)$page) ?>">
    </form>

    <div class="table" data-anim="fade-up" style="transition-delay:120ms">
      <table>
        <thead>
          <tr>
            <th>
              <a href="<?= h(url('/user/my-cases.php?' . http_build_query(['q' => $q, 'status' => $status, 'sort' => 'id', 'dir' => $toggleDir, 'page' => 1]))) ?>" style="display:inline-flex;gap:8px;align-items:center">
                Case <?= h($sort === 'id' ? $arrow : '') ?>
              </a>
            </th>
            <th>Title</th>
            <th>Industry</th>
            <th>
              <a href="<?= h(url('/user/my-cases.php?' . http_build_query(['q' => $q, 'status' => $status, 'sort' => 'updated_at', 'dir' => $toggleDir, 'page' => 1]))) ?>" style="display:inline-flex;gap:8px;align-items:center">
                Status / Updated <?= h($sort === 'updated_at' ? $arrow : '') ?>
              </a>
            </th>
          </tr>
        </thead>
        <tbody id="cases-body" class="swap">
          <?php foreach ($slice as $c): ?>
            <?php
            $st = (string)($c['status'] ?? '');
            $cls = 'status';
            if ($st === 'Under Review') $cls .= ' review pulse';
            elseif ($st === 'In Mediation') $cls .= ' review pulse';
            elseif ($st === 'In Progress') $cls .= ' progress pulse';
            elseif ($st === 'Resolved') $cls .= ' resolved';
            else $cls .= ' review';
            ?>
            <tr class="in">
              <td><a href="<?= h(url('/user/case-detail.php?id=' . urlencode((string)($c['id'] ?? '')))) ?>" style="font-weight:900;color:var(--gold-2)"><?= h((string)($c['id'] ?? '')) ?></a></td>
              <td><?= h((string)($c['title'] ?? '')) ?></td>
              <td><?= h((string)($c['industry'] ?? '')) ?></td>
              <td>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px">
                  <span class="<?= h($cls) ?>"><?= h($st) ?></span>
                  <span style="color:var(--muted);font-weight:800"><?= h(date('M j', strtotime((string)($c['updated_at'] ?? 'now')))) ?></span>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if ($slice === []): ?>
            <tr class="in">
              <td colspan="4" style="color:var(--muted);font-weight:900">No results.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div style="margin-top:14px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
      <div style="color:var(--muted);font-weight:800">Page <?= h((string)$page) ?> of <?= h((string)$pages) ?></div>
      <div style="display:flex;gap:8px">
        <?php
        $prev = max(1, $page - 1);
        $next = min($pages, $page + 1);
        ?>
        <a class="btn btn-ghost" href="<?= h(url('/user/my-cases.php?' . http_build_query(['q' => $q, 'status' => $status, 'sort' => $sort, 'dir' => $dir, 'page' => $prev]))) ?>"<?= $page === 1 ? ' style="pointer-events:none;opacity:.55"' : '' ?>>Prev</a>
        <a class="btn btn-ghost" href="<?= h(url('/user/my-cases.php?' . http_build_query(['q' => $q, 'status' => $status, 'sort' => $sort, 'dir' => $dir, 'page' => $next]))) ?>"<?= $page === $pages ? ' style="pointer-events:none;opacity:.55"' : '' ?>>Next</a>
      </div>
    </div>
    <?php
}, ['layout' => 'user', 'pageId' => 'my-cases']);

