<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/bootstrap.php';

auth_require('admin');

$cases = cases_all();
$users = storage_read_json('users.json');
$users = array_values(array_filter($users, 'is_array'));

$urgent = count(array_filter($cases, fn($c) => (string)($c['priority'] ?? '') === 'Urgent'));
$review = count(array_filter($cases, fn($c) => (string)($c['status'] ?? '') === 'Under Review'));
$inProgress = count(array_filter($cases, fn($c) => (string)($c['status'] ?? '') === 'In Progress'));
$resolved = count(array_filter($cases, fn($c) => (string)($c['status'] ?? '') === 'Resolved'));

$days = [];
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i days"));
    $days[] = $d;
}
$counts = array_map(function (string $d) use ($cases): int {
    $n = 0;
    foreach ($cases as $c) {
        $created = substr((string)($c['created_at'] ?? ''), 0, 10);
        if ($created === $d) {
            $n++;
        }
    }
    return $n;
}, $days);
$max = max(1, ...$counts);

$points = [];
foreach ($counts as $i => $v) {
    $x = 10 + ($i * (560 / 6));
    $y = 160 - (($v / $max) * 120);
    $points[] = $x . ',' . $y;
}
$path = 'M ' . implode(' L ', $points);

$circ = 2 * M_PI * 58;
$total = max(1, count($cases));
$pReview = ($review + count(array_filter($cases, fn($c) => (string)($c['status'] ?? '') === 'Submitted'))) / $total;
$pProg = $inProgress / $total;
$pRes = $resolved / $total;

$d1 = $circ * $pReview;
$d2 = $circ * $pProg;
$d3 = $circ * $pRes;
$off2 = -$d1;
$off3 = -($d1 + $d2);

render_page('Admin Dashboard', function () use ($cases, $users, $urgent, $review, $resolved, $path, $d1, $d2, $d3, $off2, $off3): void {
    ?>
    <div class="grid-4">
      <div class="kpi" data-anim="fade-up">
        <div class="k">Total cases</div>
        <div class="v" data-count="<?= h((string)count($cases)) ?>">0</div>
      </div>
      <div class="kpi" data-anim="fade-up" style="transition-delay:80ms">
        <div class="k">Under review</div>
        <div class="v" data-count="<?= h((string)$review) ?>">0</div>
      </div>
      <div class="kpi" data-anim="fade-up" style="transition-delay:160ms">
        <div class="k">Urgent</div>
        <div class="v" data-count="<?= h((string)$urgent) ?>">0</div>
      </div>
      <div class="kpi" data-anim="fade-up" style="transition-delay:240ms">
        <div class="k">Resolved</div>
        <div class="v" data-count="<?= h((string)$resolved) ?>">0</div>
      </div>
    </div>

    <div class="charts">
      <div class="chart" data-anim="fade-up" style="transition-delay:120ms">
        <h3>Cases over time</h3>
        <div class="chart-sub">Stroke-drawn line on load / focus.</div>
        <svg class="line-svg" viewBox="0 0 580 180" preserveAspectRatio="none" aria-hidden="true">
          <path d="<?= h($path) ?>" class="line-path"></path>
        </svg>
      </div>
      <div class="chart" data-anim="fade-up" style="transition-delay:200ms">
        <h3>Status distribution</h3>
        <div class="chart-sub">Segments sweep in one by one.</div>
        <div class="pie" aria-hidden="true">
          <svg viewBox="0 0 160 160">
            <circle cx="80" cy="80" r="58" stroke="rgba(255,255,255,.08)" stroke-width="18" fill="none"></circle>
            <circle class="seg" cx="80" cy="80" r="58" stroke="rgba(201,161,74,.92)" style="--dash:<?= h((string)$d1) ?>"></circle>
            <circle class="seg" cx="80" cy="80" r="58" stroke="rgba(66,118,255,.85)" style="--dash:<?= h((string)$d2) ?>;stroke-dashoffset:<?= h((string)$off2) ?>"></circle>
            <circle class="seg" cx="80" cy="80" r="58" stroke="rgba(62,226,142,.85)" style="--dash:<?= h((string)$d3) ?>;stroke-dashoffset:<?= h((string)$off3) ?>"></circle>
          </svg>
          <div class="pie-center"><?= h((string)count($cases)) ?> cases</div>
        </div>
      </div>
    </div>

    <div class="table" data-anim="fade-up" style="transition-delay:240ms">
      <table>
        <thead>
          <tr>
            <th>Case</th>
            <th>Client</th>
            <th>Status</th>
            <th>Priority</th>
          </tr>
        </thead>
        <tbody data-stagger>
          <?php foreach (array_slice($cases, 0, 7) as $c): ?>
            <?php
            $prio = (string)($c['priority'] ?? 'Normal');
            $st = (string)($c['status'] ?? 'Submitted');
            $cls = 'status';
            if ($st === 'Under Review') $cls .= ' review pulse';
            elseif ($st === 'In Progress') $cls .= ' progress pulse';
            elseif ($st === 'Resolved') $cls .= ' resolved';
            else $cls .= ' review';
            ?>
            <tr data-stagger-item<?= $prio === 'Urgent' ? ' class="urgent-row"' : '' ?>>
              <td><a href="<?= h(url('/admin/case-detail.php?id=' . urlencode((string)($c['id'] ?? '')))) ?>" style="font-weight:900;color:var(--gold-2)"><?= h((string)($c['id'] ?? '')) ?></a></td>
              <td><?= h((string)($c['user_id'] ?? '')) ?></td>
              <td><span class="<?= h($cls) ?>"><?= h($st) ?></span></td>
              <td><span class="status<?= $prio === 'Urgent' ? ' urgent pulse' : '' ?>"><?= h($prio) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php
}, ['layout' => 'admin', 'pageId' => 'admin-dashboard']);

